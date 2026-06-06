<?php
/**
 * Categorias Controller
 */

class CategoriasController {
    
    public function index($pdo) {
        if ($_SESSION['user_rol'] !== 'admin') {
            header('Location: ' . BASE_URL . '?c=dashboard');
            exit;
        }
        require_once __DIR__ . '/../models/Categoria.php';
        require_once __DIR__ . '/../models/Area.php';
        
        $catModel = new Categoria($pdo);
        $areaModel = new Area($pdo);
        
        $categorias = $catModel->getAll();
        $areas = $areaModel->getAll(); // Necesario para el selector de área resolutora
        $parents = $catModel->getParents();
        
        $title = "Gestión de Categorías";
        require_once __DIR__ . '/../views/categorias/index.php';
    }

    public function save($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;

        require_once __DIR__ . '/../models/Categoria.php';
        $catModel = new Categoria($pdo);

        $data = [
            'id'        => $_POST['id'] ?? null,
            'nombre'    => trim($_POST['nombre']),
            'tipo'      => $_POST['tipo'] ?? 'incidente',
            'area_id'   => !empty($_POST['area_id']) ? $_POST['area_id'] : 1, // Default a Soporte (1)
            'parent_id' => !empty($_POST['parent_id']) ? $_POST['parent_id'] : null,
            'sla_horas' => !empty($_POST['sla_horas']) ? intval($_POST['sla_horas']) : 48
        ];

        try {
            $success = $catModel->save($data);
            if ($success) {
                echo json_encode(['success' => true, 'message' => 'Categoría guardada correctamente.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al guardar la categoría.']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
        }
        exit;
    }

    public function delete($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;

        require_once __DIR__ . '/../models/Categoria.php';
        $catModel = new Categoria($pdo);

        $id = $_POST['id'];
        
        try {
            // En este modelo permitimos el borrado físico si no hay dependencias, o podrías usar un flag 'activo'
            $success = $catModel->delete($id);
            if ($success) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'No se pudo eliminar la categoría. Verifique que no tenga subcategorías o tickets asociados.']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
        }
        exit;
    }

    public function getChildren($pdo) {
        require_once __DIR__ . '/../models/Categoria.php';
        $catModel = new Categoria($pdo);
        
        $parentId = $_GET['parent_id'] ?? null;
        if (!$parentId) {
            echo json_encode([]);
            exit;
        }

        $children = $catModel->getChildren($parentId);
        echo json_encode($children);
        exit;
    }
}
