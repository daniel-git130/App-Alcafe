<?php
namespace Daniel\Alcafe\Controllers;

use Daniel\Alcafe\Config\Parameters;
use Daniel\Alcafe\Models\MaquinaModel;
use Daniel\Alcafe\Models\ModeloModel;
use Daniel\Alcafe\Models\ProveedorModel;
use Daniel\Alcafe\Models\TipoMaquinaModel;
use Daniel\Alcafe\Entities\MaquinaEntity;
use Daniel\Alcafe\Helpers\Authentication;
use Daniel\Alcafe\Helpers\GoRoute;
use Daniel\Alcafe\Helpers\LogFactory;
use Psr\Log\LoggerInterface;

class MaquinaController {

    private LoggerInterface $log;

    public function __construct() {
        Authentication::checkSession();
        $this->log = LogFactory::getLogger("MaquinaController");
    }

    // Lista de todas las maquinas
    public function getAll() {
        //Authentication::checkSession();

        $maquinaModel = new MaquinaModel();
        $maquinas = $maquinaModel->getAllMaquinas();

        ViewController::show(__DIR__ . '/../../views/maquinas/showAll.php', [
            'maquinas' => $maquinas
        ]);
    }

    // Ver detalle de una maquina
    public function getOne() {
        //Authentication::checkSession();

        $idMaquina = $_GET['id'] ?? null;

        if ($idMaquina) {
            $maquinaModel = new MaquinaModel();
            $maquina = $maquinaModel->getOne($idMaquina);

            if ($maquina) {
                ViewController::show(__DIR__ . '/../../views/maquinas/showOne.php', [
                    'maquina' => $maquina
                ]);
            } else {
                ViewController::showError(404);
            }
        } else {
            ViewController::showError(404);
        }
    }

    // Crear una maquina
    public function showCrear() {
        //Authentication::checkSession();

        $modeloModel = new ModeloModel();
        $proveedorModel = new ProveedorModel();
        $tipoMaquinaModel = new TipoMaquinaModel();

        ViewController::show(__DIR__ . '/../../views/maquinas/showCrear.php', [
            'modelos' => $modeloModel->getAll(),
            'proveedores' => $proveedorModel->getAll(),
            'tiposMaquina' => $tipoMaquinaModel->getAll()
        ]);
    }

    // Procesar fromulario para crear una maquina
    public function crear() {
        //Authentication::checkSession();

        if (isset($_POST['nombre'])) {
            $maquina = new MaquinaEntity();
            $maquina->setNombre($_POST['nombre'])
                    ->setFechaCompra($_POST['fecha_compra'])
                    ->setCadaXsemanas($_POST['cadaXsemanas'])
                    ->setIdModelo($_POST['idModelo'])
                    ->setIdProveedor($_POST['idProveedor'])
                    ->setIdTipoMaquina($_POST['idTipoMaquina'] ?? null);

            $maquinaModel = new MaquinaModel();
            /*$modeloModel = new ModeloModel();
            $proveedorModel = new ProveedorModel();
            $tipoMaquinaModel = new TipoMaquinaModel(); */
            $resultado = $maquinaModel->create($maquina);

            if ($resultado) {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'exito',
                    'mensaje' => 'Máquina creada correctamente.'
                ];
            } else {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'error',
                    'mensaje' => 'No se ha podido crear la máquina.'
                ];
            }

            GoRoute::go('Maquina', 'getAll');

        } else {
            ViewController::showError(404);
        }
    }

    // Editar una maquina
    public function showEditar() {
        //Authentication::checkSession();

        $idMaquina = $_GET['id'] ?? null;

        if ($idMaquina) {
            $maquinaModel = new MaquinaModel();
            $maquina = $maquinaModel->getOne($idMaquina);

            if ($maquina) {
                ViewController::show(__DIR__ . '/../../views/maquinas/showEditar.php', [
                    'maquina' => $maquina
                ]);
            } else {
                ViewController::showError(404);
            }
        } else {
            ViewController::showError(404);
        }
    }

    // procesar formulario para editar un maquina
    public function editar() {
        //Authentication::checkSession();

        if (isset($_POST['id'])) {
            $maquina = new MaquinaEntity();
            $maquina->setId($_POST['id'])
                    ->setNombre($_POST['nombre'])
                    ->setFechaCompra($_POST['fecha_compra'])
                    ->setCadaXsemanas($_POST['cadaXsemanas'])
                    ->setIdModelo($_POST['idModelo'])
                    ->setIdProveedor($_POST['idProveedor'])
                    ->setIdTipoMaquina($_POST['idTipoMaquina'] ?? null);

            $maquinaModel = new MaquinaModel();
            $resultado = $maquinaModel->update($maquina);

            if ($resultado) {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'exito',
                    'mensaje' => 'Máquina actualizada correctamente.'
                ];
            } else {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'error',
                    'mensaje' => 'No se ha podido actualizar la máquina.'
                ];
            }

            GoRoute::go('Maquina', 'getAll');

        } else {
            ViewController::showError(404);
        }
    }

    // Eliminar una maquina
    public function eliminar() {
        //Authentication::checkSession();

        if (isset($_POST['id'])) {
            $maquinaModel = new MaquinaModel();
            $resultado = $maquinaModel->delete($_POST['id']);

            if ($resultado) {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'exito',
                    'mensaje' => 'Máquina eliminada correctamente.'
                ];
            } else {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'error',
                    'mensaje' => 'No se ha podido eliminar la máquina.'
                ];
            }

            GoRoute::go('Maquina', 'getAll');

        } else {
            ViewController::showError(404);
        }
    }
}