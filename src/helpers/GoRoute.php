<?php
    namespace Daniel\Alcafe\Helpers;
    use Daniel\Alcafe\Config\Parameters;

	class GoRoute{

        // Redirigimos a una ruta concreta
        public static function go(string $controller, string $action): void {
            $ruta = Parameters::$BASE_URL . $controller . "/" . $action;
            header("location: $ruta");
            exit();
        }

        //redirigimos al inicio del proyecto
        public static function goHome(): void {
            header("location: " . Parameters::$BASE_URL);
            exit();
        }
    }