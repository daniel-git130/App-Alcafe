<?php
    namespace Mgj\ProyectoBlog2025\Helpers;

	class Validations{

        public static function validarName($nombre):bool{
 
        if (!is_string($nombre)) {
            return false;
        }

        $nombre = trim($nombre);


        if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 50) {
            return false;
        }

        if (!preg_match('/^[\p{L} ]+$/u', $nombre)) {
            return false;
        }
        return true;
            
        }

        public static function validarEmail($email):bool{
            return filter_var($email, FILTER_VALIDATE_EMAIL);
            return true;
        }

        public static function validarFormatPassword($password):bool{
            if (strlen($password) < 8) {
                return false;
            }

            if (!preg_match('/[A-Z]/', $password)) {
                return false;
            }

            if (!preg_match('/[a-z]/', $password)) {
                return false;
            }

            if (!preg_match('/[0-9]/', $password)) {
                return false;
            }

            if (!preg_match('/[\W_]/', $password)) {
                return false;
            }
            return true;
        }

        public static function validarTituloEntrada(string $titulo) {
            $titulo = trim($titulo);
            $tituloLong = strlen($titulo);

            if ($tituloLong < 10) return "El titulo debe tener al menos 10 caracteres";
            if ($tituloLong > 100) return "El titulo no puede tener mas de 100 caracteres";

            return null;
        }

        public static function validarDescripcion(string $descripcion) {
            $descripcion = trim($descripcion);
            $descripcionLong = strlen($descripcion);

            if ($descripcionLong < 10) return "Error en el contenido, tamaño minimo 10 caracteres";
            if ($descripcionLong > 100) return "Error en el contenido, tamaño minimo 10 caracteres";

            return null;
        }

        public static function validarCategoriaEntrada($idCategoria, $categoriaModel) {
            if (!$idCategoria) return "Debes seleccionar una categoria";
        
            $categoria = $categoriaModel->getOne($idCategoria);
            if(!$categoria) return "La categoria no existe";

            return null;
        }
    }