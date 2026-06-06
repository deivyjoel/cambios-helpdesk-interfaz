<?php
/**
 * Categoria Model
 */

class Categoria {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Listar categorías de nivel superior (Padres)
    public function getParents() {
        $stmt = $this->pdo->query("SELECT * FROM categorias WHERE parent_id IS NULL ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    // Listar hijos de una categoría específica
    public function getChildren($parentId) {
        $stmt = $this->pdo->prepare("SELECT * FROM categorias WHERE parent_id = ? ORDER BY nombre ASC");
        $stmt->execute([$parentId]);
        return $stmt->fetchAll();
    }

    // Listar todas las categorías con el nombre del padre y área
    public function getAll() {
        $stmt = $this->pdo->query("
            SELECT c.*, p.nombre AS padre_nombre, a.nombre AS area_nombre
            FROM categorias c
            LEFT JOIN categorias p ON c.parent_id = p.id
            LEFT JOIN areas a ON c.area_id = a.id
            ORDER BY c.parent_id ASC, c.nombre ASC
        ");
        return $stmt->fetchAll();
    }

    // Crear o Actualizar categoría
    public function save($data) {
        if (isset($data['id']) && !empty($data['id'])) {
            // Update
            $sql = "UPDATE categorias SET 
                        nombre = :nombre, 
                        tipo = :tipo, 
                        area_id = :area_id, 
                        parent_id = :parent_id, 
                        sla_horas = :sla_horas 
                    WHERE id = :id";
        } else {
            // Create
            unset($data['id']);
            $sql = "INSERT INTO categorias (nombre, tipo, area_id, parent_id, sla_horas) 
                    VALUES (:nombre, :tipo, :area_id, :parent_id, :sla_horas)";
        }
        return $this->pdo->prepare($sql)->execute($data);
    }

    // Eliminar categoría
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM categorias WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
