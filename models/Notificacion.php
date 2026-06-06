<?php
/**
 * Notificacion Model
 */

class Notificacion {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Obtener notificaciones no leídas para la campana (TopBar)
    public function getNoLeidas($usuario_id, $limite = 5) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM notificaciones 
            WHERE usuario_id = ? AND es_leido = 0 AND activo = 1 
            ORDER BY fecha_creacion DESC 
            LIMIT ?
        ");
        // Aseguramos que el límite actúe como un entero
        $stmt->bindValue(1, $usuario_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Contar total de no leídas
    public function contarNoLeidas($usuario_id) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM notificaciones WHERE usuario_id = ? AND es_leido = 0 AND activo = 1");
        $stmt->execute([$usuario_id]);
        return $stmt->fetchColumn();
    }

    // Obtener todo el historial de notificaciones (vista completa)
    public function getHistorial($usuario_id) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM notificaciones 
            WHERE usuario_id = ? AND activo = 1 
            ORDER BY fecha_creacion DESC
        ");
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Marcar TODAS las notificaciones de un usuario como leídas
    public function marcarTodasLeidas($usuario_id) {
        $stmt = $this->pdo->prepare("UPDATE notificaciones SET es_leido = 1 WHERE usuario_id = ? AND es_leido = 0 AND activo = 1");
        return $stmt->execute([$usuario_id]);
    }

    // Crear nueva notificación (Llamado desde otros controladores)
    public function crear($data) {
        $sql = "INSERT INTO notificaciones (usuario_id, tipo, titulo, mensaje, url, es_leido) 
                VALUES (:usuario_id, :tipo, :titulo, :mensaje, :url, 0)";
        return $this->pdo->prepare($sql)->execute([
            'usuario_id' => $data['usuario_id'],
            'tipo'       => $data['tipo'] ?? 'info',
            'titulo'     => $data['titulo'],
            'mensaje'    => $data['mensaje'],
            'url'        => $data['url'] ?? '#'
        ]);
    }

    // Eliminación Lógica (Soft-Delete)
    public function softDelete($id) {
        $stmt = $this->pdo->prepare("UPDATE notificaciones SET activo = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
