<?php

namespace Daniel\Alcafe\Models;

use Daniel\Alcafe\Entities\MaquinaEntity;

class MaquinaModel extends Model {

    public function __construct() {
        parent::__construct();
        $this->tabla = "maquina";
    }

    //Consulta que trae todas las maquinas
    public function getAllMaquinas() {
        try {

            $consulta = "SELECT m.id AS idMaquina, m.nombre AS nombreMaquina, m.cadaXsemanas AS cadaXsemanas, mo.nombreModelo AS nombreModelo,
                        c.nombre AS nombreCliente,
                        ce.nombre AS nombreCentro,
                        MAX(v.fecha) AS ultimaVisita,

                        SUM(CASE WHEN MONTH(v.fecha) = MONTH(CURDATE()) AND YEAR(v.fecha) = YEAR(CURDATE()) THEN v.recaudacion ELSE 0 END) AS recaudacionMes,

                        ROUND(AVG(v.recaudacion), 2) AS mediaRecaudacion
                        FROM maquina m LEFT JOIN maquina_centro mc  ON (m.id = mc.idMaquina AND mc.fechaFin IS NULL)
                        LEFT JOIN centro ce ON (mc.idCentro = ce.id)
                        LEFT JOIN cliente c ON (ce.idCliente = c.id)
                        LEFT JOIN modelo mo ON (m.idModelo = mo.id)
                        LEFT JOIN visita v ON (m.id = v.idMaquina)
                        GROUP BY m.id
                        ORDER BY m.nombre ASC";

            $sentencia = $this->conn->prepare($consulta);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();
            return $sentencia->fetchAll();
        
        }catch (\PDOException $e) {
            $this->log->error("MaquinaModel. Método getAll: " . $e->getMessage());
            return NULL;
        }
    }

