<?php
namespace Mgj\ProyectoBlog2025\Models;

class ComentarioModel extends Model{

    public function __construct(){
        parent::__construct();
        $this->tabla = "comentarios";
    }

    public function getByEntrada($idEntrada, $soloAprobados = true){
        try {
            $consulta = "select co.id, co.entrada_id, co.usuario_id, co.texto, co.fecha, co.aprobado,
                                u.nombre, u.apellidos
                         from comentarios co
                         join usuarios u on co.usuario_id = u.id
                         where co.entrada_id = :idEntrada";
            if ($soloAprobados) $consulta .= " and co.aprobado = 1";
            $consulta .= " order by co.fecha desc, co.id desc";

            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':idEntrada', $idEntrada);
            $sentencia->setFetchMode(\PDO::FETCH_OBJ);
            $sentencia->execute();
            return $sentencia->fetchAll();
        } catch (\PDOException $e) {
            $this->log->error("ComentarioModel. Método getByEntrada: " . $e->getMessage(), ["idEntrada" => $idEntrada]);
            return [];
        }
    }

    public function create($idEntrada, $idUsuario, $texto){
        try {
            $consulta = "insert into comentarios(entrada_id, usuario_id, texto, fecha, aprobado)
                         values(:idEntrada, :idUsuario, :texto, now(), 1)";
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':idEntrada', $idEntrada);
            $sentencia->bindParam(':idUsuario', $idUsuario);
            $sentencia->bindParam(':texto', $texto);
            return $sentencia->execute();
        } catch (\PDOException $e) {
            $this->log->error("ComentarioModel. Método create: " . $e->getMessage());
            return false;
        }
    }

    public function cambiarEstado($idComentario, $aprobado){
        try {
            $consulta = "update comentarios set aprobado = :aprobado where id = :idComentario";
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':aprobado', $aprobado);
            $sentencia->bindParam(':idComentario', $idComentario);
            return $sentencia->execute();
        } catch (\PDOException $e) {
            $this->log->error("ComentarioModel. Método cambiarEstado: " . $e->getMessage(), ["idComentario" => $idComentario]);
            return false;
        }
    }

    public function delete($idComentario){
        try {
            $consulta = "delete from comentarios where id = :idComentario";
            $sentencia = $this->conn->prepare($consulta);
            $sentencia->bindParam(':idComentario', $idComentario);
            return $sentencia->execute();
        } catch (\PDOException $e) {
            $this->log->error("ComentarioModel. Método delete: " . $e->getMessage(), ["idComentario" => $idComentario]);
            return false;
        }
    }
}
