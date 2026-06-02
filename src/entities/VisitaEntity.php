<?php
namespace Daniel\Alcafe\Entities;

class VisitaEntity {
    private $id;
    private $fecha;
    private $recaudacion;
    private $incidencia;
    private $idMaquina;
    private $idTecnico;

    public function __construct() {}

    public function setId($id) { $this->id = $id; return $this; }
    public function setFecha($fecha) { $this->fecha = $fecha; return $this; }
    public function setRecaudacion($recaudacion) { $this->recaudacion = $recaudacion; return $this; }
    public function setIncidencia($incidencia) { $this->incidencia  = $incidencia;  return $this; }
    public function setIdMaquina($idMaquina) { $this->idMaquina = $idMaquina; return $this; }
    public function setIdTecnico($idTecnico) { $this->idTecnico = $idTecnico; return $this; }

    public function getId()          { return $this->id; }
    public function getFecha()       { return $this->fecha; }
    public function getRecaudacion() { return $this->recaudacion; }
    public function getIncidencia()  { return $this->incidencia; }
    public function getIdMaquina()   { return $this->idMaquina; }
    public function getIdTecnico()   { return $this->idTecnico; }

    // validar que la ecuadacion no puede ser negativa
    public function validarRecaudacion(): bool {
        return $this->recaudacion >= 0;
    }
}