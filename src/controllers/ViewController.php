<?php
namespace Daniel\Alcafe\Controllers;

use Daniel\Alcafe\Config\Parameters;
use daniel\Alcafe\Helpers\GoRoute;

class ViewController{

    public static function show($viewName = null, $data = null){
        if ($data) {
            extract($data); 
        }
        self::showHeader();
        self::showStatusLastAction();
        require_once $viewName;
        //self::showFooter();
    }

    private static function showHeader(){
        
        include __DIR__ . '/../../views/layout/header.php';
    }
   /* private static function showFooter(){

        include __DIR__ . '/../../views/layout/footer.php';            
    }*/

    private static function showStatusLastAction(){
        if (isset($_SESSION["statusLastAction"])){
            
            $tipo = $_SESSION['statusLastAction']['tipo']; // 'exito' o 'error'
            $mensaje = $_SESSION['statusLastAction']['mensaje'];
            $icono = $tipo == 'exito' ? '✅' : '❌';
            $titulo = $tipo == 'exito' ? 'Completado' : 'Atención';
            
            include __DIR__ . '/../../views/layout/showToastStatus.php';

            unset($_SESSION["statusLastAction"]);
        }
    }


    public static function showError($error){
        self::showHeader();
        $metodoError = "mostrar".$error;
        (new ErrorController())->$metodoError();
        //self::showFooter();
    }

    public function goBack(){
        GoRoute::go('Location', Parameters::$BASE_URL);                 
    }
}
