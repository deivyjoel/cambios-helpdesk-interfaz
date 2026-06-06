<?php
/**
 * Roles Controller
 */

class RolesController {
    
    // Listado principal de roles
    public function index($pdo) {
        if ($_SESSION['user_rol'] !== 'admin') {
            header('Location: ' . BASE_URL . '?c=dashboard');
            exit;
        }
        require_once __DIR__ . '/../models/Rol.php';
        $roleModel = new Rol($pdo);
        
        $roles = $roleModel->getAll();
        
        $title = "Gestión de Roles";
        require_once __DIR__ . '/../views/roles/index.php';
    }

    // Guardar o Actualizar rol
    public function save($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?c=roles');
            exit;
        }

        require_once __DIR__ . '/../models/Rol.php';
        $roleModel = new Rol($pdo);

        $id = $_POST['id'] ?? null;
        $data = [
            'nombre'      => trim($_POST['nombre']),
            'slug'        => trim($_POST['slug']),
            'descripcion' => trim($_POST['descripcion']),
            'activo'      => isset($_POST['activo']) ? 1 : 0
        ];

        if ($id) {
            $roleModel->update($id, $data);
            $message = "Rol actualizado correctamente.";
        } else {
            $roleModel->create($data);
            $message = "Rol creado correctamente.";
        }

        header('Location: ' . BASE_URL . '?c=roles&success=' . urlencode($message));
        exit;
    }

    // Desactivar rol (Soft Delete)
    public function delete($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $id = $_POST['id'] ?? null;
        if ($id) {
            require_once __DIR__ . '/../models/Rol.php';
            $roleModel = new Rol($pdo);
            $result = $roleModel->delete($id);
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
        $usuarios = $userModel->getAll(); // Trae todos con su rol actual
        echo json_encode($usuarios);
        exit;
    }

    // Procesar asignación de rol a usuario
    public function assignToUser($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $user_id = $_POST['user_id'] ?? null;
        $role_id = $_POST['role_id'] ?? null;

        if ($user_id && $role_id) {
            require_once __DIR__ . '/../models/User.php';
            $userModel = new User($pdo);
            $result = $userModel->update($user_id, ['rol_id' => $role_id]);
            echo json_encode(['success' => $result]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
        }
        exit;
    }
}
