<?php
/**
 * Manejo de archivos - Upload, validación, preview
 * Mesa de Ayuda TI - Ministerio Público
 */

require_once __DIR__ . '/../config/config.php';

/**
 * Sube un archivo adjunto a un ticket
 * @param array $file Elemento de $_FILES
 * @param int $ticket_id ID del ticket
 * @param PDO $pdo Conexión a BD
 * @return array ['success' => bool, 'message' => string, 'id' => int]
 */
function subirArchivo($file, $ticket_id, $pdo) {
    // Validar que no hay error
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errores = [
            UPLOAD_ERR_INI_SIZE   => 'El archivo excede el tamaño máximo del servidor.',
            UPLOAD_ERR_FORM_SIZE  => 'El archivo excede el tamaño máximo del formulario.',
            UPLOAD_ERR_PARTIAL    => 'El archivo se subió parcialmente.',
            UPLOAD_ERR_NO_FILE    => 'No se subió ningún archivo.',
            UPLOAD_ERR_NO_TMP_DIR => 'Falta carpeta temporal.',
            UPLOAD_ERR_CANT_WRITE => 'Error al escribir el archivo.',
        ];
        $msg = isset($errores[$file['error']]) ? $errores[$file['error']] : 'Error desconocido.';
        return ['success' => false, 'message' => $msg];
    }

    // Validar tamaño
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'El archivo excede el tamaño máximo de ' . formatearTamano(MAX_FILE_SIZE)];
    }

    // Validar extensión
    $nombre_original = $file['name'];
    $extension = strtolower(pathinfo($nombre_original, PATHINFO_EXTENSION));
    
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'message' => 'Extensión no permitida: .' . $extension];
    }

    // Generar nombre único con UUID
    $nombre_archivo = uniqid('file_', true) . '.' . $extension;
    
    // Crear subdirectorio por ticket
    $dir_ticket = UPLOAD_DIR . $ticket_id . '/';
    if (!is_dir($dir_ticket)) {
        mkdir($dir_ticket, 0755, true);
    }

    $ruta_destino = $dir_ticket . $nombre_archivo;

    // Mover archivo
    if (!move_uploaded_file($file['tmp_name'], $ruta_destino)) {
        return ['success' => false, 'message' => 'Error al mover el archivo al servidor.'];
    }

    // Registrar en BD
    $stmt = $pdo->prepare("
        INSERT INTO archivos_adjuntos (ticket_id, nombre_original, nombre_archivo, extension, mime_type, tamano_bytes, ruta, fecha_subida)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([
        $ticket_id,
        $nombre_original,
        $nombre_archivo,
        $extension,
        $file['type'],
        $file['size'],
        'uploads/tickets/' . $ticket_id . '/' . $nombre_archivo
    ]);

    return [
        'success' => true,
        'message' => 'Archivo subido correctamente.',
        'id'      => $pdo->lastInsertId()
    ];
}

/**
 * Sube múltiples archivos
 */
function subirArchivos($files, $ticket_id, $pdo) {
    $resultados = [];
    $total = count($files['name']);
    
    for ($i = 0; $i < $total; $i++) {
        if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
        
        $file = [
            'name'     => $files['name'][$i],
            'type'     => $files['type'][$i],
            'tmp_name' => $files['tmp_name'][$i],
            'error'    => $files['error'][$i],
            'size'     => $files['size'][$i],
        ];
        $resultados[] = subirArchivo($file, $ticket_id, $pdo);
    }
    
    return $resultados;
}

/**
 * Elimina un archivo adjunto
 */
function eliminarArchivo($archivo_id, $pdo) {
    $stmt = $pdo->prepare("SELECT ruta FROM archivos_adjuntos WHERE id = ?");
    $stmt->execute([$archivo_id]);
    $archivo = $stmt->fetch();

    if ($archivo) {
        $ruta_completa = BASE_PATH . $archivo['ruta'];
        if (file_exists($ruta_completa)) {
            unlink($ruta_completa);
        }
        $stmt = $pdo->prepare("DELETE FROM archivos_adjuntos WHERE id = ?");
        $stmt->execute([$archivo_id]);
        return true;
    }
    return false;
}
