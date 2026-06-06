<?php
/**
 * Encuestas Controller
 */

class EncuestasController {
    
    // Vista de calificación de tickets para un usuario normal
    public function votar($pdo) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?c=auth&a=login');
            exit;
        }

        $ticketId = $_GET['ticket_id'] ?? null;
        if (!$ticketId) {
            header('Location: ' . BASE_URL . '?c=tickets');
            exit;
        }

        // Verificar que el ticket pertenezca al usuario y esté atendido
        $stmt = $pdo->prepare("SELECT numero_ticket, estado FROM tickets WHERE id = ? AND usuario_registro_id = ?");
        $stmt->execute([$ticketId, $_SESSION['user_id']]);
        $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$ticket || ($ticket['estado'] !== 'atendido' && $ticket['estado'] !== 'cerrado')) {
            header('Location: ' . BASE_URL . '?c=tickets&error=invalid_ticket_survey');
            exit;
        }

        // Verificar si ya votó
        $stmtCheck = $pdo->prepare("SELECT id FROM encuestas WHERE ticket_id = ?");
        $stmtCheck->execute([$ticketId]);
        $yaVoto = $stmtCheck->fetchColumn();

        $title = "Calificar Atención";
        require_once __DIR__ . '/../views/encuestas/votar.php';
    }

    // Procesar el voto
    public function save($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
            exit;
        }

        $ticketId = $_POST['ticket_id'];
        $puntuacion = intval($_POST['puntuacion']);
        $comentario = trim($_POST['comentario']);

        if ($puntuacion < 1 || $puntuacion > 5) {
            header('Location: ' . BASE_URL . '?c=encuestas&a=votar&ticket_id=' . $ticketId . '&error=invalid_score');
            exit;
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO encuestas (ticket_id, usuario_id, puntuacion, comentario) VALUES (?, ?, ?, ?)");
            $stmt->execute([$ticketId, $_SESSION['user_id'], $puntuacion, $comentario]);
            
            // Cierre automático post-encuesta (Norma ITIL)
            $stmtCierre = $pdo->prepare("UPDATE tickets SET estado = 'cerrado', fecha_cierre = IF(fecha_cierre IS NULL, NOW(), fecha_cierre) WHERE id = ?");
            $stmtCierre->execute([$ticketId]);

            // Registrar movimiento del cierre automático
            $stmtM = $pdo->prepare("INSERT INTO movimientos (ticket_id, usuario_id, estado_anterior, estado_nuevo, comentario) VALUES (?, ?, 'atendido', 'cerrado', 'Ticket cerrado automáticamente tras calificación de satisfacción (Encuesta)')");
            $stmtM->execute([$ticketId, $_SESSION['user_id']]);

            header('Location: ' . BASE_URL . '?c=tickets&a=ver&id=' . $ticketId . '&success=survey_completed');
        } catch (Exception $e) {
            header('Location: ' . BASE_URL . '?c=tickets&a=ver&id=' . $ticketId . '&error=' . urlencode($e->getMessage()));
        }
        exit;
    }

    // Vista de resultados / panel para administradores
    public function resultados($pdo) {
        if (!in_array($_SESSION['user_rol'], ['admin', 'tecnico'])) {
            $redirect = ($_SESSION['user_rol'] === 'usuario') ? '?c=tickets' : '?c=dashboard';
            header('Location: ' . BASE_URL . $redirect);
            exit;
        }

        // Obtener historial de encuestas
        $stmt = $pdo->prepare("
            SELECT e.*, t.numero_ticket, u.nombres as usuario_n, u.apellidos as usuario_a
            FROM encuestas e
            JOIN tickets t ON e.ticket_id = t.id
            JOIN usuarios u ON e.usuario_id = u.id
            ORDER BY e.fecha_registro DESC
        ");
        $stmt->execute();
        $encuestas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Obtener promedio
        $stmtPromedio = $pdo->prepare("SELECT AVG(puntuacion) FROM encuestas");
        $stmtPromedio->execute();
        $promedio = round((float)$stmtPromedio->fetchColumn(), 1);

        $title = "Resultados de Satisfacción";
        require_once __DIR__ . '/../views/encuestas/resultados.php';
    }
}
