<?php
namespace Daniel\Alcafe\Controllers;

use Daniel\Alcafe\Models\TecnicoModel;
use Daniel\Alcafe\Helpers\Authentication;
use Daniel\Alcafe\Helpers\GoRoute;
use Daniel\Alcafe\Config\Parameters;


class TecnicoController {

    // ── MOSTRAR FORMULARIO DE LOGIN ────────────────────────
    public function showLogin() {
        ViewController::show(__DIR__ . '/../../views/tecnicos/login.php');
    }

    // ── PROCESAR LOGIN ─────────────────────────────────────
    public function login() {
        $estadoLogin = false;

        if (isset($_POST['btnLogin'])) {
            $email    = trim($_POST['email'])    ?? "";
            $password = $_POST['password']       ?? "";
            var_dump($email, $password);

            $tecnicoModel = new TecnicoModel();
            $tecnico = $tecnicoModel->login($email);

            if ($tecnico) {
                $verify = password_verify($password, $tecnico->password_hash);
                var_dump($verify);

                if ($verify) {
                    $_SESSION['tecnico'] = $tecnico;
                    $estadoLogin = true;
                }
            }
        }

        if ($estadoLogin) {
            session_write_close();
            GoRoute::go('Home', 'index');
            exit();
        } else {
            $_SESSION['statusLastAction'] = [
                'tipo'    => 'error',
                'mensaje' => 'Email o contraseña incorrectos.'
            ];
            GoRoute::go('Tecnico', 'showLogin');
        }
    }

    // ── CERRAR SESIÓN ──────────────────────────────────────
    public function closeSession() {
        if (Authentication::isTecnicoLogged()) {
            unset($_SESSION['tecnico']);
        }
        GoRoute::goHome();
        exit();
    }
}