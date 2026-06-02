<?php
namespace Daniel\Alcafe\Models;

use Psr\Log\LoggerInterface;
use Daniel\Alcafe\Helpers\LogFactory;
use Daniel\Alcafe\Database\Conexion;

class Model {
    protected LoggerInterface $log;
    protected $conn;
    protected $tabla;

    public function __construct() {
        $this->log  = LogFactory::getLogger("Model");
        $this->conn = Conexion::conectar();
    }

    public function getOne($id) {
        try {
            $consulta = "SELECT * FROM {$this->tabla} WHERE id = :id";
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':id', $id);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();
            return $sentencia->fetch();
        } catch (\PDOException $e) {
            $this->log->error("Model. Método getOne: " . $e->getMessage());
            return NULL;
        }
    }

    public function getAll(){
        try {

            $consulta = "select * from {$this->tabla}";

            $sentencia = $this->conn->prepare($consulta);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();
            
            $resultado = $sentencia->fetchAll();
            return $resultado;

        } catch (\PDOException $e) {
            // Registrar en un sistema de Log
            $this->log->error("Model. Método getAll: " . $e->getMessage());
            return NULL;
        }        
    }

    public function count(): int {
        try {
            $consulta = "SELECT count(*) as cuenta FROM {$this->tabla}";
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();
            $resultado = $sentencia->fetch();
            return $resultado->cuenta;
        } catch (\PDOException $e) {
            $this->log->error("Model. Método count: " . $e->getMessage());
            return -1;
        }
    }
}