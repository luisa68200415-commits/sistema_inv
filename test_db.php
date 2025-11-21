<?php
require_once 'app/Core/Database.php';

$db = new Database();
$conn = $db->getConnection();

if ($conn) {
    echo "Conexión exitosa a la base de datos.";
} else {
    echo "Error al conectar.";
}
?>
