<?php
namespace Daniel\Alcafe\Entities;

class MaquinaEntity {
    private $id;
    private $nombre;
    private $fecha_compra;
    private $cadaXsemanas;
    private $idModelo;
    private $idProveedor;
    private $idTipoMaquina;

    public function __construct() {}

    public function setId($id)                       { $this->id            = $id;            return $this; }
    public function setNombre($nombre)               { $this->nombre        = $nombre;        return $this; }
    public function setFechaCompra($fecha_compra)    { $this->fecha_compra  = $fecha_compra;  return $this; }
    public function setCadaXsemanas($cadaXsemanas)   { $this->cadaXsemanas  = $cadaXsemanas;  return $this; }
    public function setIdModelo($idModelo)            { $this->idModelo      = $idModelo;      return $this; }
    public function setIdProveedor($idProveedor)      { $this->idProveedor   = $idProveedor;   return $this; }
    public function setIdTipoMaquina($idTipoMaquina)  { $this->idTipoMaquina = $idTipoMaquina; return $this; }

    public function getId()            { return $this->id; }
    public function getNombre()        { return $this->nombre; }
    public function getFechaCompra()   { return $this->fecha_compra; }
    public function getCadaXsemanas()  { return $this->cadaXsemanas; }
    public function getIdModelo()      { return $this->idModelo; }
    public function getIdProveedor()   { return $this->idProveedor; }
    public function getIdTipoMaquina() { return $this->idTipoMaquina; }

    // ── Metodo para calcular la proxima visita a una maquina ──
    public function calcularProximaVisita($fechaUltimaVisita): string {
        if (!$fechaUltimaVisita) return "Sin visitas registradas";
        $fecha = new \DateTime($fechaUltimaVisita);
        $fecha->modify('+' . $this->cadaXsemanas . ' weeks');
        return $fecha->format('d/m/Y');
    }
}