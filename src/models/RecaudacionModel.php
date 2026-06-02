<?php
namespace Daniel\Alcafe\Models;

class RecaudacionModel extends Model {

    public function __construct() {
        parent::__construct();
        $this->tabla = "visita";
    }

    // Recaudación por cliente y máquina del mes actual
    public function getRecaudacionMes() {
        try {
            $consulta = "SELECT c.nombre AS nombreCliente, c.persona_contacto AS personaContacto, m.nombre AS nombreMaquina, SUM(v.recaudacion) AS totalMes
                         FROM visita v JOIN maquina m ON (v.idMaquina = m.id)
                         JOIN maquina_centro mc ON (m.id = mc.idMaquina AND mc.fechaFin IS NULL)
                         JOIN centro ce ON (mc.idCentro = ce.id)
                         JOIN cliente c ON (ce.idCliente = c.id)
                         WHERE MONTH(v.fecha) = MONTH(CURDATE())
                         AND YEAR(v.fecha)  = YEAR(CURDATE())
                         GROUP BY m.id
                         ORDER BY totalMes DESC";

            $sentencia = $this->conn->prepare($consulta);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();
            return $sentencia->fetchAll();

        } catch (\PDOException $e) {
            $this->log->error("RecaudacionModel. Método getRecaudacionMes: " . $e->getMessage());
            return NULL;
        }
    }

    // Total recaudado en el mes actual
    public function getTotalMes() {
        try {
            $consulta = "SELECT SUM(recaudacion) AS total
                         FROM visita
                         WHERE MONTH(fecha) = MONTH(CURDATE())
                         AND   YEAR(fecha)  = YEAR(CURDATE())";

            $sentencia = $this->conn->prepare($consulta);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();
            $resultado = $sentencia->fetch();
            return $resultado->total ?? 0;

        } catch (\PDOException $e) {
            $this->log->error("RecaudacionModel. Método getTotalMes: " . $e->getMessage());
            return 0;
        }
    }
}