<?php
namespace Daniel\Alcafe\Entities;

class ClienteEntity {
    private $id;
    private $nombre;
    private $telefono;
    private $CIF;
    private $persona_contacto;
    private $sector;
    private $direccion;
    private $calle;

    public function __construct() {}

    // ── SETTERS ──
    public function setId($id)                           { $this->id = $id; return $this; }
    public function setNombre($nombre)                   { $this->nombre = $nombre; return $this; }
    public function setTelefono($telefono)               { $this->telefono = $telefono; return $this; }
    public function setCIF($CIF)                         { $this->CIF = $CIF; return $this; }
    public function setPersonaContacto($persona_contacto){ $this->persona_contacto = $persona_contacto; return $this; }
    public function setSector($sector)                   { $this->sector = $sector; return $this; }
    public function setDireccion($direccion)             { $this->direccion = $direccion; return $this; }
    public function setCalle($calle)                     { $this->calle = $calle; return $this; }

    // ── GETTERS ──
    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getTelefono() { return $this->telefono; }
    public function getCIF() { return $this->CIF; }
    public function getPersonaContacto() { return $this->persona_contacto; }
    public function getSector() { return $this->sector; }
    public function getDireccion() { return $this->direccion; }
    public function getCalle() { return $this->calle; }
}