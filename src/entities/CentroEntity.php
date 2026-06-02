<?php
namespace Daniel\Alcafe\Entities;

class CentroEntity {
    private $id;
    private $nombre;
    private $direccion;
    private $calle;
    private $codigo_postal;
    private $numero;
    private $ciudad;
    private $idCliente;

    public function __construct() {}

    public function setId($id) { $this->id = $id; return $this; }
    public function setNombre($nombre) { $this->nombre = $nombre; return $this; }
    public function setDireccion($direccion) { $this->direccion = $direccion; return $this; }
    public function setCalle($calle) { $this->calle = $calle; return $this; }
    public function setCodigoPostal($cp) { $this->codigo_postal = $cp; return $this; }
    public function setNumero($numero) { $this->numero = $numero; return $this; }
    public function setCiudad($ciudad) { $this->ciudad = $ciudad; return $this; }
    public function setIdCliente($idCliente) { $this->idCliente = $idCliente; return $this; }

    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getDireccion() { return $this->direccion; }
    public function getCalle() { return $this->calle; }
    public function getCodigoPostal() { return $this->codigo_postal; }
    public function getNumero() { return $this->numero; }
    public function getCiudad() { return $this->ciudad; }
    public function getIdCliente() { return $this->idCliente; }
}