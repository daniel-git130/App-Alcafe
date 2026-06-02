<?php
namespace Daniel\Alcafe\Models;

class ProveedorModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->tabla = "proveedor";
    }
}