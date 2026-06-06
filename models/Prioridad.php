<?php
/**
 * Prioridad Model
 */

class Prioridad {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Listar todas las prioridades ordenadas
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM prioridades ORDER BY orden ASC");
        return $stmt->fetchAll();
    }

    // Obtener una prioridad por ID
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM prioridades WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Crear o Actualizar prioridad
    public function save($data) {
        if (isset($data['id']) && !empty($data['id'])) {
            // Update
            $sql = "UPDATE prioridades SET nombre = :nombre, color = :color, sla_horas = :sla_horas, orden = :orden WHERE id = :id";
        } else {
            // Create
            unset($data['id']);
            $sql = "INSERT INTO prioridades (nombre, color, sla_horas, orden) VALUES (:nombre, :color, :sla_horas, :orden)";
        }
        return $this->pdo->prepare($sql)->execute($data);
    }

    // Eliminar prioridad
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM prioridades WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
