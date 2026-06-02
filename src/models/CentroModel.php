<?php
namespace Daniel\Alcafe\Models;

use Daniel\Alcafe\Entities\CentroEntity;

class CentroModel extends Model {

    public function __construct() {
        parent::__construct();
        $this->tabla = "centro";
    }

    // Todos los centros de un clienet
    public function getAllByCliente($idCliente) {
        try {
            $consulta = "SELECT ce.*, c.nombre AS nombreCliente
                         FROM centro ce
                         JOIN cliente c ON (ce.idCliente = c.id)
                         WHERE ce.idCliente = :idCliente
                         ORDER BY ce.nombre ASC";

            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':idCliente', $idCliente);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();
            return $sentencia->fetchAll();

        } catch (\PDOException $e) {
            $this->log->error("CentroModel. Método getAllByCliente: " . $e->getMessage());
            return NULL;
        }
    }

    // Crear un centro nuevo
    public function create(CentroEntity $centro) {
        $consulta = "INSERT INTO centro (nombre, direccion, calle, codigo_postal, numero, ciudad, idCliente)
                     VALUES (:nombre, :direccion, :calle, :codigoPostal, :numero, :ciudad, :idCliente)";

        try {
            $sentencia    = $this->conn->prepare($consulta);
            $nombre       = $centro->getNombre();
            $direccion    = $centro->getDireccion();
            $calle        = $centro->getCalle();
            $codigoPostal = $centro->getCodigoPostal();
            $numero       = $centro->getNumero();
            $ciudad       = $centro->getCiudad();
            $idCliente    = $centro->getIdCliente();

            $sentencia->bindParam(':nombre',       $nombre);
            $sentencia->bindParam(':direccion',    $direccion);
            $sentencia->bindParam(':calle',        $calle);
            $sentencia->bindParam(':codigoPostal', $codigoPostal);
            $sentencia->bindParam(':numero',       $numero);
            $sentencia->bindParam(':ciudad',       $ciudad);
            $sentencia->bindParam(':idCliente',    $idCliente);

            return $sentencia->execute();

        } catch (\PDOException $e) {
            $this->log->error("CentroModel. Método create: " . $e->getMessage(), ["CentroEntity" => $centro]);
            return NULL;
        }
    }

    // Obtener el último id del cliente insertado
    public function getLastInsertId() {
        return $this->conn->lastInsertId();
    }

    // Asignar maquina a un centro
    public function asignarMaquina($idCentro, $idMaquina) {
        try {
            $consulta = "INSERT INTO maquina_centro (idCentro, idMaquina, fechaInicio)
                         VALUES (:idCentro, :idMaquina, CURDATE())";

            $conexion  = \Daniel\Alcafe\Database\Conexion::conectar();
            $sentencia = $conexion->prepare($consulta);
            $sentencia->bindParam(':idCentro',  $idCentro);
            $sentencia->bindParam(':idMaquina', $idMaquina);
            $sentencia->execute();

        } catch (\PDOException $e) {
            $this->log->error("CentroController. Método asignarMaquina: " . $e->getMessage());
        }
    }
}