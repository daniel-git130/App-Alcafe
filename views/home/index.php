<?php 

use Daniel\Alcafe\Config\Parameters; 

$totalMes        = $totalMes        ?? null;
$mejorMaquina    = $mejorMaquina    ?? null;
$peorMaquina     = $peorMaquina     ?? null;
$proximasVisitas = $proximasVisitas ?? [];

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

    <?php if (!empty($proximasVisitas)): ?>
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
                <?php foreach ($proximasVisitas as $v): 
                
                    $hoy     = new DateTime();
                    $proxima = $v->proximaVisita ? new DateTime($v->proximaVisita) : null;
                    $dias    = $proxima ? (int)$hoy->diff($proxima)->format('%r%a') : null;
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($v->nombreMaquina ?? '-') ?></strong></td>
                    <td><?= htmlspecialchars($v->nombreCliente ?? '-') ?></td>
                    <td>
                        <?= $v->ultimaVisita 
                            ? date('d/m/Y', strtotime($v->ultimaVisita)) 
                            : '<span class="sub-text">Sin visitas</span>' ?>
                    </td>
                    <td>
                        <?= $proxima 
                            ? $proxima->format('d/m/Y') 
                            : '<span class="sub-text">Sin calcular</span>' ?>
                    </td>
                    <td>
                        <?php if ($dias === null): ?>
                            <span class="sub-text">-</span>
                        <?php elseif ($dias < 0): ?>
                            <span class="badge-visita urgente">Vencida hace <?= abs($dias) ?> días</span>
                        <?php elseif ($dias === 0): ?>
                            <span class="badge-visita urgente">Hoy</span>
                        <?php elseif ($dias <= 7): ?>
                            <span class="badge-visita pronto">En <?= $dias ?> días</span>
                        <?php else: ?>
                            <span class="badge-visita ok">En <?= $dias ?> días</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="visitas-vacio">No hay visitas programadas.</p>
    <?php endif; ?>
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