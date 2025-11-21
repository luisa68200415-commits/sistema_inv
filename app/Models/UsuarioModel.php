<?php
require_once __DIR__ . '/../Core/Database.php';

class UsuarioModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

public function obtenerRoles() {
        $sql = "SELECT id_rol, nombre_rol FROM Roles";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Registrar nuevo usuario */
    public function registrarUsuario($data) {
        try {
            $sql = "INSERT INTO Usuarios (
                        nombre, apellido_paterno, apellido_materno,
                        correo, telefono, password_hash, id_rol, activo
                    ) VALUES (
                        :nombre, :apellido_paterno, :apellido_materno,
                        :correo, :telefono, :password_hash, :id_rol, TRUE
                    )";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':nombre' => $data['nombre'],
                ':apellido_paterno' => $data['apellido_paterno'],
                ':apellido_materno' => $data['apellido_materno'],
                ':correo' => $data['correo'],
                ':telefono' => $data['telefono'],
                ':password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
                ':id_rol' => $data['id_rol']
            ]);
        } catch (PDOException $e) {
            error_log("Error al registrar usuario: " . $e->getMessage());
            return false;
        }
    }

    /** Verificar si el correo existe */
    public function correoExiste($correo) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM Usuarios WHERE correo = :correo");
        $stmt->execute([':correo' => $correo]);
        return $stmt->fetchColumn() > 0;
    }

    /** Obtener usuario por correo (login) */
    public function obtenerUsuarioPorCorreo($correo) {
        $stmt = $this->db->prepare("SELECT * FROM Usuarios WHERE correo = :correo AND activo = TRUE");
        $stmt->execute([':correo' => $correo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** Obtener todos los usuarios activos */
    public function obtenerUsuarios() {
        $sql = "SELECT u.*, r.nombre_rol
                FROM Usuarios u
                JOIN Roles r ON u.id_rol = r.id_rol
                WHERE u.activo = TRUE";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Obtener usuario por ID */
    public function obtenerUsuarioPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM Usuarios WHERE id_usuario = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** Actualizar datos del usuario */
    public function actualizarUsuario($data) {
        try {
            $sql = "UPDATE Usuarios SET
                        nombre = :nombre,
                        apellido_paterno = :apellido_paterno,
                        apellido_materno = :apellido_materno,
                        correo = :correo,
                        telefono = :telefono,
                        id_rol = :id_rol
                    WHERE id_usuario = :id_usuario";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':nombre' => $data['nombre'],
                ':apellido_paterno' => $data['apellido_paterno'],
                ':apellido_materno' => $data['apellido_materno'],
                ':correo' => $data['correo'],
                ':telefono' => $data['telefono'],
                ':id_rol' => $data['id_rol'],
                ':id_usuario' => $data['id_usuario']
            ]);
        } catch (PDOException $e) {
            error_log("Error al actualizar usuario: " . $e->getMessage());
            return false;
        }
    }

    /** Desactivar usuario (baja lógica) */
    public function desactivarUsuario($id) {
        try {
            $stmt = $this->db->prepare("UPDATE Usuarios SET activo = FALSE WHERE id_usuario = :id");
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Error al desactivar usuario: " . $e->getMessage());
            return false;
        }
    }

    /** Actualizar contraseña */
    public function actualizarPassword($id, $nuevaPassword) {
        try {
            $stmt = $this->db->prepare("UPDATE Usuarios SET password_hash = :password WHERE id_usuario = :id");
            return $stmt->execute([
                ':password' => password_hash($nuevaPassword, PASSWORD_DEFAULT),
                ':id' => $id
            ]);
        } catch (PDOException $e) {
            error_log("Error al actualizar contraseña: " . $e->getMessage());
            return false;
        }
    }
    public function obtenerContactosSecundarios($id_usuario) {
    $sql = "SELECT id_contacto, tipo_contacto, valor_contacto 
            FROM usuario_contactos 
            WHERE id_usuario = :id_usuario";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id_usuario' => $id_usuario]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>