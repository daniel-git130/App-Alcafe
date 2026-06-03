<?php
namespace Daniel\Alcafe\Config;

class ConfigBD{
    public static $SERVER_NAME_BD ;
    public static $SERVER_PORT_BD ;
    public static $CHARSET = "UTF8";
    public static $DB_NAME;
    public static $USER_BD ;        
    public static $PASSWORD_BD;  
    
    public static function init() {
        self::$SERVER_NAME_BD = getenv('SERVER_NAME_BD') ?: "localhost";
        self::$SERVER_PORT_BD = getenv('SERVER_PORT_BD') ?: "3306";
        self::$DB_NAME        = getenv('DB_NAME') ?: "alcafe";
        self::$USER_BD        = getenv('USER_BD') ?: "root";
        self::$PASSWORD_BD    = getenv('PASSWORD_BD') ?: "";
    }
}

ConfigBD::init();