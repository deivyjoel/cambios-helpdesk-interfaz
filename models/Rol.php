<?php
/**
 * Rol Model
 */

class Rol {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Listar todos los roles (activos e inactivos si se requiere)
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM roles ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    // Listar solo roles activos (para dropdowns)
    public function getAllActive() {
        $stmt = $this->pdo->query("SELECT * FROM roles WHERE activo = 1 ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    // Obtener rol por ID
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM roles WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Crear nuevo rol
    public function create($data) {
        $sql = "INSERT INTO roles (nombre, slug, descripcion, activo) VALUES (:nombre, :slug, :descripcion, :activo)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    // Actualizar rol
    public function update($id, $data) {
        $fields = "";
        foreach ($data as $key => $value) {
            $fields .= "$key = :$key, ";
        }
        $fields = rtrim($fields, ", ");

        $sql = "UPDATE roles SET $fields WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    // Soft delete (desactivar)
    public function delete($id) {
        $stmt = $this->pdo->prepare("UPDATE roles SET activo = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
