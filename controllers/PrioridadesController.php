<?php
/**
 * Prioridades Controller
 */

class PrioridadesController {
    
    public function index($pdo) {
        if ($_SESSION['user_rol'] !== 'admin') {
            header('Location: ' . BASE_URL . '?c=dashboard');
            exit;
        }
        require_once __DIR__ . '/../models/Prioridad.php';
        $prioridadModel = new Prioridad($pdo);
        
        $prioridades = $prioridadModel->getAll();
        
        $title = "Gestión de Prioridades";
        require_once __DIR__ . '/../views/prioridades/index.php';
    }

    public function save($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;

        require_once __DIR__ . '/../models/Prioridad.php';
        $prioridadModel = new Prioridad($pdo);

        $data = [
            'id'        => $_POST['id'] ?? null,
            'nombre'    => trim($_POST['nombre']),
            'color'     => $_POST['color'],
            'sla_horas' => $_POST['sla_horas'],
            'orden'     => $_POST['orden'] ?: 0
        ];

        try {
            $success = $prioridadModel->save($data);
            if ($success) {
                echo json_encode(['success' => true, 'message' => 'Prioridad guardada correctamente.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al guardar la prioridad.']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
        }
        exit;
    }

    public function delete($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;

        require_once __DIR__ . '/../models/Prioridad.php';
        $prioridadModel = new Prioridad($pdo);

        $id = $_POST['id'];
        
        try {
            $success = $prioridadModel->delete($id);
            if ($success) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'No se pudo eliminar la prioridad.']);
            }
        } catch (Exception $e) {
            // Un error común aquí es la restricción de llave foránea si hay tickets asociados
            echo json_encode(['success' => false, 'message' => 'No se puede eliminar: Esta prioridad está siendo usada por tickets existentes.']);
        }
        exit;
    }
}
