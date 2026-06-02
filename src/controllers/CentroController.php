<?php
namespace Daniel\Alcafe\Controllers;

use Daniel\Alcafe\Config\Parameters;
use Daniel\Alcafe\Models\CentroModel;
use Daniel\Alcafe\Models\MaquinaModel;
use Daniel\Alcafe\Models\ClienteModel;
use Daniel\Alcafe\Entities\CentroEntity;
use Daniel\Alcafe\Helpers\Authentication;
use Daniel\Alcafe\Helpers\GoRoute;
use Daniel\Alcafe\Helpers\LogFactory;
use Psr\Log\LoggerInterface;

class CentroController {

    private LoggerInterface $log;

    public function __construct() {
        Authentication::checkSession();
        $this->log = LogFactory::getLogger("CentroController");
    }

    // Formulario para cerar un nueco centro
    public function showCrear() {
        //Authentication::checkSession();

        $idCliente = $_GET['idCliente'] ?? null;

        if ($idCliente) {
            $clienteModel = new ClienteModel();
            $cliente      = $clienteModel->getOne($idCliente);

            $maquinaModel = new MaquinaModel();
            $maquinas     = $maquinaModel->getAll();

            ViewController::show(__DIR__ . '/../../views/centros/showCrear.php', [
                'cliente'  => $cliente,
                'maquinas' => $maquinas
            ]);
        } else {
            ViewController::showError(404);
        }
    }

    // Procesa formulario
    public function crear() {
        // Authentication::checkSession();

        if (isset($_POST['ciudad'])) {
            $centro = new CentroEntity();
            $centro->setNombre($_POST['nombre']        ?? null)
                   ->setDireccion($_POST['direccion']  ?? null)
                   ->setCalle($_POST['calle']          ?? null)
                   ->setCodigoPostal($_POST['codigo_postal'] ?? null)
                   ->setNumero($_POST['numero']        ?? null)
                   ->setCiudad($_POST['ciudad'])
                   ->setIdCliente($_POST['idCliente']);

            $centroModel = new CentroModel();
            $resultado   = $centroModel->create($centro);

            if ($resultado) {
                $idCentro = $centroModel->getLastInsertId();

                // Si se seleccionó una máquina asignarla al centro
                if (!empty($_POST['idMaquina'])) {
                    $centroModel->asignarMaquina($idCentro, $_POST['idMaquina']);
                }

                $_SESSION['statusLastAction'] = [
                    'tipo' => 'exito',
                    'mensaje' => 'Centro creado y máquina asignada correctamente.'
                ];
            } else {
                $_SESSION['statusLastAction'] = [
                    'tipo' => 'error',
                    'mensaje' => 'No se ha podido crear el centro.'
                ];
            }

            GoRoute::go('Cliente', 'getAll');

        } else {
            ViewController::showError(404);
        }
    }

}