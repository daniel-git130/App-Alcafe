<?php
namespace Daniel\Alcafe\Controllers;

use Daniel\Alcafe\Models\RecaudacionModel;
use Daniel\Alcafe\Helpers\LogFactory;
use Psr\Log\LoggerInterface;
use Daniel\Alcafe\Helpers\Authentication;

class RecaudacionController {

    private LoggerInterface $log;

    public function __construct() {
        Authentication::checkSession();
        $this->log = LogFactory::getLogger("RecaudacionController");
    }

    public function getAll() {
        //Authentication::checkSession();

        $recaudacionModel = new RecaudacionModel();
        $recaudaciones    = $recaudacionModel->getRecaudacionMes();
        $totalMes         = $recaudacionModel->getTotalMes();

        // Máquina que más y menos han recuadaddo
        $mejorMaquina = !empty($recaudaciones) ? $recaudaciones[0] : null;
        $peorMaquina  = !empty($recaudaciones) ? $recaudaciones[count($recaudaciones) - 1] : null;

        ViewController::show(__DIR__ . '/../../views/recaudacion/showAll.php', [
            'recaudaciones' => $recaudaciones,
            'totalMes'      => $totalMes,
            'mejorMaquina'  => $mejorMaquina,
            'peorMaquina'   => $peorMaquina
        ]);
    }
}