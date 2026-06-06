<?php

// Detectar automáticamente la URL base
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];

// Detectar entorno: si es localhost usa /m_partes/estructura/, en producción usa /
$isLocal = (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false);
$basePath = $isLocal ? '/m_partes/estructura/' : '/';
define('BASE_URL', $protocol . '://' . $host . $basePath);
define('BASE_PATH', dirname(__DIR__) . '/');

// Nombre del sistema
define('APP_NAME', 'Mesa de Ayuda TI');
define('APP_INSTITUTION', 'Ministerio Público');
define('APP_SUBTITLE', 'Fiscalía de la Nación');
define('APP_VERSION', '1.0.0');

// Credenciales de Base de Datos
if ($isLocal) {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'mesa_partes');
    define('DB_USER', 'root');
    define('DB_PASS', '');
} else {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'ene29pro_dastone');
    define('DB_USER', 'ene29pro_dastroot');
    define('DB_PASS', 'X5JBcHnMyIq86u29P3vZ');
}
define('DB_CHARSET', 'utf8mb4');

// Configuración de uploads
define('UPLOAD_DIR', BASE_PATH . 'uploads/tickets/');
define('UPLOAD_TEMP', BASE_PATH . 'uploads/temp/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'zip', 'rar', 'msg', 'txt']);

// Configuración de sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Zona horaria
date_default_timezone_set('America/Lima');

// Modo de desarrollo (false en producción)
define('DEBUG_MODE', $isLocal);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
