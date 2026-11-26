<?php
namespace Mgj\ProyectoBlog2025\Config;

class Parameters{
    public static $CONTROLLER_DEFAULT = "Entrada";
    public static $ACTION_DEFAULT = "getLast";
    public static $LAST_ENTRADAS = 2;

    public static $PAGINATION_NUM_RECORDS = 4;

    public static $BASE_URL = "http://localhost/TFG/Proyecto-DanielNietoBouza/ProyectoBlog2025MVC_Version_8_Ejercicios/";

    /**
     * Summary of getBasePath
     * @return string       Retorna la dirección física del proyecto. La generación del PDF lo exige. 
     */
    public static function getBasePath() {
        return $_SERVER['DOCUMENT_ROOT'] . "/TFG/Proyecto-DanielNietoBouza/ProyectoBlog2025MVC_Version_8_Ejercicios/";
    }

}
