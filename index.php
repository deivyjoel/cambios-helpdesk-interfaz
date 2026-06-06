<?php
// Inicializar sesión y cargar configuración y funciones requeridas
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Por defecto se carga el dashboard
$controllerName = isset($_GET['c']) ? strtolower($_GET['c']) : 'dashboard';
$actionName = isset($_GET['a']) ? strtolower($_GET['a']) : 'index';

// Si no está logueado y no está en auth ni seguimiento, redirigir a auth
if (!isset($_SESSION['user_id']) && $controllerName !== 'auth' && $controllerName !== 'seguimiento') {
    header('Location: ' . BASE_URL . '?c=auth&a=login');
    exit;
}

$className = ucfirst($controllerName) . 'Controller';
$controllerFile = __DIR__ . '/controllers/' . $className . '.php';

// Verificar si existe el archivo del controlador
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    // Instanciar el controlador
    $controller = new $className();
    
    // Verificar si el método existe en el controlador
    if (method_exists($controller, $actionName)) {
        // Ejecutar el método
        $controller->$actionName($pdo);
    } else {
        // Método no válido
        die("Error 404: Método '{$actionName}' no encontrado en {$className}.");
    }
} else {
    // Controlador no válido
    die("Error 404: Controlador '{$className}' no encontrado.");
}
