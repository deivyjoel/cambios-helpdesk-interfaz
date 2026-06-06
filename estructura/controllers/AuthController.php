<?php

class AuthController {

    public function login($pdo) {
        // Si ya está logueado, redirigir a dashboard
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?c=dashboard');
            exit;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = 'Por favor ingrese email y contraseña.';
            } else {
                $stmt = $pdo->prepare("
                    SELECT u.*, r.nombre as rol_nombre, a.nombre as area_nombre 
                    FROM usuarios u 
                    LEFT JOIN roles r ON u.rol_id = r.id 
                    LEFT JOIN areas a ON u.area_id = a.id 
                    WHERE u.email = ? AND u.activo = 1
                ");
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_nombres'] = $user['nombres'];
                    $_SESSION['user_apellidos'] = $user['apellidos'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_rol'] = $user['rol'] ?? 'usuario';
                    $_SESSION['user_rol_nombre'] = $user['rol_nombre'] ?? 'Usuario';
                    $_SESSION['user_area_nombre'] = $user['area_nombre'] ?? '';
                    $_SESSION['user_avatar'] = $user['avatar'] ?? 'avatar-1.jpg';

                    header('Location: ' . BASE_URL . '?c=dashboard');
                    exit;
                } else {
                    $error = 'Credenciales incorrectas.';
                }
            }
        }

        include __DIR__ . '/../views/auth/login.php';
    }

    public function logout($pdo) {
        session_destroy();
        header('Location: ' . BASE_URL . '?c=auth&a=login');
        exit;
    }
}
