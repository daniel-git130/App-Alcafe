<?php
namespace Mgj\ProyectoBlog2025\Controllers;
use Mgj\ProyectoBlog2025\Models\CategoriaModel;

class CategoriaController{
    public function index(){
        echo "<p> Index de CategoriaController</p>";
    }

    public function getAll(){
        $categoriaModel = new CategoriaModel();
        $categorias = $categoriaModel->getAllConNumEntradas();
        // Vista:    
        ViewController::show('views/categorias/showAll.php', ["categorias" => $categorias]);
    }
}