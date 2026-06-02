<?php use Daniel\Alcafe\Config\Parameters; ?>

<div class="header">
    <h2>Recaudación</h2>
    <p>Análisis de ingresos del mes actual</p>
</div>

<!-- Mejor y peor maquina -->
<div class="recaudacion-cards">

    <!-- La ue mas recaudao-->
    <div class="recaudacion-card card-mejor">
        <div class="card-icon card-icon-mejor">
            <i class="bi bi-star-fill"></i>
        </div>
        <div class="card-info">
            <p class="card-label">MÁQUINA QUE MÁS RECAUDÓ</p>
            <h3><?= htmlspecialchars($mejorMaquina->nombreMaquina ?? '-') ?></h3>
            <p class="card-importe">
                <?= $mejorMaquina ? number_format($mejorMaquina->totalMes, 2, ',', '.') . ' €' : '0,00 €' ?>
            </p>
            <p class="card-cliente"><?= htmlspecialchars($mejorMaquina->personaContacto ?? '-') ?></p>
        </div>
    </div>

    <!-- La que menos recaudo -->
    <div class="recaudacion-card card-peor">
        <div class="card-icon card-icon-peor">
            <i class="bi bi-flag-fill"></i>
        </div>
        <div class="card-info">
            <p class="card-label">MÁQUINA QUE MENOS RECAUDÓ</p>
            <h3><?= htmlspecialchars($peorMaquina->nombreMaquina ?? '-') ?></h3>
            <p class="card-importe">
                <?= $peorMaquina ? number_format($peorMaquina->totalMes, 2, ',', '.') . ' €' : '0,00 €' ?>
            </p>
            <p class="card-cliente"><?= htmlspecialchars($peorMaquina->personaContacto ?? '-') ?></p>
        </div>
    </div>

</div>

<!-- Lista de recaudaciomn-->
<div class="list-container" style="margin-top: 2rem;">

    <div class="list-header">
        <h3>
            <i class="bi bi-cash-coin"></i>
            Recaudación por Cliente y Máquina
        </h3>
        <span class="badge-total">
            Total: <?= number_format($totalMes, 2, ',', '.') ?> €
        </span>
    </div>

    <table class="tabla-listado">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Máquina</th>
                <th>Recaudación Mes</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($recaudaciones): ?>
                <?php foreach ($recaudaciones as $r): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($r->nombreCliente) ?></strong>
                        <?php if ($r->personaContacto): ?>
                            <br><span class="sub-text"><?= htmlspecialchars($r->personaContacto) ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($r->nombreMaquina ?? '-') ?></td>
                    <td>
                        <strong style="color: #27ae60;">
                            <?= number_format($r->totalMes, 2, ',', '.') ?> €
                        </strong>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align:center; padding:2rem; color:#8b7355;">
                        No hay recaudaciones registradas este mes.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>