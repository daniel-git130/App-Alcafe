<?php
namespace Daniel\Alcafe\Config;

class Parameters{
    public static $CONTROLLER_DEFAULT = "Tecnico";
    public static $ACTION_DEFAULT = "showLogin";


    public static $BASE_URL = "http://localhost/TFG/Proyecto-DanielNietoBouza/";
    

    /**
     * Summary of getBasePath
     * @return string       Retorna la dirección física del proyecto. La generación del PDF lo exige. 
     */
    public static function getBasePath() {
        return $_SERVER['DOCUMENT_ROOT'] . "              ./TFG/Proyecto-DanielNietoBouza/";
    }

}