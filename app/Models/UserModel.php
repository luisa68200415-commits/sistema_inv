<?php
// app/Models/UserModel.php

require_once __DIR__ . '/../Core/Database.php';

class UserModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Registrar nuevo usuario
   public function registrarUsuario($nombre, $apellido_paterno, $apellido_materno, $correo, $telefono, $password_hash, $id_rol = 2) {
    try {
        $sql = "INSERT INTO Usuarios (nombre, apellido_paterno, apellido_materno, correo, telefono, password_hash, id_rol, activo)
                VALUES (:nombre, :apellido_paterno, :apellido_materno, :correo, :telefono, :password_hash, :id_rol, TRUE)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':apellido_paterno', $apellido_paterno);
        $stmt->bindParam(':apellido_materno', $apellido_materno);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':password_hash', $password_hash);
        $stmt->bindParam(':id_rol', $id_rol);
        $stmt->execute();
        return true;
    } catch (PDOException $e) {
        // Guarda el error en el log y en la sesión
        error_log("Error al registrar usuario: " . $e->getMessage());
        $_SESSION['error'] = "Error al registrar usuario: " . $e->getMessage();
        return false;
    }
}

    // Buscar usuario por correo
    public function obtenerUsuarioPorCorreo($correo) {
        $sql = "SELECT * FROM Usuarios WHERE correo = :correo AND activo = TRUE";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Verificar si el correo ya está registrado
    public function correoExiste($correo) {
        $sql = "SELECT COUNT(*) FROM Usuarios WHERE correo = :correo";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }
}
?>