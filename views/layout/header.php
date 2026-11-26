<?php
use Daniel\Alcafe\Config\Parameters;
use Daniel\Alcafe\Helpers\Authentication;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALCAFÉ - Gestión de Máquinas</title>
    <link rel="stylesheet" href="<?= Parameters::$BASE_URL ?>assets/css/styles.css">
    <link rel="stylesheet" href="<?= Parameters::$BASE_URL ?>assets/css/programadas.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="<?= \Daniel\Alcafe\config\Parameters::$BASE_URL ?>assets/js/main.js"></script>
</head>
<body>
<div class="container">
    <div class="overlay" id="overlay"></div>

    <!--  SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="logo">
            <a href="<?= Parameters::$BASE_URL ?>?controller=Home&action=index">
                <img src="<?= Parameters::$BASE_URL ?>assets/img/logoAlcafe.jpg" alt="ALCAFÉ Logo" class="logo-img">
            </a>
            <p>Servicio de café para empresas</p>
        </div>
        <nav class="menu">
           
                <a href="<?= Parameters::$BASE_URL ?>Cliente/getAll" class="menu-item">
                    <i class="bi bi-people-fill"></i>
                    Clientes
                </a>
                <a href="<?= Parameters::$BASE_URL ?>Maquina/getAll" class="menu-item">
                    <i class="bi bi-cpu-fill"></i>
                    Máquinas
                </a>
                <a href="<?= Parameters::$BASE_URL ?>Visita/getAll" class="menu-item">
                    <i class="bi bi-calendar-check-fill"></i>
                    Visitas
                </a>
                <a href="<?= Parameters::$BASE_URL ?>Recaudacion/getAll" class="menu-item">
                    <i class="bi bi-cash-coin"></i>
                    Recaudación
                </a>
                <a href="<?= Parameters::$BASE_URL ?>Tecnico/closeSession" class="menu-item">
                    <i class="bi bi-box-arrow-right"></i>
                    Cerrar sesión
                </a>
          
        </nav>
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-content">

        <!-- Cabecera móvil -->
        <div class="mobile-header">
            <button class="hamburger" id="hamburger" aria-label="Menú">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <img src="<?= Parameters::$BASE_URL ?>assets/img/logoAlcafe.jpg" alt="ALCAFÉ" class="mobile-logo">
        </div>