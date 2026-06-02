<?php
use Daniel\Alcafe\Config\Parameters;
$modo = "crear";
$formAction = Parameters::$BASE_URL . "Maquina/crear";
$tituloPagina = "Añadir Máquina";
?>

<div class="header">
    <h2><?= $tituloPagina ?></h2>
    <p>Completa la información de la nueva máquina.</p>
</div>

<div class="form-container-wide">
    <form action="<?= $formAction ?>" method="POST" class="entry-form">

        <div class="form-row">
            <div class="form-group">
                <label for="nombre">Nombre Máquina</label>
                <input type="text" id="nombre" name="nombre" 
                       placeholder="Nombre de la máquina" required>
            </div>
            <div class="form-group">
                <label for="fecha_compra">Fecha de compra</label>
                <input type="date" id="fecha_compra" name="fecha_compra"
                       value="<?= htmlspecialchars($maquina->fecha_compra ?? '') ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="idModelo">Modelo</label>
                <select id="idModelo" name="idModelo" required>
                    <option value="">Selecciona un modelo</option>
                    <?php if (!empty($modelos)): ?>
                        <?php foreach ($modelos as $modelo): ?>
                            <option value="<?= $modelo->id ?>" <?= isset($maquina) && $maquina->idModelo == $modelo->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($modelo->nombreModelo) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="idTipoMaquina">Tipo de máquina</label>
                <select id="idTipoMaquina" name="idTipoMaquina">
                    <option value="">Selecciona un tipo</option>
                    <?php if (!empty($tiposMaquina)): ?>
                        <?php foreach ($tiposMaquina as $tipo): ?>
                            <option value="<?= $tipo->id ?>" <?= isset($maquina) && $maquina->idTipoMaquina == $tipo->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($tipo->nombreTipo) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="idProveedor">Proveedor</label>
                <select id="idProveedor" name="idProveedor" required>
                    <option value="">Selecciona un proveedor</option>
                    <?php if (!empty($proveedores)): ?>
                        <?php foreach ($proveedores as $proveedor): ?>
                            <option value="<?= $proveedor->id ?>" <?= isset($maquina) && $maquina->idProveedor == $proveedor->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($proveedor->nombre) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="cadaXsemanas">Visita cada X semanas</label>
                <input type="number" id="cadaXsemanas" name="cadaXsemanas"
                       value="<?= htmlspecialchars($maquina->cadaXsemanas ?? '') ?>" required>
            </div>
        </div>

        <div class="form-actions-row">
            <button type="submit" class="btn-form btn-guardar">
                <i class="bi bi-check-lg"></i> Guardar Máquina
            </button>
            <a href="<?= Parameters::$BASE_URL ?>Maquina/getAll" class="btn-form btn-volver">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

    </form>
</div>