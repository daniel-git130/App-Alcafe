<?php 

use Daniel\Alcafe\Config\Parameters; 

$totalMes        = $totalMes        ?? null;
$mejorMaquina    = $mejorMaquina    ?? null;
$peorMaquina     = $peorMaquina     ?? null;

// Visitas programadas (las prepara HomeController)
$semanas         = $semanas         ?? [];
$semanaActiva    = $semanaActiva    ?? 1;
$nombreMes       = $nombreMes       ?? '';
$anioMes         = $anioMes         ?? '';
$mesAnterior     = $mesAnterior     ?? date('Y-m');
$mesSiguiente    = $mesSiguiente    ?? date('Y-m');
$vencidas        = $vencidas        ?? [];

?>

<div class="header">
    <h2>Panel de Control</h2>
    <p>Gestiona tus operaciones de manera eficiente</p>
</div>

<!-- Seccion de Botones-->
<div class="action-buttons">
    <a href="<?= Parameters::$BASE_URL ?>Cliente/getAll" class="action-btn">
        <i class="bi bi-people-fill"></i>
        <h3>Clientes</h3>
        <p>Gestionar clientes</p>
    </a>
    <a href="<?= Parameters::$BASE_URL ?>Maquina/getAll" class="action-btn">
        <i class="bi bi-cpu-fill"></i>
        <h3>Máquinas</h3>
        <p>Gestionar máquinas</p>
    </a>
    <a href="<?= Parameters::$BASE_URL ?>Visita/getAll" class="action-btn">
        <i class="bi bi-calendar-check-fill"></i>
        <h3>Visitas</h3>
        <p>Programar visitas</p>
    </a>
    <a href="<?= Parameters::$BASE_URL ?>Recaudacion/getAll" class="action-btn">
        <i class="bi bi-cash-coin"></i>
        <h3>Recaudación</h3>
        <p>Ver ingresos</p>
    </a>
</div>

<!-- Sección de Visitas -->
<div class="machines-section">
    <h3>
        <i class="bi bi-clock-fill"></i>
        Visitas Programadas
    </h3>

    <!-- Navegación entre meses -->
    <div class="mes-nav">
        <a href="<?= Parameters::$BASE_URL ?>?controller=Home&action=index&mes=<?= $mesAnterior ?>"
            class="mes-btn" title="Mes anterior">
            <i class="bi bi-chevron-left"></i>
        </a>
        <strong><?= $nombreMes ?> <?= $anioMes ?></strong>
        <a href="<?= Parameters::$BASE_URL ?>?controller=Home&action=index&mes=<?= $mesSiguiente ?>"
        class="mes-btn" title="Mes siguiente">
            <i class="bi bi-chevron-right"></i>
        </a>
    </div>

    <?php if (!empty($vencidas)): ?>
        <p class="visitas-vacio" style="color:#c0392b;">
            <i class="bi bi-exclamation-triangle-fill"></i>
            Hay <?= count($vencidas) ?> visita(s) vencida(s) de otros meses:
            <?php foreach ($vencidas as $v): ?>
                <?= htmlspecialchars($v->nombreMaquina ?? '-') ?> (<?= date('d/m/Y', strtotime($v->proximaVisita)) ?>);
            <?php endforeach; ?>
        </p>
    <?php endif; ?>

    <!-- Pestañas de semanas -->
    <div class="semanas-tabs">
        <?php foreach ($semanas as $n => $s): ?>
            <button type="button"
                    class="semana-tab <?= ($n == $semanaActiva) ? 'activa' : '' ?>"
                    data-semana="<?= $n ?>">
                <?= $nombreMes ?>, semana <?= $n ?> (<?= $s['inicio'] ?>-<?= $s['fin'] ?>)
                <span class="badge-total"><?= count($s['visitas']) ?></span>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Un panel por semana; solo se ve el activo -->
    <?php foreach ($semanas as $n => $s): ?>
        <div class="semana-panel <?= ($n == $semanaActiva) ? 'activa' : '' ?>" id="semana-<?= $n ?>">
            <?php if (!empty($s['visitas'])): ?>
                <table class="tabla-listado">
                    <thead>
                        <tr>
                            <th>Máquina</th>
                            <th>Cliente</th>
                            <th>Última visita</th>
                            <th>Próxima visita</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($s['visitas'] as $v): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($v->nombreMaquina ?? '-') ?></strong></td>
                                <td><?= htmlspecialchars($v->nombreCliente ?? '-') ?></td>
                                <td><?= date('d/m/Y', strtotime($v->ultimaVisita)) ?></td>
                                <td><?= date('d/m/Y', strtotime($v->proximaVisita)) ?></td>
                                <td>
                                    <?php if ($v->dias < 0): ?>
                                        <span class="badge-visita urgente">Vencida hace <?= abs($v->dias) ?> días</span>
                                    <?php elseif ($v->dias === 0): ?>
                                        <span class="badge-visita urgente">Hoy</span>
                                    <?php elseif ($v->dias <= 7): ?>
                                        <span class="badge-visita pronto">En <?= $v->dias ?> días</span>
                                    <?php else: ?>
                                        <span class="badge-visita ok">En <?= $v->dias ?> días</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="visitas-vacio">No hay visitas programadas esta semana.</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<!-- Sección Recaudación-->
<div class="recaudacion-section">
    <h3>
        <i class="bi bi-cash-coin"></i>
        Recaudación del Mes
    </h3>
    <div class="recaudacion-stats">

        <div class="stat-card total">
            <div class="stat-icon"><i class="bi bi-wallet2"></i></div>
            <div class="stat-content">
                <p class="stat-label">Total Recaudado</p>
                <h4 class="stat-value">
                    <?= $totalMes ? number_format($totalMes, 2, ',', '.') . ' €' : '0,00 €' ?>
                </h4>
                <p class="stat-change positive">
                    <i class="bi bi-arrow-up"></i> Mes actual
                </p>
            </div>
        </div>

        <div class="stat-card best">
            <div class="stat-icon"><i class="bi bi-star-fill"></i></div>
            <div class="stat-content">
                <p class="stat-label">Máquina que más recaudó</p>
                <h4 class="stat-machine">
                    <?= $mejorMaquina ? htmlspecialchars($mejorMaquina->nombreMaquina) : '-' ?>
                </h4>
                <p class="stat-amount">
                    <?= $mejorMaquina ? number_format($mejorMaquina->totalMes, 2, ',', '.') . ' €' : '0,00 €' ?>
                </p>
                <p class="stat-location">
                    <?= $mejorMaquina ? htmlspecialchars($mejorMaquina->nombreCliente) : 'Registra visitas para ver estadísticas' ?>
                </p>
            </div>
        </div>

        <div class="stat-card worst">
            <div class="stat-icon"><i class="bi bi-flag-fill"></i></div>
            <div class="stat-content">
                <p class="stat-label">Máquina que menos recaudó</p>
                <h4 class="stat-machine">
                    <?= $peorMaquina ? htmlspecialchars($peorMaquina->nombreMaquina) : '-' ?>
                </h4>
                <p class="stat-amount">
                    <?= $peorMaquina ? number_format($peorMaquina->totalMes, 2, ',', '.') . ' €' : '0,00 €' ?>
                </p>
                <p class="stat-location">
                    <?= $peorMaquina ? htmlspecialchars($peorMaquina->nombreCliente) : 'Registra visitas para ver estadísticas' ?>
                </p>
            </div>
        </div>

    </div>
</div>

<script src="<?= Parameters::$BASE_URL ?>assets/js/programadas.js"></script>