    public function getEditarMaquina($idMaquina) {
        try {
            $consulta = "SELECT mo.nombre AS nombreModelo, ce.nombre AS nombreCentro, m.id AS idMaquina, m.nombre AS nombreMaquina, m.fecha_compra
                        FROM maquina m
                        LEFT JOIN modelo mo ON (m.idModelo = mo.id)
                        LEFT JOIN maquina_centro mc ON (m.id = mc.idMaquina)
                        LEFT JOIN centro ce ON (mc.idCentro = ce.id AND mc.fechaFin IS NULL)
                        WHERE m.id = :idMaquina";
                        
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':idMaquina', $idMaquina);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();
            return $sentencia->fetch();
        } catch (\PDOException $e) {
            $this->log->error("MaquinaModel. Método getEditarMaquina: " . $e->getMessage(), ["idMaquina" => $idMaquina]);
            return NULL;
        }
    }

    public function create(MaquinaEntity $maquina) {
        $consulta = "INSERT INTO maquina (nombre, fecha_compra, cadaXsemanas, idModelo, idProveedor, idTipoMaquina)
                    VALUES (:nombre, :fechaCompra, :cadaXsemanas, :idModelo, :idProveedor, :idTipoMaquina)";

        try {
            $sentencia = $this->conn->prepare($consulta);
            $nombre        = $maquina->getNombre();
            $fechaCompra   = $maquina->getFechaCompra();
            $cadaXsemanas  = $maquina->getCadaXsemanas();
            $idModelo      = $maquina->getIdModelo();
            $idProveedor   = $maquina->getIdProveedor();
            $idTipoMaquina = $maquina->getIdTipoMaquina();

            $sentencia->bindParam(':nombre',        $nombre);
            $sentencia->bindParam(':fechaCompra',   $fechaCompra);
            $sentencia->bindParam(':cadaXsemanas',  $cadaXsemanas);
            $sentencia->bindParam(':idModelo',      $idModelo);
            $sentencia->bindParam(':idProveedor',   $idProveedor);
            $sentencia->bindParam(':idTipoMaquina', $idTipoMaquina);

            return $sentencia->execute();

        } catch (\PDOException $e) {
            $this->log->error("MaquinaModel. Método create: " . $e->getMessage(), ["MaquinaEntity" => $maquina]);
            return NULL;
        }
    }

    public function update(MaquinaEntity $maquina) {
        $consulta = "UPDATE maquina
                    SET nombre = :nombre, fecha_compra = :fechaCompra, cadaXsemanas = :cadaXsemanas,
                    idModelo = :idModelo, idProveedor = :idProveedor, idTipoMaquina = :idTipoMaquina
                    WHERE id = :idMaquina";

        try {
            $sentencia = $this->conn->prepare($consulta);
            $idMaquina     = $maquina->getId();
            $nombre        = $maquina->getNombre();
            $fechaCompra   = $maquina->getFechaCompra();
            $cadaXsemanas  = $maquina->getCadaXsemanas();
            $idModelo      = $maquina->getIdModelo();
            $idProveedor   = $maquina->getIdProveedor();
            $idTipoMaquina = $maquina->getIdTipoMaquina();

            $sentencia->bindParam(':idMaquina',     $idMaquina);
            $sentencia->bindParam(':nombre',        $nombre);
            $sentencia->bindParam(':fechaCompra',   $fechaCompra);
            $sentencia->bindParam(':cadaXsemanas',  $cadaXsemanas);
            $sentencia->bindParam(':idModelo',      $idModelo);
            $sentencia->bindParam(':idProveedor',   $idProveedor);
            $sentencia->bindParam(':idTipoMaquina', $idTipoMaquina);

            return $sentencia->execute();

        } catch (\PDOException $e) {
            $this->log->error("MaquinaModel. Método update: " . $e->getMessage(), ["MaquinaEntity" => $maquina]);
            return NULL;
        }
    }

    public function delete($idMaquina) {
        $consulta = "DELETE FROM maquina WHERE id = :idMaquina";

        try {
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':idMaquina', $idMaquina);
            return $sentencia->execute();

        } catch (\PDOException $e) {
            $this->log->error("MaquinaModel. Método delete: " . $e->getMessage(), ["idMaquina" => $idMaquina]);
            return NULL;
        }
    }
    //Actualiza el campo cadaXsemanas de una maquina
    public function actualizarCadaXsemanas($idMaquina, $cadaXsemanas) {
        $consulta = "UPDATE maquina SET cadaXsemanas = :cadaXsemanas WHERE id = :idMaquina";

        try {
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':cadaXsemanas', $cadaXsemanas);
            $sentencia->bindParam(':idMaquina', $idMaquina);
            return $sentencia->execute();

        } catch (\PDOException $e) {
            $this->log->error("MaquinaModel. Método actualizarCadaXsemanas: " . $e->getMessage(), ["idMaquina" => $idMaquina, "cadaXsemanas" => $cadaXsemanas]);
            return NULL;
        }
    }

    public function getProximasVisitas() {
    try {
        $consulta = "SELECT m.id AS idMaquina, m.nombre AS nombreMaquina, m.cadaXsemanas  AS cadaXsemanas, c.nombre AS nombreCliente, MAX(v.fecha) AS ultimaVisita, DATE_ADD(MAX(v.fecha), 
                     INTERVAL m.cadaXsemanas WEEK) AS proximaVisita
                     FROM maquina m LEFT JOIN maquina_centro mc ON (m.id = mc.idMaquina AND mc.fechaFin IS NULL)
                     LEFT JOIN centro ce ON (mc.idCentro = ce.id)
                     LEFT JOIN cliente c ON (ce.idCliente = c.id)
                     LEFT JOIN visita v ON (m.id = v.idMaquina)
                     GROUP BY m.id
                     ORDER BY proximaVisita ASC";

        $sentencia = $this->conn->prepare($consulta);
        $sentencia->setFetchMode(\PDO::FETCH_OBJ);
        $sentencia->execute();
        return $sentencia->fetchAll();

    } catch (\PDOException $e) {
        $this->log->error("MaquinaModel. Método getProximasVisitas: " . $e->getMessage());
        return NULL;
    }
    }

    /**
    * Visitas programadas cuya próxima fecha cae dentro del mes indicado (formato Y-m).
    */
    public function getProgramadasDelMes(string $mes) {
    try {
        $consulta = "SELECT m.id AS idMaquina, m.nombre AS nombreMaquina, m.cadaXsemanas AS cadaXsemanas,
                            c.nombre AS nombreCliente, MAX(v.fecha) AS ultimaVisita,
                            DATE_ADD(MAX(v.fecha), INTERVAL m.cadaXsemanas WEEK) AS proximaVisita
                     FROM maquina m
                     LEFT JOIN maquina_centro mc ON (m.id = mc.idMaquina AND mc.fechaFin IS NULL)
                     LEFT JOIN centro ce ON (mc.idCentro = ce.id)
                     LEFT JOIN cliente c ON (ce.idCliente = c.id)
                     LEFT JOIN visita v ON (m.id = v.idMaquina)
                     GROUP BY m.id
                     HAVING DATE_FORMAT(proximaVisita, '%Y-%m') = :mes
                     ORDER BY proximaVisita ASC";

        $sentencia = $this->conn->prepare($consulta);
        $sentencia->setFetchMode(\PDO::FETCH_OBJ);
        $sentencia->execute([':mes' => $mes]);
        return $sentencia->fetchAll();

    } catch (\PDOException $e) {
        $this->log->error("MaquinaModel. Método getProgramadasDelMes: " . $e->getMessage());
        return NULL;
    }
    }

    /**
    * Visitas vencidas (fecha anterior a hoy) que NO pertenecen al mes indicado,
    * para que no se pierdan de vista al cambiar de mes.
        */
    public function getVencidasFueraDelMes(string $mes) {
    try {
        $consulta = "SELECT m.id AS idMaquina, m.nombre AS nombreMaquina, m.cadaXsemanas AS cadaXsemanas,
                            c.nombre AS nombreCliente, MAX(v.fecha) AS ultimaVisita,
                            DATE_ADD(MAX(v.fecha), INTERVAL m.cadaXsemanas WEEK) AS proximaVisita
                     FROM maquina m
                     LEFT JOIN maquina_centro mc ON (m.id = mc.idMaquina AND mc.fechaFin IS NULL)
                     LEFT JOIN centro ce ON (mc.idCentro = ce.id)
                     LEFT JOIN cliente c ON (ce.idCliente = c.id)
                     LEFT JOIN visita v ON (m.id = v.idMaquina)
                     GROUP BY m.id
                     HAVING proximaVisita < CURDATE()
                        AND DATE_FORMAT(proximaVisita, '%Y-%m') <> :mes
                     ORDER BY proximaVisita ASC";

        $sentencia = $this->conn->prepare($consulta);
        $sentencia->setFetchMode(\PDO::FETCH_OBJ);
        $sentencia->execute([':mes' => $mes]);
        return $sentencia->fetchAll();

    } catch (\PDOException $e) {
        $this->log->error("MaquinaModel. Método getVencidasFueraDelMes: " . $e->getMessage());
        return NULL;
    }
    }
}
?>