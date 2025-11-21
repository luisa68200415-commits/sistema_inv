<?php
require_once __DIR__ . '/../Models/VentaModel.php';

class VentasController {
    private $ventaModel;

    public function __construct() {
        verificarSesion();
        $this->ventaModel = new VentaModel();
    }

    public function mostrarFormularioVenta() {
        require_once __DIR__ . '/../../views/ventas/registrar_venta.php';
    }

    public function procesarVenta() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF($_POST['csrf_token'])) {
                redirigirConMensaje('/ventas', 'error', 'Token CSRF inválido.');
            }

            $items = json_decode($_POST['items'], true);
            $total = $_POST['total_venta'];

            if (empty($items) || $total <= 0) {
                redirigirConMensaje('/ventas', 'error', 'Datos inválidos.');
            }

            $idVenta = $this->ventaModel->registrarVenta($total);
            $this->ventaModel->registrarDetalleVenta($idVenta, $items);

            header("Location: /ventas/ticket?id=" . $idVenta);
            exit;
        }
    }

    public function mostrarTicketVenta($idVenta) {
        $venta = $this->ventaModel->obtenerVentaPorId($idVenta);
        $detalles = $this->ventaModel->obtenerDetallesVenta($idVenta);
        require_once __DIR__ . '/../../views/ventas/ticket_venta.php';
    }
}