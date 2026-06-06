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
