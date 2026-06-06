<?php
/**
 * Tickets Controller
 */

class TicketsController {

    public function index($pdo) {
        require_once __DIR__ . '/../models/Ticket.php';
        $ticketModel = new Ticket($pdo);
        
        // Determinar filtros segun rol
        $filters = [];
        if ($_SESSION['user_rol'] === 'tecnico') {
             // Los tecnicos solo ven los tickets que les han sido ASIGNADOS por el admin
             $filters['tecnico_asignado_id'] = $_SESSION['user_id'];
        } elseif ($_SESSION['user_rol'] === 'usuario') {
             // Los usuarios solo ven sus propios tickets creados
             $filters['usuario_id'] = $_SESSION['user_id'];
        }
        // El ADMIN ve TODO por defecto

        $tickets = $ticketModel->getAll($filters);
        
        // Cargar modelo de usuarios para el modal de asignacion (para el Admin)
        $tecnicos = [];
        if ($_SESSION['user_rol'] === 'admin') {
            require_once __DIR__ . '/../models/User.php';
            $userModel = new User($pdo);
            $tecnicos = $userModel->getByRole('tecnico');
        }

        // Cargar encuestas pendientes si es usuario regular
        $encuestasPendientes = [];
        if ($_SESSION['user_rol'] === 'usuario') {
            $encuestasPendientes = $ticketModel->getEncuestasPendientes($_SESSION['user_id']);
        }
        
        $title = "Bandeja de Tickets";
        require_once __DIR__ . '/../views/tickets/index.php';
    }

    public function nuevo($pdo) {
        require_once __DIR__ . '/../models/Categoria.php';
        require_once __DIR__ . '/../models/Prioridad.php';
        
        $catModel = new Categoria($pdo);
        $prioridadModel = new Prioridad($pdo);
        
        $categoriasPadre = $catModel->getParents();
        $prioridades = $prioridadModel->getAll();
        
        $title = "Crear Nuevo Ticket";
        require_once __DIR__ . '/../views/tickets/nuevo.php';
    }

