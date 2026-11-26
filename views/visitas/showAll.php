<?php use Daniel\Alcafe\Config\Parameters; ?>

<!-- Título -->
<div class="header">
    <h2>Registro de Visitas</h2>
    <p>Registra tus visitas diarias y programa futuras visitas</p>
</div>

<div class="visitas-layout">

    <!-- COLUMNA IZQUIERDA-->
    <div class="visitas-panel">
        <div class="list-container">
            <div class="list-header">
                <h3>
                    <i class="bi bi-clipboard-check-fill"></i>
                    Registrar Visita Realizada
                </h3>
            </div>

            <form action="<?= Parameters::$BASE_URL ?>Visita/crear" method="POST" class="entry-form">

                <div class="form-group">
                    <label for="idMaquina">Máquina</label>
                    <select id="idMaquina" name="idMaquina" required>
                        <option value="">Seleccione una máquina...</option>
                        <?php if ($maquinas): ?>
                            <?php foreach ($maquinas as $maquina): ?>
                                <option value="<?= $maquina->id ?>">
                                    <?= htmlspecialchars($maquina->nombre ?? 'Máquina #' . $maquina->id) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="fecha">Fecha de la visita</label>
                    <input type="date" id="fecha" name="fecha" 
                           value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="form-group">
                    <label for="recaudacion">Recaudación (€)</label>
                    <input type="number" id="recaudacion" name="recaudacion" 
                           step="0.01" min="0" placeholder="0.00" required>
                </div>

                <div class="form-group">
                    <label for="incidencia">Notas / Incidencias (opcional)</label>
                    <textarea id="incidencia" name="incidencia" rows="4"
                              placeholder="Descripción del trabajo realizado, observaciones..."></textarea>
                </div>

                <button type="submit" class="btn-form btn-guardar" style="width:100%;">
                    <i class="bi bi-plus-lg"></i> Añadir Visita
                </button>

            </form>
        </div>
    </div>

    <!--COLUMNA DERECHA-->
    <div class="visitas-panel">
        <div class="list-container">
            <div class="list-header">
                <h3>
                    <i class="bi bi-calendar-plus-fill"></i>
                    Programar Próxima Visita
                </h3>
            </div>

            <form action="<?= Parameters::$BASE_URL ?>Visita/programar" method="POST" class="entry-form">

                <div class="form-group">
                    <label for="idMaquinaProgramar">Máquina</label>
                    <select id="idMaquinaProgramar" name="idMaquinaProgramar" required>
                        <option value="">Seleccione una máquina...</option>
                        <?php if (!empty($maquinasProgramar)): ?>
                            <?php foreach ($maquinasProgramar as $m): ?>
                                <option value="<?= $m->idMaquina ?>" 
                                    data-semanas="<?= (int) $m->cadaXsemanas ?>"
                                    data-base="<?= $m->ultimaVisita ? htmlspecialchars(substr($m->ultimaVisita, 0, 10)) : '' ?>"
                                     <?= (($maquinaProgramar ?? null) == $m->idMaquina) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m->nombreMaquina ?? 'Máquina #' . $m->idMaquina) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="cadaXsemanas">Visitar dentro de (semanas)</label>
                        <input type="number" id="cadaXsemanas" name="cadaXsemanas" 
                               min="1" placeholder="Ej: 4" oninput="calcularFecha()" required>
                    </div>
                    <div class="form-group">
                        <label>Fecha calculada</label>
                        <input type="text" id="fechaCalculada" placeholder="--/--/----" disabled>
                    </div>
                </div>

                <div class="form-group">
                    <label for="notasProgramar">Notas (opcional)</label>
                    <textarea id="notasProgramar" name="notasProgramar" rows="4"
                              placeholder="Motivo de la visita, trabajo a realizar..."></textarea>
                </div>

                <button type="submit" class="btn-form btn-guardar" style="width:100%;">
                    <i class="bi bi-calendar-check"></i> Programar Visita
                </button>

            </form>
        </div>
    </div>

</div>

<!-- ========== VISITAS REGISTRADAS HOY ========== -->
<div class="list-container" style="margin-top: 2rem;">
    <div class="list-header">
        <h3>
            <i class="bi bi-clipboard-data-fill"></i>
            Visitas Registradas Hoy
        </h3>
        <span class="badge-total"><?= count($visitasHoy ?? []) ?> visitas</span>
    </div>

    <table class="tabla-listado">
        <thead>
            <tr>
                <th>Máquina</th>
                <th>Cliente</th>
                <th>Recaudación</th>
                <th>Incidencia</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($visitasHoy)): ?>
                <?php foreach ($visitasHoy as $visita): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($visita->nombreMaquina ?? '-') ?></strong></td>
                    <td><?= htmlspecialchars($visita->nombreCliente ?? '-') ?></td>
                    <td><strong style="color:#27ae60;"><?= number_format($visita->recaudacion, 2, ',', '.') ?> €</strong></td>
                    <td>
                        <?php if ($visita->incidencia): ?>
                            <span style="color:#c0392b;"><?= htmlspecialchars($visita->incidencia) ?></span>
                        <?php else: ?>
                            <span class="sub-text">Sin incidencias</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form action="<?= Parameters::$BASE_URL ?>Visita/eliminar" method="POST"
                              onsubmit="return confirm('¿Eliminar esta visita?')">
                            <input type="hidden" name="id" value="<?= $visita->idVisita ?>">
                            <button type="submit" class="btn-edit" title="Eliminar visita"
                                    style="background:none; border:none; cursor:pointer; color:#c0392b;">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding:2rem; color:#8b7355;">
                        No hay visitas registradas aún. ¡Añade tu primera visita!
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="<?= Parameters::$BASE_URL ?>assets/js/visitas.js"></script>