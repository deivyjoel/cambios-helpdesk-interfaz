<?php
/**
 * Area Model
 */

class Area {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Listar todos los usuarios con su área y rol
    public function getAll() {
        $stmt = $this->pdo->query("
            SELECT a.*, u.nombres AS respon_nombre, u.apellidos AS respon_apellido
            FROM areas a
            LEFT JOIN usuarios u ON a.responsable_id = u.id
            ORDER BY a.id DESC
        ");
        return $stmt->fetchAll();
    }

    // Listar solo las activas
    public function getAllActive() {
        $stmt = $this->pdo->query("SELECT * FROM areas WHERE activo = 1 ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    // Obtener un usuario por ID
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM areas WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Crear nueva área
    public function create($data) {
        $sql = "INSERT INTO areas (nombre, siglas, descripcion, activo) 
                VALUES (:nombre, :siglas, :descripcion, :activo)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    // Actualizar área
    public function update($id, $data) {
        $fields = "";
        foreach ($data as $key => $value) {
            $fields .= "$key = :$key, ";
        }
        $fields = rtrim($fields, ", ");

        $sql = "UPDATE areas SET $fields WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    // Desactivar área (Soft Delete)
    public function delete($id) {
        $stmt = $this->pdo->prepare("UPDATE areas SET activo = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
