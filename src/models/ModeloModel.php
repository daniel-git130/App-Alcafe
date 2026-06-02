<?php
namespace Daniel\Alcafe\Models;

class ModeloModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->tabla = "modelo";
    }
}
