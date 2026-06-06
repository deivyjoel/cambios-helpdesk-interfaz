<?php
/**
 * Funciones Helper del Sistema
 * Mesa de Ayuda TI - Ministerio Público
 */

/**
 * Genera un número de ticket único: TK-YYYYMMDD-XXXX
 */
function generarNumeroTicket($pdo) {
    $fecha = date('Ymd');
    $prefix = "TK-{$fecha}-";
    
    $stmt = $pdo->prepare("SELECT numero_ticket FROM tickets WHERE numero_ticket LIKE ? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$prefix . '%']);
    $ultimo = $stmt->fetchColumn();
    
    if ($ultimo) {
        $secuencia = intval(substr($ultimo, -4)) + 1;
    } else {
        $secuencia = 1;
    }
    
    return $prefix . str_pad($secuencia, 4, '0', STR_PAD_LEFT);
}

/**
 * Formatea fecha a formato legible en español
 */
function formatearFecha($fecha, $formato = 'd/m/Y H:i') {
    if (empty($fecha)) return '—';
    return date($formato, strtotime($fecha));
}

/**
 * Calcula el tiempo transcurrido en formato legible
 */
function tiempoTranscurrido($fecha) {
    if (empty($fecha)) return '—';
    
    $ahora = new DateTime();
    $inicio = new DateTime($fecha);
    $diff = $ahora->diff($inicio);
    
    if ($diff->days > 0) return $diff->days . 'd ' . $diff->h . 'h';
    if ($diff->h > 0) return $diff->h . 'h ' . $diff->i . 'min';
    return $diff->i . ' min';
}

/**
 * Calcula tiempo de resolución entre dos fechas en horas
 */
function tiempoResolucion($fecha_inicio, $fecha_fin) {
    if (empty($fecha_inicio) || empty($fecha_fin)) return null;
    
    $inicio = new DateTime($fecha_inicio);
    $fin = new DateTime($fecha_fin);
    $diff = $inicio->diff($fin);
    
    return round(($diff->days * 24) + $diff->h + ($diff->i / 60), 2);
}

/**
 * Retorna la clase CSS del badge según el estado del ticket
 */
function badgeEstado($estado) {
    $badges = [
        'pendiente'  => 'bg-warning',
        'en_proceso' => 'bg-info',
        'atendido'   => 'bg-success',
        'observado'  => 'bg-orange text-white',
        'cerrado'    => 'bg-secondary'
    ];
    return isset($badges[$estado]) ? $badges[$estado] : 'bg-secondary';
}

/**
 * Retorna etiqueta legible del estado
 */
function labelEstado($estado) {
    $labels = [
        'pendiente'  => 'Pendiente',
        'en_proceso' => 'En Proceso',
        'atendido'   => 'Atendido',
        'observado'  => 'Observado',
        'cerrado'    => 'Cerrado'
    ];
    return isset($labels[$estado]) ? $labels[$estado] : $estado;
}

/**
 * Retorna la clase CSS del badge según la prioridad
 */
function badgePrioridad($prioridad) {
    $badges = [
        'critica' => 'bg-danger',
        'alta'    => 'bg-warning text-dark',
        'media'   => 'bg-info',
        'baja'    => 'bg-success'
    ];
    return isset($badges[$prioridad]) ? $badges[$prioridad] : 'bg-secondary';
}

/**
 * Retorna la clase CSS del badge según el tipo
 */
function badgeTipo($tipo) {
    $badges = [
        'incidente' => 'bg-danger-subtle text-danger',
        'solicitud' => 'bg-primary-subtle text-primary',
        'tramite'   => 'bg-warning-subtle text-warning'
    ];
    return isset($badges[$tipo]) ? $badges[$tipo] : 'bg-secondary-subtle';
}

/**
 * Retorna etiqueta legible del tipo
 */
function labelTipo($tipo) {
    $labels = [
        'incidente' => 'Incidente',
        'solicitud' => 'Solicitud',
        'tramite'   => 'Trámite'
    ];
    return isset($labels[$tipo]) ? $labels[$tipo] : $tipo;
}

/**
 * Retorna icono según la extensión del archivo
 */
function iconoArchivo($extension) {
    $iconos = [
        'pdf'  => 'las la-file-pdf text-danger',
        'doc'  => 'las la-file-word text-primary',
        'docx' => 'las la-file-word text-primary',
        'xls'  => 'las la-file-excel text-success',
        'xlsx' => 'las la-file-excel text-success',
        'jpg'  => 'las la-file-image text-info',
        'jpeg' => 'las la-file-image text-info',
        'png'  => 'las la-file-image text-info',
        'zip'  => 'las la-file-archive text-warning',
        'rar'  => 'las la-file-archive text-warning',
        'txt'  => 'las la-file-alt text-muted',
    ];
    $ext = strtolower($extension);
    return isset($iconos[$ext]) ? $iconos[$ext] : 'las la-file text-muted';
}

/**
 * Formatea tamaño de archivo
 */
function formatearTamano($bytes) {
    if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
    if ($bytes >= 1024) return round($bytes / 1024, 2) . ' KB';
    return $bytes . ' B';
}

/**
 * Sanitiza input
 */
function limpiar($dato) {
    return htmlspecialchars(strip_tags(trim($dato)), ENT_QUOTES, 'UTF-8');
}

/**
 * Establece un mensaje flash en sesión
 */
function setFlash($tipo, $mensaje) {
    $_SESSION['flash'] = [
        'tipo'    => $tipo,
        'mensaje' => $mensaje
    ];
}

/**
 * Renderiza y elimina el mensaje flash
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Verifica si el usuario tiene un rol permitido
 */
function tieneRol($roles_permitidos) {
    if (!isset($_SESSION['user_rol'])) return false;
    if (!is_array($roles_permitidos)) $roles_permitidos = [$roles_permitidos];
    return in_array($_SESSION['user_rol'], $roles_permitidos);
}
