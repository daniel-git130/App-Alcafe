<?php

namespace Daniel\Alcafe\Controllers;

use Daniel\Alcafe\Config\Parameters;
use Daniel\Alcafe\Helpers\Authentication;
use Daniel\Alcafe\Helpers\GoRoute;
use Daniel\Alcafe\Models\RecaudacionModel;
use Daniel\Alcafe\Models\MaquinaModel;

class HomeController {
    public function index() {
        
        Authentication::checkSession();

        $recaudacionModel = new RecaudacionModel();
        $maquinaModel = new MaquinaModel();
    
        $recaudaciones = $recaudacionModel->getRecaudacionMes();
        $totalMes = $recaudacionModel->getTotalMes();
        $mejorMaquina = !empty($recaudaciones) ? $recaudaciones[0] : null;
        $peorMaquina  = !empty($recaudaciones) ? $recaudaciones[count($recaudaciones) - 1] : null;
        $proximasVisitas = $maquinaModel->getProximasVisitas();
    
        ViewController::show(__DIR__ . '/../../views/home/index.php', [
            'recaudaciones' => $recaudaciones,
            'totalMes' => $totalMes,
            'mejorMaquina' => $mejorMaquina,
            'peorMaquina' => $peorMaquina,
            'proximasVisitas' => $proximasVisitas
        ]);
        
    }
}
?>