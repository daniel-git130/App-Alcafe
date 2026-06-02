<?php
namespace Daniel\Alcafe\Models;

class TecnicoModel extends Model {

    public function __construct() {
        parent::__construct();
        $this->tabla = "tecnico";
    }

    // Busca el técnico por email para el login
    public function login($email) {
        $consulta = "SELECT * FROM tecnico WHERE email = :email";

        try {
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':email', $email);
            $sentencia->execute();
            return $sentencia->fetch(\PDO::FETCH_OBJ);

        } catch (\PDOException $e) {
            $this->log->error("TecnicoModel. Método login: " . $e->getMessage(), ["email" => $email]);
            return NULL;
        }
    }
}