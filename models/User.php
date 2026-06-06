<?php
/**
 * User Model
 */

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function authenticate($login, $password) {
        $stmt = $this->pdo->prepare("
            SELECT u.*, a.nombre AS area_nombre, a.siglas AS area_siglas, 
                   r.nombre AS rol_nombre, r.slug AS rol_slug
            FROM usuarios u
            LEFT JOIN areas a ON u.area_id = a.id
            INNER JOIN roles r ON u.rol_id = r.id
            WHERE (u.username = :username OR u.email = :email)
            AND u.activo = 1
            LIMIT 1
        ");
        $stmt->execute([
            'username' => $login,
            'email'    => $login
        ]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password_hash'])) {
            // Actualizar último acceso
            $update = $this->pdo->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?");
            $update->execute([$usuario['id']]);
            return $usuario;
        }

        return false;
    }

    // Listar todos los usuarios con su área y rol
    public function getAll() {
        $stmt = $this->pdo->query("
            SELECT u.*, a.nombre AS area_nombre, a.siglas AS area_siglas,
                   r.nombre AS rol_nombre, r.slug AS rol_slug
            FROM usuarios u
            LEFT JOIN areas a ON u.area_id = a.id
            INNER JOIN roles r ON u.rol_id = r.id
            ORDER BY u.id DESC
        ");
        return $stmt->fetchAll();
    }

    // Obtener un usuario por ID
    public function getById($id) {
        $stmt = $this->pdo->prepare("
            SELECT u.*, a.nombre AS area_nombre, a.siglas AS area_siglas,
                   r.nombre AS rol_nombre, r.slug AS rol_slug
            FROM usuarios u
            LEFT JOIN areas a ON u.area_id = a.id
            INNER JOIN roles r ON u.rol_id = r.id
            WHERE u.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Crear nuevo usuario
    public function create($data) {
        $sql = "INSERT INTO usuarios (username, email, password_hash, nombres, apellidos, area_id, rol_id, activo) 
                VALUES (:username, :email, :password_hash, :nombres, :apellidos, :area_id, :rol_id, :activo)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    // Actualizar usuario
    public function update($id, $data) {
        $fields = "";
        foreach ($data as $key => $value) {
            $fields .= "$key = :$key, ";
        }
        $fields = rtrim($fields, ", ");

        $sql = "UPDATE usuarios SET $fields WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    // Soft delete (desactivar) usuario
    public function delete($id) {
        $stmt = $this->pdo->prepare("UPDATE usuarios SET activo = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Obtener usuarios por rol (Útil para el Dispatcher)
    public function getByRole($role_slug) {
        $stmt = $this->pdo->prepare("
            SELECT u.*, a.nombre AS area_nombre, a.siglas AS area_siglas
            FROM usuarios u 
            JOIN roles r ON u.rol_id = r.id 
            LEFT JOIN areas a ON u.area_id = a.id
            WHERE r.slug = ? AND u.activo = 1
        ");
        $stmt->execute([$role_slug]);
        return $stmt->fetchAll();
    }
}
