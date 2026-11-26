<?php
namespace Mgj\ProyectoBlog2025\Models;
use Mgj\ProyectoBlog2025\Config\Parameters;
use Mgj\ProyectoBlog2025\Entities\EntradaEntity;
class EntradaModel extends Model{


   public function __construct(){
        parent::__construct();
        $this->tabla = "entradas";
    }

    public function getOne($idEntrada){

        try {

            $consulta="SELECT e.id as idEntrada, titulo, descripcion, e.fecha as fechaEntrada, e.visitas,
                            u.id as idUsuario, u.nombre as nombreUsuario, apellidos,
                            c.nombre as nombreCategoria
                    FROM entradas e join usuarios u on (e.usuario_id = u.id)
                                    join categorias c on (e.categoria_id = c.id)
                    WHERE e.id = :idEntrada";


            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':idEntrada', $idEntrada);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();

            $resultado = $sentencia->fetch();
            return $resultado;

        } catch (\PDOException $e) {
            $this->log->error("EntradaModel. Método getOne: " . $e->getMessage());
            return NULL;
        }    
        
    }

    public function getLast(){
        try {

            $consulta = "SELECT e.id as idEntrada, titulo, e.fecha as fechaEntrada, e.visitas,
                            u.id as idUsuario, u.nombre as nombreUsuario, apellidos,
                            c.id as idCategoria, c.nombre as nombreCategoria
                        FROM entradas e join usuarios u on (e.usuario_id = u.id)
                            join categorias c on (e.categoria_id = c.id)
                        ORDER BY fechaEntrada desc
                        limit " . Parameters::$LAST_ENTRADAS;


            $sentencia = $this->conn->prepare($consulta);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();

            $resultado = $sentencia->fetchAll();
            return $resultado;

        } catch (\PDOException $e) {
            $this->log->error("EntradaModel. Método getLast: " . $e->getMessage());
            return NULL;
        }      
    }

    public function getAll($limInicial = NULL, $limFinal = NULL, $search = NULL, $idUser = NULL, $idCategoria = NULL, $fechaDesde = NULL, $fechaHasta = NULL){
        try {

            $consulta = "SELECT e.id as idEntrada, titulo, e.fecha as fechaEntrada, e.visitas,
                            u.id as idUsuario, u.nombre as nombreUsuario, apellidos,
                            c.id as idCategoria, c.nombre as nombreCategoria
                        FROM entradas e join usuarios u on (e.usuario_id = u.id)
                            join categorias c on (e.categoria_id = c.id)
                        WHERE (e.titulo like :search or e.descripcion like :search) ";
            
            if (isset($idUser)) $consulta .= " and u.id = :idUser";
            if (!empty($idCategoria)) $consulta .= " and c.id = :idCategoria";
            if (!empty($fechaDesde)) $consulta .= " and e.fecha >= :fechaDesde";
            if (!empty($fechaHasta)) $consulta .= " and e.fecha <= :fechaHasta";
            
            $consulta .= " ORDER BY fechaEntrada desc";

            if (isset($limInicial) && isset($limFinal)){
                $consulta .= " limit $limInicial, $limFinal";
            }
            

            $cadBuscar = "%" . $search . "%";

            

            $sentencia = $this->conn->prepare($consulta);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->bindParam("search", $cadBuscar);
            if (isset($idUser)) $sentencia->bindParam(":idUser", $idUser);
            if (!empty($idCategoria)) $sentencia->bindParam(":idCategoria", $idCategoria);
            if (!empty($fechaDesde)) $sentencia->bindParam(":fechaDesde", $fechaDesde);
            if (!empty($fechaHasta)) $sentencia->bindParam(":fechaHasta", $fechaHasta);
            $sentencia->execute();

            $resultado = $sentencia->fetchAll();
            return $resultado;

        } catch (\PDOException $e) {
            $this->log->error("EntradaModel. Método getAll: " . $e->getMessage());
            return NULL;
        }      
    }

    

        public function getEntradasCategoria($idCategoria){
        try {

            $consulta = "SELECT e.id as idEntrada, titulo, e.fecha as fechaEntrada, e.visitas,
                            u.id as idUsuario, u.nombre as nombreUsuario, apellidos,
                            c.id as idCategoria, c.nombre as nombreCategoria
                        FROM entradas e join usuarios u on (e.usuario_id = u.id)
                            join categorias c on (e.categoria_id = c.id)
                        WHERE c.id = :idCategoria
                        ORDER BY fechaEntrada desc";


            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':idCategoria', $idCategoria);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();

            $resultado = $sentencia->fetchAll();
            return $resultado;

        } catch (\PDOException $e) {
            $this->log->error("EntradaModel. Método getEntradasCategoria: " . $e->getMessage());
            return NULL;
        }      
    }    


    public function countSearch($search, $idUsuario=NULL, $idCategoria = NULL, $fechaDesde = NULL, $fechaHasta = NULL):int{
         try {

            $consulta = "select count(*) as cuenta 
                            from entradas e
                            WHERE (e.titulo like :search or e.descripcion like :search)";
            if (isset($idUsuario)) $consulta .= " and e.usuario_id = :idUsuario";
            if (!empty($idCategoria)) $consulta .= " and e.categoria_id = :idCategoria";
            if (!empty($fechaDesde)) $consulta .= " and e.fecha >= :fechaDesde";
            if (!empty($fechaHasta)) $consulta .= " and e.fecha <= :fechaHasta";

            $cadBuscar = "%" . $search . "%";

            $sentencia = $this->conn->prepare($consulta);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->bindParam("search", $cadBuscar);
            if (isset($idUsuario)) $sentencia->bindParam(":idUsuario", $idUsuario);
            if (!empty($idCategoria)) $sentencia->bindParam(":idCategoria", $idCategoria);
            if (!empty($fechaDesde)) $sentencia->bindParam(":fechaDesde", $fechaDesde);
            if (!empty($fechaHasta)) $sentencia->bindParam(":fechaHasta", $fechaHasta);
            $sentencia->execute();
            
            $resultado = $sentencia->fetch();
            return $resultado->cuenta;

        } catch (\PDOException $e) {
            $this->log->error("EntradaModel. Método countSearch: " . $e->getMessage());
            return -1;
        }       
    }


    public function create(EntradaEntity $entrada){
        $consulta = "insert into entradas(titulo, descripcion, fecha, usuario_id, categoria_id)
        values(:titulo, :descripcion, curdate(), :usuarioId, :categoriaId)";

        try{
            $sentencia = $this->conn->prepare($consulta);
            $titulo = $entrada->getTitulo();
            $descripcion = $entrada->getDescripcion();
            $usuarioId = $entrada->getUsuarioId();
            $categoriaId = $entrada->getCategoriaId();


            $sentencia->bindParam(':titulo', $titulo);
            $sentencia->bindParam(':descripcion', $descripcion);
            $sentencia->bindParam(':usuarioId', $usuarioId);
            $sentencia->bindParam(':categoriaId', $categoriaId);

            return $sentencia->execute();                
        }catch(\PDOException $e){
            $this->log->error("EntradaModel. Método create: " . $e->getMessage(), ["EntradaEntity" => $entrada]);
            return NULL;
        }
        
    }

    public function update(EntradaEntity $entrada){
        $consulta = "update entradas 
                    set titulo = :titulo, descripcion = :descripcion, categoria_id = :categoriaId, fecha = curdate()
                    where id = :idEntrada";

        try{
            $sentencia = $this->conn->prepare($consulta);
            $idEntrada = $entrada->getId();
            $titulo = $entrada->getTitulo();
            $descripcion = $entrada->getDescripcion();
            $categoriaId = $entrada->getCategoriaId();


            $sentencia->bindParam(':idEntrada', $idEntrada);
            $sentencia->bindParam(':titulo', $titulo);
            $sentencia->bindParam(':descripcion', $descripcion);
            $sentencia->bindParam(':categoriaId', $categoriaId);

            return $sentencia->execute();                
        }catch(\PDOException $e){
            $this->log->error("EntradaModel. Método update: " . $e->getMessage(), ["EntradaEntity" => $entrada]);
            return NULL;
        }
    }

    public function delete($idEntrada){
        $consulta = "delete from entradas where id = :idEntrada";
        //$consulta = "update from entradas set borrada=1 where id = :idEntrada";

        try{
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':idEntrada', $idEntrada);
            return $sentencia->execute();                
        }catch(\PDOException $e){
            $this->log->error("EntradaModel. delete: " . $e->getMessage(), ["idEntrada" => $idEntrada]);
            return NULL;
        }
    }
    public function getEntradasUsuario($idUsuario){
        try {

            $consulta = "SELECT e.id as idEntrada, titulo, e.fecha as fechaEntrada, e.visitas,
                            u.id as idUsuario, u.nombre as nombreUsuario, apellidos,
                            c.id as idCategoria, c.nombre as nombreCategoria
                        FROM entradas e join usuarios u on (e.usuario_id = u.id)
                            join categorias c on (e.categoria_id = c.id)
                        WHERE u.id = :idUsuario
                        ORDER BY fechaEntrada desc";


            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':idUsuario', $idUsuario);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();

            $resultado = $sentencia->fetchAll();
            return $resultado;

        } catch (\PDOException $e) {
            $this->log->error("EntradaModel. Método getEntradasUsuario: " . $e->getMessage());
            return NULL;
        }      
    }
    
    public function totalEntradasUser($idUsuario) {
        try {
        $consulta = "SELECT count(*) as total
                     FROM entradas e
                     WHERE e.usuario_id = :idUsuario";

        $sentencia = $this->conn->prepare($consulta);
        $sentencia->bindParam(':idUsuario', $idUsuario);
        $sentencia->setFetchMode(\PDO::FETCH_OBJ);
        $sentencia->execute();

        $resultado = $sentencia->fetch();
        return $resultado->total;
        } catch (\PDOException $e){
            $this->log->error("EntradaModel. Método getEntradasUsuario: " . $e->getMessage());
            return NULL;
        }
    }

    public function incrementarVisitas($idEntrada){
        try {
            $consulta = "update entradas set visitas = coalesce(visitas, 0) + 1 where id = :idEntrada";
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':idEntrada', $idEntrada);
            return $sentencia->execute();
        } catch (\PDOException $e) {
            $this->log->error("EntradaModel. Método incrementarVisitas: " . $e->getMessage(), ["idEntrada" => $idEntrada]);
            return false;
        }
    }
}
