<?php
/**
 * Auth Controller
 * Maneja el login y logout
 */

class AuthController {
    
    // Muestra la vista del login
    public function login() {
        // Si ya está logueado, redirigir al dashboard
        if (isset($_SESSION['user_id'])) {
            $redirect = ($_SESSION['user_rol'] === 'usuario') ? '?c=tickets&a=index' : '?c=dashboard&a=index';
            header('Location: ' . BASE_URL . $redirect);
            exit;
        }

        $error = '';
        if (isset($_GET['error'])) {
            $errores = [
                'credenciales'     => 'Usuario o contraseña incorrectos.',
                'cuenta_inactiva'  => 'Su cuenta ha sido desactivada. Contacte al administrador.',
                'sesion_expirada'  => 'Su sesión ha expirado. Inicie sesión nuevamente.',
            ];
            $error = isset($errores[$_GET['error']]) ? $errores[$_GET['error']] : '';
        }

        $success = '';
        
        // Cargar vista
        require_once __DIR__ . '/../views/auth/login.php';
    }

    // Procesa los datos de inicio de sesión enviados vía POST
    public function process_login($pdo) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?c=auth&a=login');
            exit;
        }

        $loginInput = trim($_POST['login'] ?? '');
        $passwordInput = $_POST['password'] ?? '';

        if (empty($loginInput) || empty($passwordInput)) {
            header('Location: ' . BASE_URL . '?c=auth&a=login&error=credenciales');
            exit;
        }

        // Requerir el modelo User
        require_once __DIR__ . '/../models/User.php';
        $userModel = new User($pdo);
        
        $usuario = $userModel->authenticate($loginInput, $passwordInput);

        if (!$usuario) {
            header('Location: ' . BASE_URL . '?c=auth&a=login&error=credenciales');
            exit;
        }

        // Establecer sesión
        $_SESSION['user_id']          = $usuario['id'];
        $_SESSION['user_username']    = $usuario['username'];
        $_SESSION['user_email']       = $usuario['email'];
        $_SESSION['user_nombres']     = $usuario['nombres'];
        $_SESSION['user_apellidos']   = $usuario['apellidos'];
        $_SESSION['user_area_id']     = $usuario['area_id'];
        $_SESSION['user_area_nombre'] = $usuario['area_nombre'];
        $_SESSION['user_area_siglas'] = $usuario['area_siglas'];
        $_SESSION['user_rol']         = $usuario['rol_slug'];
        $_SESSION['user_rol_nombre']  = $usuario['rol_nombre'];
        $_SESSION['user_activo']      = $usuario['activo'];
        $_SESSION['user_avatar']      = $usuario['avatar'] ?? 'avatar-1.jpg';

        // Redirección según rol
        $redirect = ($usuario['rol_slug'] === 'usuario') ? '?c=tickets&a=index' : '?c=dashboard&a=index';
        header('Location: ' . BASE_URL . $redirect);
        exit;
    }

    // Cierra la sesión
    public function logout() {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . '?c=auth&a=login');
        exit;
    }
}
