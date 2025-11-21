<?php
require_once __DIR__ . '/../Core/Database.php';

class AssetModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /** ===========================
     *  MÉTODOS PARA ACTIVOS
     * =========================== */

    /** Obtener todos los activos */
    public function obtenerActivos() {
        $sql = "SELECT a.*, c.nombre_categoria, e.nombre_estado
                FROM Activos a
                JOIN Categorias_Activos c ON a.id_categoria = c.id_categoria
                JOIN Estados_Activos e ON a.id_estado_activo = e.id_estado_activo
                WHERE a.activo = TRUE";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Obtener activo por ID */
    public function obtenerActivoPorId($id) {
        $sql = "SELECT * FROM Activos WHERE id_activo = :id AND activo = TRUE";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** Crear nuevo activo */
    public function crearActivo($data) {
        try {
            $sql = "INSERT INTO Activos (
                        nombre_activo, id_categoria, id_estado_activo,
                        ubicacion, fecha_adquisicion, fecha_fuera_servicio, activo
                    ) VALUES (
                        :nombre_activo, :id_categoria, :id_estado_activo,
                        :ubicacion, :fecha_adquisicion, :fecha_fuera_servicio, TRUE
                    )";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':nombre_activo' => $data['nombre_activo'],
                ':id_categoria' => $data['id_categoria'],
                ':id_estado_activo' => $data['id_estado'],
                ':ubicacion' => $data['ubicacion'],
                ':fecha_adquisicion' => $data['fecha_adquisicion'],
                ':fecha_fuera_servicio' => $data['fecha_fuera_servicio']
            ]);
        } catch (PDOException $e) {
            error_log("Error al crear activo: " . $e->getMessage());
            return false;
        }
    }

    /** Actualizar activo (solo estado y descripción) */
    public function actualizarActivo($data) {
    try {
        $sql = "UPDATE Activos SET
                    id_estado_activo = :id_estado,
                    fecha_adquisicion = :fecha_adquisicion,
                    fecha_fuera_servicio = :fecha_fuera_servicio
                WHERE id_activo = :id_activo";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_estado' => $data['id_estado'],
            ':fecha_adquisicion' => $data['fecha_adquisicion'],
            ':fecha_fuera_servicio' => !empty($data['fecha_fuera_servicio']) ? $data['fecha_fuera_servicio'] : null,
            ':id_activo' => $data['id_activo']
        ]);
    } catch (PDOException $e) {
        error_log("Error al actualizar activo: " . $e->getMessage());
        return false;
    }
}

    /** Eliminar (baja lógica) activo */
    public function eliminarActivo($id) {
        try {
            $stmt = $this->db->prepare("UPDATE Activos SET activo = FALSE WHERE id_activo = :id");
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Error al eliminar activo: " . $e->getMessage());
            return false;
        }
    }

    /** ===========================
     *  MÉTODOS DE CATÁLOGOS
     * =========================== */

    public function obtenerCategorias() {
        return $this->db->query("SELECT * FROM Categorias_Activos")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerEstados() {
        return $this->db->query("SELECT * FROM Estados_Activos")->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>