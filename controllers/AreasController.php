<?php
/**
 * Areas Controller
 */

class AreasController {
    
    // Listado principal de áreas
    public function index($pdo) {
        if ($_SESSION['user_rol'] !== 'admin') {
            header('Location: ' . BASE_URL . '?c=dashboard');
            exit;
        }
        require_once __DIR__ . '/../models/Area.php';
        $areaModel = new Area($pdo);
        $areas = $areaModel->getAll();
        
        $title = "Gestión de Áreas / Dependencias";
        require_once __DIR__ . '/../views/areas/index.php';
    }

    // Guardar o Actualizar área
    public function save($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?c=areas');
            exit;
        }

        require_once __DIR__ . '/../models/Area.php';
        $areaModel = new Area($pdo);

        $id = $_POST['id'] ?? null;
        $data = [
            'nombre'      => trim($_POST['nombre']),
            'siglas'      => trim($_POST['siglas']),
            'descripcion' => trim($_POST['descripcion']),
            'activo'      => isset($_POST['activo']) ? 1 : 0
        ];

        if ($id) {
            $areaModel->update($id, $data);
            $message = "Área actualizada correctamente.";
        } else {
            $areaModel->create($data);
            $message = "Área creada correctamente.";
        }

        header('Location: ' . BASE_URL . '?c=areas&success=' . urlencode($message));
        exit;
    }

    // Desactivar área (Soft Delete)
    public function delete($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $id = $_POST['id'] ?? null;
        if ($id) {
            require_once __DIR__ . '/../models/Area.php';
            $areaModel = new Area($pdo);
            $result = $areaModel->delete($id);
            echo json_encode(['success' => $result]);
        } else {
            echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
        }
        exit;
    }

    // API: Obtener usuarios para asignación
    public function getUsersForAssignment($pdo) {
        require_once __DIR__ . '/../models/User.php';
        $userModel = new User($pdo);
        
        echo json_encode([
            'success' => true,
            'users' => $userModel->getAll()
        ]);
        exit;
    }

    // Procesar asignación de área a usuario
    public function assignUser($pdo) {
        if ($_SESSION['user_rol'] !== 'admin') {
            echo json_encode(['success' => false, 'message' => 'Sin permisos']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $userId = $_POST['user_id'] ?? null;
        $areaId = $_POST['area_id'] ?? null;

        if ($userId && $areaId) {
            $stmt = $pdo->prepare("UPDATE usuarios SET area_id = ? WHERE id = ?");
            $res = $stmt->execute([$areaId, $userId]);
            
            echo json_encode(['success' => $res]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
        }
        exit;
    }
}
