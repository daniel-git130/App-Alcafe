<?php
namespace Mgj\ProyectoBlog2025\Models;
use Mgj\ProyectoBlog2025\Entities\UserEntity;

class UsuarioModel extends Model{

    public function __construct(){
        parent::__construct();
        $this->tabla = "usuarios";
    }

    public function register(UserEntity $user){
        try {
            $consulta = "insert into usuarios(nombre, apellidos, email, password, fecha, rol)
                        values (:nombre, :apellidos, :email, :password, curdate(), 'USER')";

            $passwordSecure =  $user->getPasswordSecure();
            $nombre = $user->getNombre();
            $apellidos = $user->getApellidos();
            $email = $user->getEmail();

            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':nombre', $nombre);
            $sentencia->bindParam(':apellidos', $apellidos);
            $sentencia->bindParam(':email', $email);
            $sentencia->bindParam(':password', $passwordSecure);

            return $sentencia->execute();

        } catch (\PDOException $e) {
            $this->log->error("UsuarioModel. Método register: " . $e->getMessage(), ["userEntity" => $user]);
            return false;
        }  

    }

    public function login($email){
        $consulta =" select * from usuarios where email = :email";
        try{
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':email', $email);
            $sentencia->execute();

            // Se retorna el objeto:
            return $sentencia->fetch(\PDO::FETCH_OBJ);
        }catch(\PDOException $e){
            $this->log->error("UsuarioModel. Método login: " . $e->getMessage(), ["email" => $email]);
            return NULL;
        }
    }

    public function update(UserEntity $user){
            $consulta = "update usuarios set nombre=:nombre, apellidos=:apellidos";
            if ($user->getPasswordSecure())  $consulta .= ", password=:password";
            $consulta .= " where id = :idUsuario";
            
            try{
                $idUsuario =  $user->getId();
                $nombre = $user->getNombre();
                $apellidos = $user->getApellidos();
                $email = $user->getEmail();
                $passwordSecure = $user->getPasswordSecure();

                $sentencia = $this->conn->prepare($consulta);
                $sentencia->bindParam(':nombre', $nombre);
                $sentencia->bindParam(':apellidos', $apellidos);
                $sentencia->bindParam(':idUsuario', $idUsuario);
                if ($user->getPasswordSecure()) $sentencia->bindParam(':password', $passwordSecure);
                

                return $sentencia->execute();                
            }catch(\PDOException $e){
                $this->log->error("UsuarioModel. Método update: " . $e->getMessage(), ["UserEntity" => $user]);
                return NULL;
            }

    }

    public function delete($idUsuario){
        try {
            $consulta = "delete from usuarios where id = :idUsuario";
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':idUsuario', $idUsuario);
            return $sentencia->execute();
        } catch (\PDOException $e) {
            $this->log->error("UsuarioModel. Método delete: " . $e->getMessage(), ["idUsuario" => $idUsuario]);
            return false;
        }
    }

    public function cambiarRol($idUsuario, $rol){
        try {
            $consulta = "update usuarios set rol = :rol where id = :idUsuario";
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':rol', $rol);
            $sentencia->bindParam(':idUsuario', $idUsuario);
            return $sentencia->execute();
        } catch (\PDOException $e) {
            $this->log->error("UsuarioModel. Método cambiarRol: " . $e->getMessage(), ["idUsuario" => $idUsuario, "rol" => $rol]);
            return false;
        }
    }

    public function getPerfilPublico($idUsuario){
        try {
            $consulta = "select u.id, u.nombre, u.apellidos, u.email, u.fecha, u.rol,
                                count(distinct e.id) as totalEntradas,
                                coalesce(sum(e.visitas), 0) as totalVisitas,
                                count(distinct co.id) as totalComentarios
                         from usuarios u
                         left join entradas e on e.usuario_id = u.id
                         left join comentarios co on co.usuario_id = u.id
                         where u.id = :idUsuario
                         group by u.id, u.nombre, u.apellidos, u.email, u.fecha, u.rol";

            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':idUsuario', $idUsuario);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();
            return $sentencia->fetch();
        } catch (\PDOException $e) {
            $this->log->error("UsuarioModel. Método getPerfilPublico: " . $e->getMessage(), ["idUsuario" => $idUsuario]);
            return NULL;
        }
    }
}
