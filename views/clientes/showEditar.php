<?php
use Daniel\Alcafe\Config\Parameters;
$modo = "editar";
$formAction = Parameters::$BASE_URL . "Cliente/editar";
$tituloPagina = "Editar Cliente";
?>

<div class="header">
    <h2><?= $tituloPagina ?></h2>
    <p>Modifica la información del cliente.</p>
</div>

<div class="form-container-wide">
    <form action="<?= $formAction ?>" method="POST" class="entry-form">

        <input type="hidden" name="id" value="<?= $cliente->id ?? NULL ?>">

        <div class="form-row">
            <div class="form-group">
                <label for="nombre">Nombre / Empresa</label>
                <input type="text" id="nombre" name="nombre" 
                       value="<?= htmlspecialchars($cliente->nombre ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono" 
                       value="<?= htmlspecialchars($cliente->telefono ?? '') ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="CIF">CIF</label>
                <input type="text" id="CIF" name="CIF" 
                       value="<?= htmlspecialchars($cliente->CIF ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="persona_contacto">Persona de contacto</label>
                <input type="text" id="persona_contacto" name="persona_contacto" 
                       value="<?= htmlspecialchars($cliente->persona_contacto ?? '') ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="sector">Sector</label>
                <input type="text" id="sector" name="sector" 
                       value="<?= htmlspecialchars($cliente->sector ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="direccion">Dirección</label>
                <input type="text" id="direccion" name="direccion" 
                       value="<?= htmlspecialchars($cliente->direccion ?? '') ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="calle">Número / Piso</label>
                <input type="text" id="calle" name="calle" 
                       value="<?= htmlspecialchars($cliente->calle ?? '') ?>">
            </div>
        </div>

        <div class="form-actions-row">
            <button type="submit" class="btn-form btn-guardar">
                <i class="bi bi-check-lg"></i> Guardar Cambios
            </button>
            <a href="<?= Parameters::$BASE_URL ?>Cliente/getAll" class="btn-form btn-volver">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

    </form>
</div>