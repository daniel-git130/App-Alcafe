<?php

namespace Daniel\Alcafe\Models;

use Daniel\Alcafe\Entities\ClienteEntity;

class ClienteModel extends Model {

    public function __construct() {
        parent::__construct();
        $this->tabla = "cliente";
    }

    //Consulta que trae a todos los clientes
    public function getAllClientes() {
        try {

            $consulta = "SELECT c.id as idCliente, c.nombre as nombreEmpresa, c.persona_contacto, c.telefono as telefono,
                        mo.nombreModelo as nombreModelo, c.calle as calle, count(m.id) as totalMaquinas
                        FROM cliente c LEFT JOIN centro ce ON (c.id = ce.idCliente)
                        LEFT JOIN maquina_centro mc ON (ce.id = mc.idCentro)
                        LEFT JOIN maquina m ON (mc.idMaquina = m.id)
                        LEFT JOIN modelo mo ON (m.idModelo = mo.id)
                        GROUP BY (c.id) ORDER BY c.nombre ASC";

            $sentencia = $this->conn->prepare($consulta);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();
            return $sentencia->fetchAll(); 
            
        } catch (\PDOException $e) {
            $this->log->error("ClienteModel. Método getAll: " . $e->getMessage());
            return NULL;
        }
    }

    public function create(ClienteEntity $cliente) {
        $consulta = "INSERT INTO cliente (nombre, telefono, CIF, persona_contacto, sector, direccion, calle)
                    VALUES (:nombre, :telefono, :CIF, :personaContacto, :sector, :direccion, :calle)";

        try {
            $sentencia = $this->conn->prepare($consulta);
            $nombre          = $cliente->getNombre();
            $telefono        = $cliente->getTelefono();
            $CIF             = $cliente->getCIF();
            $personaContacto = $cliente->getPersonaContacto();
            $sector          = $cliente->getSector();
            $direccion       = $cliente->getDireccion();
            $calle           = $cliente->getCalle();

            $sentencia->bindParam(':nombre',          $nombre);
            $sentencia->bindParam(':telefono',        $telefono);
            $sentencia->bindParam(':CIF',             $CIF);
            $sentencia->bindParam(':personaContacto', $personaContacto);
            $sentencia->bindParam(':sector',          $sector);
            $sentencia->bindParam(':direccion',       $direccion);
            $sentencia->bindParam(':calle',           $calle);

            return $sentencia->execute();

        } catch (\PDOException $e) {
            $this->log->error("ClienteModel. Método create: " . $e->getMessage(), ["ClienteEntity" => $cliente]);
            return NULL;
        }
    }

    public function update(ClienteEntity $cliente) {
        $consulta = "UPDATE cliente
                    SET nombre = :nombre, telefono = :telefono, CIF = :CIF,
                        persona_contacto = :personaContacto, sector = :sector,
                        direccion = :direccion, calle = :calle
                    WHERE id = :idCliente";

        try {
            $sentencia = $this->conn->prepare($consulta);
            $idCliente       = $cliente->getId();
            $nombre          = $cliente->getNombre();
            $telefono        = $cliente->getTelefono();
            $CIF             = $cliente->getCIF();
            $personaContacto = $cliente->getPersonaContacto();
            $sector          = $cliente->getSector();
            $direccion       = $cliente->getDireccion();
            $calle           = $cliente->getCalle();

            $sentencia->bindParam(':idCliente',       $idCliente);
            $sentencia->bindParam(':nombre',          $nombre);
            $sentencia->bindParam(':telefono',        $telefono);
            $sentencia->bindParam(':CIF',             $CIF);
            $sentencia->bindParam(':personaContacto', $personaContacto);
            $sentencia->bindParam(':sector',          $sector);
            $sentencia->bindParam(':direccion',       $direccion);
            $sentencia->bindParam(':calle',           $calle);

            return $sentencia->execute();

        } catch (\PDOException $e) {
            $this->log->error("ClienteModel. Método update: " . $e->getMessage(), ["ClienteEntity" => $cliente]);
            return NULL;
        }
    }

    public function getLastInsertId() {
        return $this->conn->lastInsertId();
    }
}

?>