<?php
/**
 * Notificaciones Controller
 */

class NotificacionesController {
    
    // Vista principal: Historial de notificaciones
    public function index($pdo) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?c=auth&a=login');
            exit;
        }

        require_once __DIR__ . '/../models/Notificacion.php';
        $notifModel = new Notificacion($pdo);
        
        $historial = $notifModel->getHistorial($_SESSION['user_id']);
        
        // Formatear iconos por tipo visualmente
        $iconos = [
            'info' => 'iconoir-info-empty text-primary',
            'success' => 'iconoir-check-circle text-success',
            'warning' => 'iconoir-warning-triangle text-warning',
            'danger' => 'iconoir-cancel text-danger',
            'ticket' => 'iconoir-ticket text-info',
            'usuario' => 'iconoir-user text-secondary'
        ];

        $title = "Mis Notificaciones";
        require_once __DIR__ . '/../views/notificaciones/index.php';
    }

    // API AJAX: Obtener conteo y ultimas 5 no leidas para el topbar
    public function getRecientes($pdo) {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['error' => 'No session']);
            exit;
        }

        header('Content-Type: application/json');
        require_once __DIR__ . '/../models/Notificacion.php';
        $notifModel = new Notificacion($pdo);
        
        $usuario_id = $_SESSION['user_id'];
        
        $totalNoLeidas = $notifModel->contarNoLeidas($usuario_id);
        $ultimas = $notifModel->getNoLeidas($usuario_id, 5);

        // Lógica de YT: max 9, luego 9+
        $badgeText = ($totalNoLeidas > 9) ? '9+' : ($totalNoLeidas > 0 ? (string)$totalNoLeidas : '');

        echo json_encode([
            'total' => $totalNoLeidas,
            'badge' => $badgeText,
            'notificaciones' => $ultimas
        ]);
        exit;
    }

    // API AJAX: Marcar todas como leídas al hacer click en la campana
    public function marcarTodasLeidas($pdo) {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false]);
            exit;
        }

        header('Content-Type: application/json');
        require_once __DIR__ . '/../models/Notificacion.php';
        $notifModel = new Notificacion($pdo);
        
        $result = $notifModel->marcarTodasLeidas($_SESSION['user_id']);
        
        echo json_encode(['success' => $result]);
        exit;
    }

    // API AJAX: Soft-Delete de una notificación
    public function eliminar($pdo) {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'error' => 'No autorizado']);
            exit;
        }

        $id = $_POST['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'error' => 'Falta ID']);
            exit;
        }

        require_once __DIR__ . '/../models/Notificacion.php';
        $notifModel = new Notificacion($pdo);
        
        $result = $notifModel->softDelete($id);
        echo json_encode(['success' => $result]);
        exit;
    }
}
