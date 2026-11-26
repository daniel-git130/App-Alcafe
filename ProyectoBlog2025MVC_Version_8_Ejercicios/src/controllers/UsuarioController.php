<?php
namespace Mgj\ProyectoBlog2025\Controllers;
use Mgj\ProyectoBlog2025\Models\UsuarioModel;
use Mgj\ProyectoBlog2025\Entities\UserEntity;
use Mgj\ProyectoBlog2025\Helpers\Authentication;
use Mgj\ProyectoBlog2025\Config\Parameters;
//use PhpOffice\PhpSpreadsheet\Worksheet\Validations;
use Mgj\ProyectoBlog2025\Helpers\Validations;

class UsuarioController{
    public function index(){
    }

    public function showRegister(){
        ViewController::show('views/usuarios/showRegister.php');
    }

    public function register(){
        if (isset($_POST['btnRegister'])){
            
            $errores = array();
            $nombre = trim($_POST['nombre'] ?? NULL);
            $apellidos = trim($_POST['apellidos'] ?? NULL);
            $email = trim($_POST['email'] ?? NULL);
            $pass = trim($_POST['password'] ?? NULL);
            $pass2 = trim($_POST['password2'] ?? NULL);
            
            if(!Validations::validarName($nombre)){
                $errores[] = "El nombre no es valido";
            }
            if(!Validations::validarName($apellidos)){
                $errores[] = "Los apellidos no son validos";
            }
            $usuarioModel = new UsuarioModel();
            $usuarios = $usuarioModel->getAll();
            if(!Validations::validarEmail($email)) {
                $errores[] = "El email no es valido";
            } else {
                for($i = 0; $i<count($usuarios); $i++){
                    if($usuarios[$i]->email == $email){
                        $errores[] = "El correo ya esta en uso";
                    }
                }
            }
            if(!Validations::validarFormatPassword($pass)){
                $errores[] = "La contraseña no es valida";
            }
            if ($pass !== $pass2) {
            $errores[] = "Las contraseñas no coinciden";
            }

            /*OTRA FORMA SERIA EN VEZ DEL ELSE PONER ESTO:
            if ($pass !== $pass2) {
            $errores[] = "Las contraseñas no coinciden";
            }*/
            
            if (empty($errores)){
    
                $user = new UserEntity();
                $user->setNombre($nombre)
                        ->setApellidos($apellidos)
                        ->setEmail($email)
                        ->setPasswordSecure(password_hash($pass, PASSWORD_DEFAULT));


                $resultado = $usuarioModel->register($user);

                if ($resultado){
                            $_SESSION["statusLastAction"] = [
                                "tipo" => "exito",
                                "mensaje" => "El usuario se ha registrado correctamente. Ya puedes iniciar sesión."
                            ];                
                }else{
                            $_SESSION["statusLastAction"] = [
                                "tipo" => "error",
                                "mensaje" => "Error al registrar al usuario."
                            ];                
                }   


                // ViewController::show('views/usuarios/showRegister.php', ["estadoRegistro" => $resultado]);
                ViewController::show('views/usuarios/showLogin.php');

            }else{
                ViewController::show('views/usuarios/showRegister.php', ['errores' => $errores,
                                                                            'dataPOST' => $_POST
                                                                                            ]);
            }
        }else{
            ViewController::showError(404);
        }

    }

    public function showLogin(){
        ViewController::show('views/usuarios/showLogin.php');
    }

