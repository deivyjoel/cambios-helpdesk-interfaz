<?php
/**
 * Usuarios Controller
 */

class UsuariosController {
    
    // Listado principal de usuarios
    public function index($pdo) {
        if ($_SESSION['user_rol'] !== 'admin') {
            header('Location: ' . BASE_URL . '?c=dashboard');
            exit;
        }
        require_once __DIR__ . '/../models/User.php';
        require_once __DIR__ . '/../models/Area.php';
        require_once __DIR__ . '/../models/Rol.php';
        
        $userModel = new User($pdo);
        $areaModel = new Area($pdo);
        $rolModel = new Rol($pdo);
        
        $usuarios = $userModel->getAll();
        $areas = $areaModel->getAll();
        $roles = $rolModel->getAll();
        
        $title = "Gestión de Usuarios";
        require_once __DIR__ . '/../views/usuarios/index.php';
    }

    // Guardar o Actualizar usuario
    public function save($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?c=usuarios');
            exit;
        }

        require_once __DIR__ . '/../models/User.php';
        $userModel = new User($pdo);

        $id = $_POST['id'] ?? null;
        
        // Datos básicos de identidad (Lo que está en el formulario)
        $data = [
            'username'  => trim($_POST['username']),
            'email'     => trim($_POST['email']),
            'nombres'   => trim($_POST['nombres']),
            'apellidos' => trim($_POST['apellidos']),
            'area_id'   => !empty($_POST['area_id']) ? $_POST['area_id'] : null,
            'rol_id'    => !empty($_POST['rol_id']) ? $_POST['rol_id'] : null,
            'activo'    => isset($_POST['activo']) ? 1 : 0
        ];

        // Validar contraseña solo si se proporciona
        $password = $_POST['password'] ?? '';
        if (!empty($password)) {
            $data['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
        }

        if ($id) {
            // EDITAR: Solo actualizar lo que viene en $data
            $userModel->update($id, $data);
            $message = "Datos de usuario actualizados correctamente.";
        } else {
            // NUEVO: Requiere contraseña y valores iniciales para campos NOT NULL
            if (empty($password)) {
                header('Location: ' . BASE_URL . '?c=usuarios&error=password_required');
                exit;
            }
            
            $userModel->create($data);
            $message = "Usuario creado correctamente.";
        }

        header('Location: ' . BASE_URL . '?c=usuarios&success=' . urlencode($message));
        exit;
    }

    // Desactivar usuario (Soft Delete)
    public function delete($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $id = $_POST['id'] ?? null;
        if ($id) {
            require_once __DIR__ . '/../models/User.php';
            $userModel = new User($pdo);
            $result = $userModel->delete($id);
            echo json_encode(['success' => $result]);
        } else {
            echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
        }
        exit;
    }
}
