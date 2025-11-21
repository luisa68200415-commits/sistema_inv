<?php
require_once __DIR__ . '/../Core/Database.php';

class VentaModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function registrarVenta($total) {
        $sql = "INSERT INTO Ventas (total) VALUES (:total) RETURNING id_venta";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':total' => $total]);
        return $stmt->fetchColumn();
    }

    public function registrarDetalleVenta($idVenta, $items) {
        $sql = "INSERT INTO Detalle_Venta (id_venta, producto, variante, cantidad, precio, subtotal)
                VALUES (:id_venta, :producto, :variante, :cantidad, :precio, :subtotal)";
        $stmt = $this->db->prepare($sql);
        foreach ($items as $item) {
            $stmt->execute([
                ':id_venta' => $idVenta,
                ':producto' => $item['producto'],
                ':variante' => $item['variante'],
                ':cantidad' => $item['cantidad'],
                ':precio' => $item['precio'],
                ':subtotal' => $item['subtotal']
            ]);
        }
    }

    public function obtenerVentaPorId($idVenta) {
        $sql = "SELECT * FROM Ventas WHERE id_venta = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idVenta]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerDetallesVenta($idVenta) {
        $sql = "SELECT * FROM Detalle_Venta WHERE id_venta = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idVenta]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerTotalVentas() {
        $sql = "SELECT COALESCE(SUM(total_venta), 0) FROM Ventas";
        return $this->db->query($sql)->fetchColumn();
    }
}