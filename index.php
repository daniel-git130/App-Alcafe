<?php
ob_start();
session_name("AlcafeApp");
session_start();
//header_remove();

require_once 'vendor/autoload.php';

use Daniel\Alcafe\Config\Parameters;
use Daniel\Alcafe\Controllers\ErrorController;

// CONTROLADOR FRONTAL:
    $nameController = "Daniel\Alcafe\Controllers\\";
    $nameController = $nameController . (($_GET['controller'])??Parameters::$CONTROLLER_DEFAULT) . "Controller";
    $action = $_GET['action']??Parameters::$ACTION_DEFAULT;
    
    // Método class_exists
    if (class_exists($nameController)){
        $controller = new $nameController();
        if (method_exists($controller, $action)){
            $controller->$action();            
        }else (new ErrorController())->mostrar404();   
    }else (new ErrorController())->mostrar404();
    
ob_end_flush();
    