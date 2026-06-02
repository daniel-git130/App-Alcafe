<?php use Daniel\Alcafe\Config\Parameters; ?>

<div class="header">
    <h2>Añadir Centro</h2>
    <p>Añade un centro para el cliente <strong><?= htmlspecialchars($cliente->nombre ?? '') ?></strong></p>
</div>

<div class="form-container-wide">
    <form action="<?= Parameters::$BASE_URL ?>Centro/crear" method="POST" class="entry-form">

        <!-- ID del cliente oculto -->
        <input type="hidden" name="idCliente" value="<?= $cliente->id ?? '' ?>">

        <div class="form-row">
            <div class="form-group">
                <label for="nombre">Nombre del centro</label>
                <input type="text" id="nombre" name="nombre"
                       placeholder="Ej: Sede principal, Oficina Norte...">
            </div>
            <div class="form-group">
                <label for="ciudad">Ciudad <span style="color:#c0392b;">*</span></label>
                <input type="text" id="ciudad" name="ciudad"
                       placeholder="Valladolid, Palencia..." required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="direccion">Dirección</label>
                <input type="text" id="direccion" name="direccion"
                       placeholder="Calle Mayor">
            </div>
            <div class="form-group">
                <label for="numero">Número</label>
                <input type="text" id="numero" name="numero"
                       placeholder="10">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="calle">Piso / Puerta</label>
                <input type="text" id="calle" name="calle"
                       placeholder="2ºA">
            </div>
            <div class="form-group">
                <label for="codigo_postal">Código Postal</label>
                <input type="text" id="codigo_postal" name="codigo_postal"
                       placeholder="47001">
            </div>
        </div>

        <!-- Desplegable de máquinas -->
        <div class="form-group">
            <label for="idMaquina">Asignar máquina (opcional)</label>
            <select id="idMaquina" name="idMaquina">
                <option value="">— Sin máquina por ahora —</option>
                <?php if ($maquinas): ?>
                    <?php foreach ($maquinas as $maquina): ?>
                        <option value="<?= $maquina->id ?>">
                            <?= htmlspecialchars($maquina->nombre ?? 'Máquina #' . $maquina->id) ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <div class="form-actions-row">
            <button type="submit" class="btn-form btn-guardar">
                <i class="bi bi-check-lg"></i> Guardar Centro
            </button>
            <a href="<?= Parameters::$BASE_URL ?>Cliente/getAll" class="btn-form btn-volver">
                <i class="bi bi-arrow-left"></i> Saltar este paso
            </a>
        </div>

    </form>
</div>