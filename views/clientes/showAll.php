<?php 
    use Daniel\Alcafe\Config\Parameters; 
    
?>

<!-- Título -->
<div class="header">
    <h2>Clientes</h2>
    <p>Gestión de clientes y máquinas alquiladas</p>
</div>

<!-- Lista de clientes -->
<div class="list-container">

    <div class="list-header">
        <h3>
            <i class="bi bi-people-fill"></i>
            Lista de Clientes
        </h3>
        <div class="list-header-actions">
            <span class="badge-total"><?= count($clientes) ?> clientes</span>
            <a href="<?= Parameters::$BASE_URL ?>Cliente/showCrear" class="btn-add" title="Añadir cliente">
                <i class="bi bi-plus-lg"></i>
            </a>
        </div>
    </div>

    <table class="tabla-listado">
        <thead>
            <tr>
                <th>Nombre / Empresa</th>
                <th>Dirección</th>
                <th>Teléfono</th>
                <th>Modelo de Máquina</th>
                <th>Cantidad</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php if ($clientes): ?>
                <?php foreach ($clientes as $cliente): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($cliente->nombreEmpresa) ?></strong>
                    </td>
                    <td>
                        <?= htmlspecialchars($cliente->direccion ?? '-') ?>
                        <?= $cliente->calle ? ', ' . htmlspecialchars($cliente->calle) : '' ?>
                    </td>
                    <td><?= htmlspecialchars($cliente->telefono ?? '-') ?></td>
                    <td>
                        <?php if ($cliente->nombreModelo): ?>
                            <span class="badge-tipo"><?= htmlspecialchars($cliente->nombreModelo) ?></span>
                        <?php else: ?>
                            <span class="sub-text">Sin máquina</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge-cantidad"><?= $cliente->totalMaquinas ?></span>
                    </td>
                    <td>
                        <a href="<?= Parameters::$BASE_URL ?>Cliente/showEditar?id=<?= $cliente->idCliente ?>" 
                           class="btn-edit" title="Editar cliente">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center; padding:2rem; color:#8b7355;">
                        No hay clientes registrados.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>