<?php
use Daniel\Alcafe\Config\Parameters;
use Daniel\Alcafe\Models\ModeloModel;
use Daniel\Alcafe\Models\ProveedorModel;
use Daniel\Alcafe\Models\TipoMaquinaModel;

$formAction  = Parameters::$BASE_URL . "Maquina/editar";
$tituloPagina = "Editar Máquina";
?>

<div class="header">
    <h2><?= $tituloPagina ?></h2>
    <p>Modifica la información de la máquina.</p>
</div>

<div class="form-container-wide">
    <form action="<?= $formAction ?>" method="POST" class="entry-form">

        <input type="hidden" name="id" value="<?= $maquina->id ?? NULL ?>">

        <div class="form-row">
            <div class="form-group">
                <label for="nombre">Nombre de la máquina</label>
                <input type="text" id="nombre" name="nombre"
                       value="<?= htmlspecialchars($maquina->nombre ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="fecha_compra">Fecha de compra</label>
                <input type="date" id="fecha_compra" name="fecha_compra"
                       value="<?= htmlspecialchars($maquina->fecha_compra ?? '') ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="cadaXsemanas">Mantenimiento cada (semanas)</label>
                <input type="number" id="cadaXsemanas" name="cadaXsemanas" min="1"
                       value="<?= htmlspecialchars($maquina->cadaXsemanas ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="idModelo">Modelo</label>
                <input type="number" id="idModelo" name="idModelo"
                       value="<?= htmlspecialchars($maquina->idModelo ?? '') ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="idProveedor">Proveedor</label>
                <input type="number" id="idProveedor" name="idProveedor"
                       value="<?= htmlspecialchars($maquina->idProveedor ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="idTipoMaquina">Tipo de máquina</label>
                <input type="number" id="idTipoMaquina" name="idTipoMaquina"
                       value="<?= htmlspecialchars($maquina->idTipoMaquina ?? '') ?>">
            </div>
        </div>

        <div class="form-actions-row">
            <button type="submit" class="btn-form btn-guardar">
                <i class="bi bi-check-lg"></i> Guardar Cambios
            </button>
            <a href="<?= Parameters::$BASE_URL ?>Maquina/getAll" class="btn-form btn-volver">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

    </form>
</div>