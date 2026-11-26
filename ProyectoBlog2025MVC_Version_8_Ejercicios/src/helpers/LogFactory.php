<?php
    namespace Mgj\ProyectoBlog2025\Helpers;

    use Monolog\Handler\StreamHandler;
    use Monolog\Logger;
    use Psr\Log\LoggerInterface;
        
    class LogFactory {
    
        public static function getLogger(string $canal = "Blog") : LoggerInterface {
            $log = new Logger($canal);
            $log->pushHandler(new StreamHandler("logs/Debug.log", Logger::DEBUG));
            $log->pushHandler(new StreamHandler("logs/Errores.log", Logger::ERROR, false));
    
            return $log;
        }
    }   