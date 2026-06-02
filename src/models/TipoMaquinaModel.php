<?php
namespace Daniel\Alcafe\Models;

class TipoMaquinaModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->tabla = "tipo_maquina";
    }
}