<?php
    namespace Daniel\Alcafe\Helpers;

	class Authentication{

        //Comprueba que el usuario esta logueado y si no está redirige a la pagina de login
        public static function isTecnicoLogged(): bool{
            return isset($_SESSION["tecnico"]);
        }

        //redirige al login si no hay sesion iniciada
        public static function checkSession(): void {
            if(!self::isTecnicoLogged()) {
                GoRoute::go("Tecnico", "showLogin");
            }
        }
    }