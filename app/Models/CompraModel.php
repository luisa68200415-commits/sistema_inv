<?php
require_once __DIR__ . '/../Core/Database.php';

class CompraModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function registrarCompra($total) {
        $sql = "INSERT INTO Compras (total) VALUES (:total) RETURNING id_compra";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':total' => $total]);
        return $stmt->fetchColumn();
    }

    public function obtenerTotalCompras() {
        $sql = "SELECT COUNT(*) FROM Compras";
        return $this->db->query($sql)->fetchColumn();
    }
}