    public function save($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;

        require_once __DIR__ . '/../models/Ticket.php';
        $ticketModel = new Ticket($pdo);

        // Capturar la categoría final (según el nivel completado)
        $categoriaId = $_POST['categoria_n3_id'] ?? $_POST['cat_lvl2'] ?? $_POST['cat_lvl1'];

        if (!$categoriaId) {
            echo json_encode(['success' => false, 'message' => 'Debe seleccionar una categoría.']);
            exit;
        }

        // 2. Obtener área destino y SLA desde la categoría (Schema v2.0)
        $stmtCat = $pdo->prepare("SELECT area_id, sla_horas FROM categorias WHERE id = ?");
        $stmtCat->execute([$categoriaId]);
        $catData = $stmtCat->fetch();

        // 3. Preparar datos para el modelo
        $data = [
            'numero'           => $ticketModel->generateTicketNumber(),
            'tipo'             => $_POST['tipo'] ?? 'incidente',
            'categoria_id'     => $categoriaId,
            'asunto'           => trim($_POST['asunto']),
            'descripcion'      => trim($_POST['descripcion']),
            'usuario_id'       => $_SESSION['user_id'],
            'area_origen_id'   => $_SESSION['user_area_id'] ?? 4,
            'area_destino_id'  => $catData['area_id'] ?? 1,
            'prioridad_id'     => $_POST['prioridad_id'],
            'fecha_limite'     => date('Y-m-d H:i:s', strtotime("+".($catData['sla_horas'] ?? 24)." hours"))
        ];

        try {
            $ticketId = $ticketModel->create($data);
            if ($ticketId) {
                // 4. Procesar Archivos Adjuntos
                if (isset($_FILES['adjuntos']) && !empty($_FILES['adjuntos']['name'][0])) {
                    $uploadDir = __DIR__ . '/../uploads/tickets/';
                    
                    // Asegurar que el directorio existe
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

                    $allowedExt = ['pdf', 'jpg', 'jpeg', 'png', 'txt', 'log', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip', 'rar'];
                    $maxSize = 10 * 1024 * 1024; // 10MB

                    $files = $_FILES['adjuntos'];
                    for ($i = 0; $i < count($files['name']); $i++) {
                        if ($files['error'][$i] === UPLOAD_ERR_OK) {
                            $nombreOriginal = $files['name'][$i];
                            $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
                            
                            // Validar extensión y peso
                            if (!in_array($extension, $allowedExt)) continue;
                            if ($files['size'][$i] > $maxSize) continue;

                            $nombreArchivo = uniqid('atk_') . '.' . $extension;
                            $rutaDestino = $uploadDir . $nombreArchivo;

                            if (move_uploaded_file($files['tmp_name'][$i], $rutaDestino)) {
                                $ticketModel->addAttachment($ticketId, $nombreOriginal, $nombreArchivo, $extension, 'uploads/tickets/' . $nombreArchivo);
                            }
                        }
                    }
                }

                // 5. Notificar a los administradores
                require_once __DIR__ . '/../models/User.php';
                require_once __DIR__ . '/../models/Notificacion.php';
                
                $userModelHelper = new User($pdo);
                $notifModelHelper = new Notificacion($pdo);
                
                $administradores = $userModelHelper->getByRole('admin');
                foreach ($administradores as $admin) {
                    $notifModelHelper->crear([
                        'usuario_id' => $admin['id'],
                        'tipo'       => 'info',
                        'titulo'     => 'Nuevo Ticket Ingresado',
                        'mensaje'    => "Se ha generado el ticket #" . $data['numero'] . " - " . mb_strimwidth($data['asunto'], 0, 40, '...'),
                        'url'        => "?c=tickets&a=ver&id=" . $ticketId
                    ]);
                }

                echo json_encode(['success' => true, 'message' => 'Ticket creado con éxito.', 'numero' => $data['numero']]);
            } else {
                echo json_encode(['success' => false, 'message' => 'No se pudo crear el ticket.']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        exit;
    }

    // ACCIÓN: VER DETALLE DEL TICKET
    public function ver($pdo) {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: ' . BASE_URL . '?c=tickets');
            exit;
        }

        require_once __DIR__ . '/../models/Ticket.php';
        $ticketModel = new Ticket($pdo);

        $ticket = $ticketModel->getById($id);
        if (!$ticket) {
            header('Location: ' . BASE_URL . '?c=tickets&error=not_found');
            exit;
        }

        // Obtener adjuntos
        $archivos = $ticketModel->getAttachments($id);

        // Obtener historial de movimientos
        $stmt = $pdo->prepare("
            SELECT m.*, u.nombres, u.apellidos, u.avatar, m.estado_nuevo as accion, m.fecha as fecha_movimiento
            FROM movimientos m
            LEFT JOIN usuarios u ON m.usuario_id = u.id
            WHERE m.ticket_id = ?
            ORDER BY m.fecha DESC
        ");
        $stmt->execute([$id]);
        $movimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Verificar si existe calificación para el ticket
        $stmtEncuesta = $pdo->prepare("SELECT puntuacion FROM encuestas WHERE ticket_id = ?");
        $stmtEncuesta->execute([$id]);
        $puntuacion_encuesta = $stmtEncuesta->fetchColumn();

        $title = "Detalle del Ticket #" . $ticket['numero_ticket'];
        require_once __DIR__ . '/../views/tickets/detalle.php';
    }

    // ACCIÓN: ASIGNAR TÉCNICO (Solo para Admin)
    public function asignar($pdo) {
        if ($_SESSION['user_rol'] !== 'admin') {
            header('Location: ' . BASE_URL . '?c=tickets&a=index');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ticketId = $_POST['ticket_id'];
            $tecnicoId = $_POST['tecnico_id'];

            require_once __DIR__ . '/../models/Ticket.php';
            $ticketModel = new Ticket($pdo);

            if ($ticketModel->assignToTechnician($ticketId, $tecnicoId)) {
                // Registrar movimiento
                $stmt = $pdo->prepare("INSERT INTO movimientos (ticket_id, usuario_id, estado_anterior, estado_nuevo, comentario) VALUES (?, ?, 'pendiente', 'en_proceso', 'Ticket asignado por el Administrador')");
                $stmt->execute([$ticketId, $_SESSION['user_id']]);

                // Notificar al Técnico
                $stmtTicket = $pdo->prepare("SELECT numero_ticket FROM tickets WHERE id = ?");
                $stmtTicket->execute([$ticketId]);
                $numero_ticket = $stmtTicket->fetchColumn();

                require_once __DIR__ . '/../models/Notificacion.php';
                $notifModel = new Notificacion($pdo);
                $notifModel->crear([
                    'usuario_id' => $tecnicoId,
                    'tipo'       => 'ticket',
                    'titulo'     => 'Nuevo Ticket Asignado',
                    'mensaje'    => "Se le ha asignado el ticket #$numero_ticket",
                    'url'        => "?c=tickets&a=ver&id=$ticketId"
                ]);

                header('Location: ' . BASE_URL . '?c=tickets&a=index&success=ticket_asignado');
            } else {
                header('Location: ' . BASE_URL . '?c=tickets&a=index&error=error_asignacion');
            }
            exit;
        }
    }

    // ACCIÓN: ACTUALIZAR ESTADO (Atender/Observar)
    public function updateStatus($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;

        $id = $_POST['id'];
        $nuevoEstado = $_POST['estado'];
        $comentario = $_POST['comentario'] ?? '';

        require_once __DIR__ . '/../models/Ticket.php';
        $ticketModel = new Ticket($pdo);

        // Obtener estado anterior
        $stmt = $pdo->prepare("SELECT estado FROM tickets WHERE id = ?");
        $stmt->execute([$id]);
        $oldState = $stmt->fetchColumn();

        $sql = "UPDATE tickets SET estado = ?, fecha_atencion = IF(fecha_atencion IS NULL, NOW(), fecha_atencion) ";
        if ($nuevoEstado == 'atendido' || $nuevoEstado == 'cerrado') {
            $sql .= ", fecha_cierre = NOW() ";
        }
        $sql .= " WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$nuevoEstado, $id])) {
            // Registrar movimiento
            $stmtM = $pdo->prepare("INSERT INTO movimientos (ticket_id, usuario_id, estado_anterior, estado_nuevo, comentario) VALUES (?, ?, ?, ?, ?)");
            $stmtM->execute([$id, $_SESSION['user_id'], $oldState, $nuevoEstado, $comentario]);

            // Notificar al Usuario Solicitante
            $stmtUser = $pdo->prepare("SELECT usuario_registro_id, numero_ticket FROM tickets WHERE id = ?");
            $stmtUser->execute([$id]);
            $ticketData = $stmtUser->fetch(PDO::FETCH_ASSOC);

            if ($ticketData) {
                require_once __DIR__ . '/../models/Notificacion.php';
                $notifModel = new Notificacion($pdo);

                $mensaje = "Su ticket #" . $ticketData['numero_ticket'] . " cambió al estado: " . strtoupper($nuevoEstado);
                $url = "?c=tickets&a=ver&id=$id";
                $titulo = 'Actualización de Ticket';
                $tipo = ($nuevoEstado == 'cerrado') ? 'success' : 'info';

                if ($nuevoEstado == 'atendido') {
                    $mensaje = "¡Tu solicitud ha sido resuelto! Haz clic aquí para evaluar nuestra atención.";
                    $url = "?c=encuestas&a=votar&ticket_id=$id";
                    $titulo = 'Encuesta de Satisfacción';
                    $tipo = 'success';
                }

                $notifModel->crear([
                    'usuario_id' => $ticketData['usuario_registro_id'],
                    'tipo'       => $tipo,
                    'titulo'     => $titulo,
                    'mensaje'    => $mensaje,
                    'url'        => $url
                ]);
            }

            header('Location: ' . BASE_URL . '?c=tickets&a=ver&id=' . $id . '&success=status_updated');
        } else {
            header('Location: ' . BASE_URL . '?c=tickets&a=ver&id=' . $id . '&error=update_failed');
        }
        exit;
    }
}
