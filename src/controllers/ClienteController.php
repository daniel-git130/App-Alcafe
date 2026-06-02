<?php
namespace Daniel\Alcafe\Controllers;

use Daniel\Alcafe\Config\Parameters;
use Daniel\Alcafe\Models\ClienteModel;
use Daniel\Alcafe\Entities\ClienteEntity;
use Daniel\Alcafe\Helpers\Authentication;
use Daniel\Alcafe\Helpers\GoRoute;
use Daniel\Alcafe\Helpers\LogFactory;
use Psr\Log\LoggerInterface;

class ClienteController {

    private LoggerInterface $log;

    public function __construct() {
        Authentication::checkSession();
        $this->log = LogFactory::getLogger("ClienteController");
    }

    // ── LISTAR TODOS LOS CLIENTES ──────────────────────────
    public function getAll() {
        //Authentication::checkSession();

        $clienteModel = new ClienteModel();
        $clientes = $clienteModel->getAllClientes();

        //Vista
        ViewController::show(__DIR__ . '/../../views/clientes/showAll.php', ['clientes' => $clientes]);
    }

    // ── VER DETALLE DE UN CLIENTE ──────────────────────────
    public function getOne() {
        //Authentication::checkSession();

        $idCliente = $_GET['id'] ?? null;

        if ($idCliente) {
            $clienteModel = new ClienteModel();
            $cliente = $clienteModel->getOne($idCliente);

            if ($cliente) {
                ViewController::show(__DIR__ . '/../../views/clientes/getOne.php', ['cliente' => $cliente]);
            } else {
                (new ErrorController())->mostrar404();
            }
        } else {
            (new ErrorController())->mostrar404();
        }
    }

    // ── MOSTRAR FORMULARIO DE CREAR ────────────────────────
    public function showCrear() {
        //Authentication::checkSession();

        //Vista
        ViewController::show(__DIR__ . '/../../views/clientes/showCrear.php');
    }

    // ── PROCESAR FORMULARIO DE CREAR ──────────────────────
    public function crear() {
        //Authentication::checkSession();

        if (isset($_POST['nombre'])) {
            $cliente = new ClienteEntity();
            $cliente->setNombre($_POST['nombre'])
                    ->setTelefono($_POST['telefono'])
                    ->setCIF($_POST['CIF'] ?? null)
                    ->setPersonaContacto($_POST['persona_contacto'] ?? null)
                    ->setSector($_POST['sector'])
                    ->setDireccion($_POST['direccion'] ?? null)
                    ->setCalle($_POST['calle'] ?? null);

            $clienteModel = new ClienteModel();
            $resultado = $clienteModel->create($cliente);

            if ($resultado) {
                $idNuevocliente = $clienteModel->getLastInsertId();
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'exito',
                    'mensaje' => 'Cliente creado correctamente.'
                ];
                //Nos lleva a la vista para crear un cnetro
                GoRoute::go('Centro', 'showCrear?idCliente=' . $idNuevocliente);
            } else {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'error',
                    'mensaje' => 'No se ha podido crear el cliente.'
                ];
                GoRoute::go('Cliente', 'getAll');
            }
        } else {
            (new ErrorController())->mostrar404();
        }
    }

    // ── MOSTRAR FORMULARIO DE EDITAR ───────────────────────
    public function showEditar() {
        //Authentication::checkSession();

        $idCliente = $_GET['id'] ?? null;

        if ($idCliente) {
            $clienteModel = new ClienteModel();
            $cliente = $clienteModel->getOne($idCliente);

            if ($cliente) {
                ViewController::show(__DIR__ . '/../../views/clientes/showEditar.php', ['cliente' => $cliente]) ;
            } else {
                (new ErrorController())->mostrar404();
            }
        } else {
            (new ErrorController())->mostrar404();
        }
    }

    // ── PROCESAR FORMULARIO DE EDITAR ─────────────────────
    public function editar() {
        //Authentication::checkSession();

        if (isset($_POST['id'])) {
            $cliente = new ClienteEntity();
            $cliente->setId($_POST['id'])
                    ->setNombre($_POST['nombre'])
                    ->setTelefono($_POST['telefono'])
                    ->setCIF($_POST['CIF'] ?? null)
                    ->setPersonaContacto($_POST['persona_contacto'] ?? null)
                    ->setSector($_POST['sector'])
                    ->setDireccion($_POST['direccion'] ?? null)
                    ->setCalle($_POST['calle'] ?? null);

            $clienteModel = new ClienteModel();
            $resultado = $clienteModel->update($cliente);

            if ($resultado) {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'exito',
                    'mensaje' => 'Cliente actualizado correctamente.'
                ];
            } else {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'error',
                    'mensaje' => 'No se ha podido actualizar el cliente.'
                ];
            }

            GoRoute::go('Cliente', 'getAll');

        } else {
            ViewController::showError(404);
        }
    }

    // ── ELIMINAR CLIENTE ───────────────────────────────────
    /*public function eliminar() {
        Authentication::checkSession();

        if (isset($_POST['id'])) {
            $clienteModel = new ClienteModel();
            $resultado = $clienteModel->delete($_POST['id']);

            if ($resultado) {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'exito',
                    'mensaje' => 'Cliente eliminado correctamente.'
                ];
            } else {
                $_SESSION['statusLastAction'] = [
                    'tipo'    => 'error',
                    'mensaje' => 'No se ha podido eliminar el cliente.'
                ];
            }

            GoRoute::go('Cliente', 'getAll');

        } else {
            ViewController::showError(404);
        }
    }*/
}