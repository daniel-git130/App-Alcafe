<?php use Daniel\Alcafe\Config\Parameters; ?>

<!-- Título -->
<div class="header">
    <h2>Máquinas</h2>
    <p>Gestión de máquinas de vending</p>
</div>

<!-- Lista de máquinas -->
<div class="list-container">

    <div class="list-header">
        <h3>
            <i class="bi bi-cpu-fill"></i>
            Lista de Máquinas
        </h3>
        <div class="list-header-actions">
            <span class="badge-total"><?= count($maquinas) ?> máquinas</span>
            <a href="<?= Parameters::$BASE_URL ?>Maquina/showCrear" class="btn-add" title="Añadir máquina">
                <i class="bi bi-plus-lg"></i>
            </a>
        </div>
    </div>

    <table class="tabla-listado">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Cliente</th>
                <th>Modelo</th>
                <th>Última Visita</th>
                <th>Recaudación Mes</th>
                <th>Media Recaudación</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php if ($maquinas): ?>
                <?php foreach ($maquinas as $maquina): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($maquina->nombreMaquina ?? '-') ?></strong>
                        <br><span class="sub-text"><?= htmlspecialchars($maquina->nombreCentro ?? '-') ?></span>
                    </td>
                    <td><?= htmlspecialchars($maquina->nombreCliente ?? '-') ?></td>
                    <td>
                        <span class="badge-tipo"><?= htmlspecialchars($maquina->nombreModelo ?? '-') ?></span>
                    </td>
                    <td>
                        <?php if ($maquina->ultimaVisita): ?>
                            <?= date('d/m/Y', strtotime($maquina->ultimaVisita)) ?>
                        <?php else: ?>
                            <span class="sub-text">Sin visitas</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?= number_format($maquina->recaudacionMes, 2, ',', '.') ?> €</strong>
                    </td>
                    <td>
                        <?= number_format($maquina->mediaRecaudacion, 2, ',', '.') ?> €
                    </td>
                    <td>
                        <a href="<?= Parameters::$BASE_URL ?>Maquina/showEditar?id=<?= $maquina->idMaquina ?>"
                           class="btn-edit" title="Editar máquina">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align:center; padding:2rem; color:#8b7355;">
                        No hay máquinas registradas.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>