    public function login(){

        $estadoLogin = false;
        if (isset($_POST["btnLogin"])) {
            // Recoger datos del formulario
            $email = trim($_POST["email"])??"";
            $password = $_POST["password"]??"";
            
            $usuarioModel = new UsuarioModel();
            $usuario = $usuarioModel->login($email);
            

            if ($usuario) {
                // Comprobar la contraseña
                $verify = password_verify($password, $usuario->password);

                if ($verify){
                    $usuario->rolCompleto = ($usuario->rol == "ADMIN"?"ADMINISTRADOR":"USUARIO");
                    $_SESSION['user'] = $usuario;
                    $estadoLogin = true;
                    if(Authentication::isUserLogged() && !Authentication::isUserAdminLogged()){
                        if(!Validations::validarFormatPassword($password)){
                            ViewController::show('views/usuarios/showEditar.php', ['info' => "Debe cambiar la contraseña",
                                                                                    'usuario' => $usuario]);
                        }
                    }
                }
                
            }
        }
        if ($estadoLogin) header("Location: " . PARAMETERS::$BASE_URL);
        else{
                $_SESSION["statusLastAction"] = [
                                "tipo" => "error",
                                "mensaje" => "Credenciales incorrectas"
                            ];                

            ViewController::show('views/usuarios/showLogin.php', ["estadoLogin" => $estadoLogin]);
        }
    }

    public function closeSession(){
        if (Authentication::isUserLogged()) unset($_SESSION['user']);
        //session_destroy();
        
        header("Location: " . PARAMETERS::$BASE_URL);
        exit();
    }

    public function showEditar(){

        // Si no se recibe el parámetro $_GET["id"], se recoge
        // el identificativo del usuario de la sesión (el que ha realizado login)
        $idUsuario = $_GET["id"]??$_SESSION['user']->id??NULL;

        if ($idUsuario){
            $usuarioModel = new UsuarioModel();
            $usuario = $usuarioModel->getOne($idUsuario);
        
            /*  SOLO PUEDEN EDITAR LOS DATOS DE UN USUARIO:
              -- Los usuarios Administradores
              -- O si el usuario es del mismo usuario que ha iniciado sesión
            */

            if (Authentication::isUserAdminLogged() || 
                    (Authentication::isUserLogged() && $usuario->id == $_SESSION["user"]->id)){
                        
                ViewController::show('views/usuarios/showEditar.php', ["usuario" => $usuario]);

            }else{
                ViewController::showError(403);
            }

        }else{
            ViewController::showError(404);
        }      

        
    }

        public function editar()
    {


        // ¿Quién puede EDITAR los datos de un USUARIO?
        //      -- Un usuario Administrador
        //      -- O el usuario que está en la sesión, sus propios datos.

        if ((Authentication::isUserAdminLogged())
            || (Authentication::isUserLogged() && $_SESSION['user']->id == $_POST['id'])
        ) {

            // Sanitizar y validar los datos del usuario (el email NO se permitirá modificar)
            $errores = array();
            
            $nombre = $_POST['nombre'];
            $apellidos = $_POST["apellidos"];
            

            if(!Validations::validarName($nombre)) $errores[] = "El nombre no es valido";
            if(!Validations::validarName($apellidos)) $errores[] = "Apellidos validos";

            // Si no hay errores de validación:
            if (empty($errores)) {

                $usuarioModel = new UsuarioModel();

                $user = new UserEntity();

                $user->setId($_POST['id'])
                    ->setNombre($nombre)
                    ->setApellidos($apellidos);

                if (isset($_POST["password"]) && trim($_POST["password"]) != "") {
                    $user->setPasswordSecure(password_hash($_POST["password"], PASSWORD_DEFAULT));
                }

                $resultado = $usuarioModel->update($user);

                if ($resultado) {
                    $_SESSION["statusLastAction"] = [
                        "tipo" => "exito",
                        "mensaje" => "El perfil del usuario se modificó correctamente."
                    ];

                    // Actualizar la información del user de la propia sesión:
                    $_SESSION['user']->nombre = $user->getNombre();
                    $_SESSION['user']->apellidos = $user->getApellidos();
                } else {
                    $_SESSION["statusLastAction"] = [
                        "tipo" => "error",
                        "mensaje" => "No se ha podido modificar el perfil del usuario"
                    ];
                }

                // Mostrar la vista del perfil/modificar usuario:
                $usuario = $usuarioModel->getOne($_POST['id']);
                ViewController::show('views/usuarios/showEditar.php', ['usuario' => $usuario]);
            } else {
                ViewController::show('views/usuarios/showEditar.php', ['dataPOST' => $_POST, 'validationsError' => $errores]);
            }
        } else {
            ViewController::showError(403);
        }
    }

}