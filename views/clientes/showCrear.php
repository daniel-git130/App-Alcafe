<?php
use Daniel\Alcafe\Config\Parameters;
$modo = "crear";
$formAction = Parameters::$BASE_URL . "Cliente/crear";
$tituloPagina = "Añadir Cliente";
?>

<div class="header">
    <h2><?= $tituloPagina ?></h2>
    <p>Completa la información del nuevo cliente.</p>
</div>

<div class="form-container-wide">
    <form action="<?= $formAction ?>" method="POST" class="entry-form">

        <div class="form-row">
            <div class="form-group">
                <label for="nombre">Nombre / Empresa</label>
                <input type="text" id="nombre" name="nombre" 
                       placeholder="Nombre de la empresa" required>
            </div>
            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono" 
                       placeholder="983 000 000">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="CIF">CIF</label>
                <input type="text" id="CIF" name="CIF" 
                       placeholder="B12345678">
            </div>
            <div class="form-group">
                <label for="persona_contacto">Persona de contacto</label>
                <input type="text" id="persona_contacto" name="persona_contacto" 
                       placeholder="Nombre del contacto">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="sector">Sector</label>
                <input type="text" id="sector" name="sector" 
                       placeholder="Educación, Sanidad, Empresa..." required>
            </div>
            <div class="form-group">
                <label for="direccion">Dirección</label>
                <input type="text" id="direccion" name="direccion" 
                       placeholder="Calle Mayor">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="calle">Número / Piso</label>
                <input type="text" id="calle" name="calle" 
                       placeholder="Nº 10, 2ºA">
            </div>
        </div>

        <div class="form-actions-row">
            <button type="submit" class="btn-form btn-guardar">
                <i class="bi bi-check-lg"></i> Guardar Cliente
            </button>
            <a href="<?= Parameters::$BASE_URL ?>Cliente/getAll" class="btn-form btn-volver">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

    </form>
</div>