<?php
namespace Mgj\ProyectoBlog2025\Models;
use Mgj\ProyectoBlog2025\Entities\CategoriaEntity;
class CategoriaModel extends Model{
    public function __construct(){
        parent::__construct();
        $this->tabla = "categorias";
    }

    public function getLimit($limite){

        try {

            $consulta = "SELECT c.id as id, c.nombre as nombre
                    FROM categorias c left join entradas e on (c.id = e.categoria_id)
                    GROUP BY c.id, c.nombre
                    ORDER BY count(*) desc
                    limit $limite";


            $sentencia = $this->conn->prepare($consulta);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();

            $resultado = $sentencia->fetchAll();
            return $resultado;

        } catch (\PDOException $e) {
            $this->log->error(message: "CategoriaModel. Método getLimit: " . $e->getMessage());
            return NULL;
        }      

    }

    public function getAllConNumEntradas(){

        try {

            $consulta = "SELECT c.id as id, c.nombre as nombreCategoria, count(e.titulo) as numEntradas
                    FROM categorias c left join entradas e on (c.id = e.categoria_id)
                    GROUP BY c.id, c.nombre
                    ORDER BY count(*) desc";


            $sentencia = $this->conn->prepare($consulta);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();

            $resultado = $sentencia->fetchAll();
            return $resultado;

        } catch (\PDOException $e) {
            $this->log->error(message: "CategoriaModel. Método getAllConNumEntradas: " . $e->getMessage());
            return NULL;
        }      

    }

    public function create(CategoriaEntity $categoria){
        $consulta = "insert into categorias(nombre) values(:nombre)";

        try{
            $sentencia = $this->conn->prepare($consulta);
            $nombreCategoria = $categoria->getNombre();
            $sentencia->bindParam(':nombre', $nombreCategoria);
            return $sentencia->execute();                
        }catch(\PDOException $e){
            $this->log->error("CategoriaModel. Método create: " . $e->getMessage(), ["CategoriaEntity" => $categoria]);
            return NULL;
        }
        
    }
}