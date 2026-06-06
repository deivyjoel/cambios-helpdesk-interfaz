<?php
/**
 * Seguimiento Controller (Público)
 * Accesible sin autenticación
 */

class SeguimientoController {
    
    // Vista del buscador de tickets
    public function consulta($pdo) {
        $numero = isset($_GET['numero']) ? trim($_GET['numero']) : '';
        $ticket = null;
        $movimientos = [];
        $error = '';

        if (!empty($numero)) {
            require_once __DIR__ . '/../models/Ticket.php';
            $ticketModel = new Ticket($pdo);
            
            // Buscar por numero_ticket
            $stmt = $pdo->prepare("SELECT * FROM tickets WHERE numero_ticket = ?");
            $stmt->execute([$numero]);
            $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($ticket) {
                // Obtener historial de forma segura: no incluimos el join con usuarios para ocultar nombres
                $stmtM = $pdo->prepare("
                    SELECT estado_anterior, estado_nuevo, comentario, fecha 
                    FROM movimientos 
                    WHERE ticket_id = ? 
                    ORDER BY fecha DESC
                ");
                $stmtM->execute([$ticket['id']]);
                $movimientos = $stmtM->fetchAll(PDO::FETCH_ASSOC);
            } else {
                $error = "No se encontró ningún ticket con el número ingresado. Verifique e intente nuevamente.";
            }
        }

        $title = "Seguimiento de Ticket";
        
        // Si hay una sesión activa, carga la plantilla usual. Si no, carga una versión light pública.
        $layout = isset($_SESSION['user_id']) ? 'dashboard' : 'auth';

        require_once __DIR__ . '/../views/seguimiento/consulta.php';
    }
}
