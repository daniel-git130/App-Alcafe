<?php
    use Mgj\ProyectoBlog2025\Config\Parameters;
use Mgj\ProyectoBlog2025\Helpers\Authentication;

?>    


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Alonso de Madrigal</title>
    <link rel="stylesheet" type="text/css" href="<?=Parameters::$BASE_URL?>assets/css/zebra_pagination.css" />
    <link rel="stylesheet" type="text/css" href="<?=Parameters::$BASE_URL?>assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script src="<?=Parameters::$BASE_URL?>assets/js/main.js" defer></script>
</head>
<body>

<header class="main-header">
    <h1>Blog Alonso de Madrigal</h1>
</header>

<nav class="navbar">
    <button class="menu-toggle" aria-label="Abrir menú">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </button>
    
    <ul class="nav-links">
        <div class="group-main">
            <li><a href="<?= Parameters::$BASE_URL ?>Entrada/getLast">Últimas Entradas</a></li>
            <li><a href="<?= Parameters::$BASE_URL ?>Entrada/random">Usuario Recomendado</a></li>
            <li><a href="<?= Parameters::$BASE_URL ?>Categoria/getAll">Categorías</a></li>
            <?php
                if ($categorias != NULL){
                    foreach($categorias as $categoria){
                        echo "<li><a href='".Parameters::$BASE_URL."Entrada/category&id=".$categoria->id."'>".$categoria->nombre."</a></li>";
                    }
                }
            ?>


        </div>

        <hr class="nav-separator">

        <div class="group-auth">
        
            <?php 
                if (!Authentication::isUserLogged()){
            ?>
                    <li><a href='<?= Parameters::$BASE_URL ?>Usuario/showLogin'>Login</a></li>
                    <li><a href='<?= Parameters::$BASE_URL ?>Usuario/showRegister' class='btn-reg'>Registro</a></li>";
            <?php
                }else{
            ?>                                        
                        <li class='dropdown'>
                            <button class='dropdown-trigger' id='userMenuBtn'>
                                <?= $_SESSION["user"]->nombre. " (Rol ". $_SESSION["user"]->rolCompleto .")" ?><span class='arrow'></span>
                            </button>

                            <ul class='dropdown-content' id='userMenu'>
                            <?php
                                if (Authentication::isUserAdminLogged()){
                            ?>
                                <li><a href='<?= Parameters::$BASE_URL ?>Entrada/showAdminGestionar'>Gestionar Entradas</a></li>
                                <li><a href=''>Gestionar Categorías</a></li>
                                <li><a href=''>Gestionar Usuarios</a></li>
                                <hr>
                            <?php
                                }
                            ?>
                                <li><a href='<?= Parameters::$BASE_URL ?>Entrada/showUserGestionar'>Mis Entradas</a></li>
                                <li><a href='<?= Parameters::$BASE_URL?>Usuario/showEditar'>Mi Perfil</a></li>
                                
                                <hr>
                                <li><a href='<?= Parameters::$BASE_URL."Usuario/closeSession" ?>' class='logout-link'>Cerrar Sesión</a></li>

                            </ul>

                        </li>
                <?php
                    }
                ?>
                
            ?>
                
            
        </div>
    </ul>
</nav>


