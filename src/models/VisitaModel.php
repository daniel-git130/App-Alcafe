<?php
namespace Daniel\Alcafe\Models;

use Daniel\Alcafe\Entities\VisitaEntity;

class VisitaModel extends Model {

    public function __construct() {
        parent::__construct();
        $this->tabla = "visita";
    }

    // Enseña todas las visitas
    public function getAllVisitas() {
        try {
            $consulta = "SELECT v.id AS idVisita, v.fecha AS fecha, v.recaudacion AS recaudacion, v.incidencia AS incidencia, m.nombre AS nombreMaquina, c.nombre AS nombreCliente
                         FROM visita v JOIN maquina m ON (v.idMaquina = m.id)
                         JOIN maquina_centro mc ON (m.id = mc.idMaquina AND mc.fechaFin IS NULL)
                         JOIN centro ce ON (mc.idCentro = ce.id)
                         JOIN cliente c ON (ce.idCliente = c.id)
                         ORDER BY v.fecha DESC";

            $sentencia = $this->conn->prepare($consulta);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();
            return $sentencia->fetchAll();

        } catch (\PDOException $e) {
            $this->log->error("VisitaModel. Método getAllVisitas: " . $e->getMessage());
            return NULL;
        }
    }

    // Enseña las vistas registradas hoy
    public function getVisitasHoy() {
        try {
            $consulta = "SELECT v.id AS idVisita, v.fecha AS fecha, v.recaudacion AS recaudacion, v.incidencia AS incidencia, m.nombre AS nombreMaquina, c.nombre AS nombreCliente
                         FROM visita v JOIN maquina m ON (v.idMaquina = m.id)
                         JOIN maquina_centro mc ON (m.id = mc.idMaquina AND mc.fechaFin IS NULL)
                         JOIN centro ce ON (mc.idCentro = ce.id)
                         JOIN cliente c ON (ce.idCliente = c.id)
                         WHERE v.fecha = CURDATE()
                         ORDER BY v.id DESC";

            $sentencia = $this->conn->prepare($consulta);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();
            return $sentencia->fetchAll();

        } catch (\PDOException $e) {
            $this->log->error("VisitaModel. Método getVisitasHoy: " . $e->getMessage());
            return NULL;
        }
    }

    // Crear una visita nueva
    public function create(VisitaEntity $visita) {
        // La recuadacion no puede ser negativa
        if (!$visita->validarRecaudacion()) {
            $this->log->error("VisitaModel. Método create: recaudación negativa.");
            return NULL;
        }

        $consulta = "INSERT INTO visita (fecha, recaudacion, incidencia, idMaquina, idTecnico)
                     VALUES (:fecha, :recaudacion, :incidencia, :idMaquina, :idTecnico)";

        try {
            $sentencia   = $this->conn->prepare($consulta);
            $fecha       = $visita->getFecha();
            $recaudacion = $visita->getRecaudacion();
            $incidencia  = $visita->getIncidencia();
            $idMaquina   = $visita->getIdMaquina();
            $idTecnico   = $visita->getIdTecnico();

            $sentencia->bindParam(':fecha',       $fecha);
            $sentencia->bindParam(':recaudacion', $recaudacion);
            $sentencia->bindParam(':incidencia',  $incidencia);
            $sentencia->bindParam(':idMaquina',   $idMaquina);
            $sentencia->bindParam(':idTecnico',   $idTecnico);

            return $sentencia->execute();

        } catch (\PDOException $e) {
            $this->log->error("VisitaModel. Método create: " . $e->getMessage(), ["VisitaEntity" => $visita]);
            return NULL;
        }
    }

    // Eliminar una visita
    public function delete($idVisita) {
        $consulta = "DELETE FROM visita WHERE id = :idVisita";

        try {
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':idVisita', $idVisita);
            return $sentencia->execute();

        } catch (\PDOException $e) {
            $this->log->error("VisitaModel. Método delete: " . $e->getMessage(), ["idVisita" => $idVisita]);
            return NULL;
        }
    }
}