<?php
namespace Daniel\Alcafe\Controllers;

use Daniel\Alcafe\Config\Parameters;
use Daniel\Alcafe\Models\VisitaModel;
use Daniel\Alcafe\Models\MaquinaModel;
use Daniel\Alcafe\Entities\VisitaEntity;
use Daniel\Alcafe\Helpers\Authentication;
use Daniel\Alcafe\Helpers\GoRoute;
use Daniel\Alcafe\Helpers\LogFactory;
use Psr\Log\LoggerInterface;

class VisitaController {

    private LoggerInterface $log;

    public function __construct() {
        Authentication::checkSession();
        $this->log = LogFactory::getLogger("VisitaController");
    }

    public function getAll() {
        //Authentication::checkSession();

        $visitaModel  = new VisitaModel();
        $maquinaModel = new MaquinaModel();

        $visitasHoy = $visitaModel->getVisitasHoy();
        $maquinas   = $maquinaModel->getAll();

        ViewController::show(__DIR__ . '/../../views/visitas/showAll.php', [
            'visitasHoy' => $visitasHoy,
            'maquinas'   => $maquinas
        ]);
    }

    public function crear() {

        if (isset($_POST['idMaquina'])) {

            $visita = new VisitaEntity();
            $visita->setFecha($_POST['fecha'])
                   ->setRecaudacion($_POST['recaudacion'])
                   ->setIncidencia($_POST['incidencia'] ?? null)
                   ->setIdMaquina($_POST['idMaquina'])
                   ->setIdTecnico($_SESSION['tecnico']->id ?? null);

            // Validar recaudación no negativa
            if (!$visita->validarRecaudacion()) {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'error',
                    'mensaje' => 'La recaudación no puede ser negativa.'
                ];
                GoRoute::go('Visita', 'getAll');
                return;
            }

            $visitaModel = new VisitaModel();
            $resultado   = $visitaModel->create($visita);

            if ($resultado) {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'exito',
                    'mensaje' => 'Visita registrada correctamente.'
                ];
            } else {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'error',
                    'mensaje' => 'No se ha podido registrar la visita.'
                ];
            }

            GoRoute::go('Visita', 'getAll');

        } else {
            ViewController::showError(404);
        }
    }

  //Programar la procima vsita
    public function programar() {

        if (isset($_POST['idMaquinaProgramar'])) {

            $idMaquina    = $_POST['idMaquinaProgramar'];
            $cadaXsemanas = $_POST['cadaXsemanas'];

            // Actualizar el intervalo de semanas en la máquina
            $maquinaModel = new MaquinaModel();
            $maquina      = $maquinaModel->getOne($idMaquina);

            if ($maquina && $cadaXsemanas > 0) {
                $resultado = $maquinaModel->actualizarCadaXsemanas($idMaquina, $cadaXsemanas);

                if ($resultado) {
                    $_SESSION['statusLastAction'] = [
                        'tipo'    => 'exito',
                        'mensaje' => 'Próxima visita programada correctamente.'
                    ];
                } else {
                    $_SESSION['statusLastAction'] = [
                        'tipo'    => 'error',
                        'mensaje' => 'No se ha podido programar la visita.'
                    ];
                }
            }

            GoRoute::go('Visita', 'getAll');

        } else {
            ViewController::showError(404);
        }
    }

    public function eliminar() {
        // Authentication::checkSession();

        if (isset($_POST['id'])) {
            $visitaModel = new VisitaModel();
            $resultado   = $visitaModel->delete($_POST['id']);

            if ($resultado) {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'exito',
                    'mensaje' => 'Visita eliminada correctamente.'
                ];
            } else {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'error',
                    'mensaje' => 'No se ha podido eliminar la visita.'
                ];
            }

            GoRoute::go('Visita', 'getAll');

        } else {
            ViewController::showError(404);
        }
    }
}