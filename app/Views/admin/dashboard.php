<?php
$pageTitle      = 'Dashboard de métricas';
$totalFlota     = max(1, (int) $totalVehiculos + (int) $vehiculosDeBaja);
$pctDisp        = round(((int) $vehiculosDisponibles / $totalFlota) * 100, 1);
$pctAlq         = round(((int) $vehiculosAlquilados / $totalFlota) * 100, 1);
$pctBaja        = round(((int) $vehiculosDeBaja / $totalFlota) * 100, 1);

$totalRes       = array_sum($reservasPorEstado);
$totalResSafe   = max(1, $totalRes);
$pctResPend     = round(($reservasPorEstado['pendiente'] / $totalResSafe) * 100, 1);
$pctResAprob    = round(($reservasPorEstado['aprobada'] / $totalResSafe) * 100, 1);
$pctResRech     = round(($reservasPorEstado['rechazada'] / $totalResSafe) * 100, 1);

$maxVehCant     = ! empty($topVehiculos) ? max(1, (int) $topVehiculos[0]['cantidad']) : 1;
$maxCliCant     = ! empty($topClientes) ? max(1, (int) $topClientes[0]['cantidad']) : 1;
$hoy            = date('Y-m-d');
?>
<?= $this->extend('insider/layout') ?>
<?= $this->section('content') ?>

<div class="section-header">
    <div>
        <h1>Dashboard de métricas</h1>
        <p class="text-muted" style="margin:.2rem 0 0 0;">Resumen operativo, ocupación de flota e ingresos estimados.</p>
    </div>
    <div class="actions-row">
        <a href="<?= site_url('admin/vehiculos/nuevo') ?>" class="btn btn-primary"><?= mc_icon('plus') ?> Nuevo vehículo</a>
        <a href="<?= site_url('admin/reservas') ?>" class="btn">
            <?= mc_icon('inbox') ?> Pendientes (<?= (int) $reservasPendientes ?>)
        </a>
    </div>
</div>

<!-- KPIs Principales -->
<div class="card-grid">
    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Ocupación de flota</span>
            <span class="stat-icon info"><?= mc_icon('car') ?></span>
        </div>
        <div class="stat-value"><?= number_format((float) $tasaOcupacion, 1) ?>%</div>
        <div class="progress-track">
            <div class="progress-fill" style="width: <?= min(100, max(0, (float) $tasaOcupacion)) ?>%;"></div>
        </div>
        <div class="stat-sub"><?= (int) $vehiculosAlquilados ?> alquilados de <?= (int) $totalVehiculos ?> activos</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Ingresos totales</span>
            <span class="stat-icon ok"><?= mc_icon('check') ?></span>
        </div>
        <div class="stat-value">$<?= number_format((float) $ingresosTotales, 0, ',', '.') ?></div>
        <div class="stat-sub">En curso: $<?= number_format((float) $ingresosActivos, 0, ',', '.') ?> (<?= (int) $totalAlquileres ?> alquileres)</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Alquileres vigentes</span>
            <span class="stat-icon <?= $alquileresVencidos > 0 ? 'bad' : 'ok' ?>"><?= mc_icon('key') ?></span>
        </div>
        <div class="stat-value"><?= (int) $alquileresActivos ?></div>
        <div class="stat-sub">
            <?php if ($alquileresVencidos > 0): ?>
                <span style="color:var(--bad-text); font-weight:600;"><?= (int) $alquileresVencidos ?> vencido(s) sin devolver</span>
            <?php else: ?>
                Todos al día (0 vencidos)
            <?php endif; ?>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Reservas pendientes</span>
            <span class="stat-icon warn"><?= mc_icon('inbox') ?></span>
        </div>
        <div class="stat-value"><?= (int) $reservasPendientes ?></div>
        <div class="stat-sub"><?= (int) $totalClientes ?> clientes activos registrados</div>
    </div>
</div>

<!-- Gráficos de Estado y Rankings -->
<div class="dashboard-grid">
    <div class="card col-6" style="margin-bottom:0;">
        <div class="card-header">
            <h2>Estado de la flota</h2>
            <span class="badge"><?= (int) $totalVehiculos + (int) $vehiculosDeBaja ?> totales</span>
        </div>
        <div class="stacked-bar" aria-label="Distribución de flota">
            <?php if ($pctDisp > 0): ?><div class="stacked-seg ok" style="width:<?= $pctDisp ?>%;" title="Disponibles: <?= (int) $vehiculosDisponibles ?>"></div><?php endif; ?>
            <?php if ($pctAlq > 0): ?><div class="stacked-seg info" style="width:<?= $pctAlq ?>%;" title="Alquilados: <?= (int) $vehiculosAlquilados ?>"></div><?php endif; ?>
            <?php if ($pctBaja > 0): ?><div class="stacked-seg bad" style="width:<?= $pctBaja ?>%;" title="De baja: <?= (int) $vehiculosDeBaja ?>"></div><?php endif; ?>
        </div>
        <div class="legend-list">
            <span class="legend-item"><span class="legend-dot" style="background:var(--ok);"></span> Disponibles: <strong><?= (int) $vehiculosDisponibles ?></strong> (<?= $pctDisp ?>%)</span>
            <span class="legend-item"><span class="legend-dot" style="background:var(--accent);"></span> Alquilados: <strong><?= (int) $vehiculosAlquilados ?></strong> (<?= $pctAlq ?>%)</span>
            <span class="legend-item"><span class="legend-dot" style="background:var(--bad);"></span> De baja: <strong><?= (int) $vehiculosDeBaja ?></strong> (<?= $pctBaja ?>%)</span>
        </div>
    </div>

    <div class="card col-6" style="margin-bottom:0;">
        <div class="card-header">
            <h2>Embudo de reservas</h2>
            <span class="badge"><?= $totalRes ?> totales</span>
        </div>
        <div class="stacked-bar" aria-label="Estado de reservas">
            <?php if ($pctResAprob > 0): ?><div class="stacked-seg ok" style="width:<?= $pctResAprob ?>%;" title="Aprobadas: <?= $reservasPorEstado['aprobada'] ?>"></div><?php endif; ?>
            <?php if ($pctResPend > 0): ?><div class="stacked-seg warn" style="width:<?= $pctResPend ?>%;" title="Pendientes: <?= $reservasPorEstado['pendiente'] ?>"></div><?php endif; ?>
            <?php if ($pctResRech > 0): ?><div class="stacked-seg bad" style="width:<?= $pctResRech ?>%;" title="Rechazadas: <?= $reservasPorEstado['rechazada'] ?>"></div><?php endif; ?>
        </div>
        <div class="legend-list">
            <span class="legend-item"><span class="legend-dot" style="background:var(--ok);"></span> Aprobadas: <strong><?= $reservasPorEstado['aprobada'] ?></strong> (<?= $pctResAprob ?>%)</span>
            <span class="legend-item"><span class="legend-dot" style="background:var(--warn);"></span> Pendientes: <strong><?= $reservasPorEstado['pendiente'] ?></strong> (<?= $pctResPend ?>%)</span>
            <span class="legend-item"><span class="legend-dot" style="background:var(--bad);"></span> Rechazadas: <strong><?= $reservasPorEstado['rechazada'] ?></strong> (<?= $pctResRech ?>%)</span>
        </div>
    </div>

    <!-- Top Vehículos -->
    <div class="card col-6" style="margin-bottom:0;">
        <div class="card-header">
            <h2>Top vehículos más alquilados</h2>
            <a href="<?= site_url('admin/alquileres/por-vehiculo') ?>" class="btn btn-sm">Ver detalle</a>
        </div>
        <?php if (empty($topVehiculos)): ?>
            <p class="text-muted">Aún no hay alquileres registrados.</p>
        <?php else: ?>
            <div class="rank-list">
                <?php foreach ($topVehiculos as $tv): ?>
                    <?php $w = round(((int) $tv['cantidad'] / $maxVehCant) * 100); ?>
                    <div class="rank-item">
                        <div class="rank-row">
                            <span><strong><?= esc($tv['marca']) ?> <?= esc($tv['modelo']) ?></strong> <span class="text-faint">(<?= esc($tv['anio']) ?>)</span></span>
                            <span class="rank-meta"><?= (int) $tv['cantidad'] ?> alq. · $<?= number_format((float) $tv['ingresos'], 0, ',', '.') ?></span>
                        </div>
                        <div class="rank-bar-bg">
                            <div class="rank-bar-fill" style="width:<?= $w ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Top Clientes -->
    <div class="card col-6" style="margin-bottom:0;">
        <div class="card-header">
            <h2>Clientes con más alquileres</h2>
            <a href="<?= site_url('admin/alquileres/por-cliente') ?>" class="btn btn-sm">Ver detalle</a>
        </div>
        <?php if (empty($topClientes)): ?>
            <p class="text-muted">Aún no hay alquileres registrados.</p>
        <?php else: ?>
            <div class="rank-list">
                <?php foreach ($topClientes as $tc): ?>
                    <?php $w = round(((int) $tc['cantidad'] / $maxCliCant) * 100); ?>
                    <div class="rank-item">
                        <div class="rank-row">
                            <span><strong><?= esc($tc['nombre']) ?> <?= esc($tc['apellido']) ?></strong></span>
                            <span class="rank-meta"><?= (int) $tc['cantidad'] ?> alq. · $<?= number_format((float) $tc['gasto_total'], 0, ',', '.') ?></span>
                        </div>
                        <div class="rank-bar-bg">
                            <div class="rank-bar-fill ok" style="width:<?= $w ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Próximas devoluciones -->
    <div class="card col-12" style="margin-bottom:0;">
        <div class="card-header">
            <h2>Próximas devoluciones / vencimientos</h2>
            <a href="<?= site_url('admin/alquileres') ?>" class="btn btn-sm">Ir a vigentes</a>
        </div>
        <?php if (empty($proximasDevoluciones)): ?>
            <p class="text-muted" style="margin:0;">No hay alquileres vigentes en este momento.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Vehículo</th>
                        <th>Cliente</th>
                        <th>Desde</th>
                        <th>Hasta</th>
                        <th>Estado</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($proximasDevoluciones as $pd): ?>
                        <?php $vencido = $pd['fecha_hasta'] < $hoy; ?>
                        <tr>
                            <td><strong><?= esc($pd['marca']) ?> <?= esc($pd['modelo']) ?></strong></td>
                            <td><?= esc($pd['nombre']) ?> <?= esc($pd['apellido']) ?></td>
                            <td class="nowrap tabular"><?= esc($pd['fecha_desde']) ?></td>
                            <td class="nowrap tabular"><?= esc($pd['fecha_hasta']) ?></td>
                            <td>
                                <?php if ($vencido): ?>
                                    <span class="badge badge-bad">Vencido</span>
                                <?php elseif ($pd['fecha_hasta'] === $hoy): ?>
                                    <span class="badge badge-warn">Vence hoy</span>
                                <?php else: ?>
                                    <span class="badge badge-ok">En curso</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<h2>Accesos rápidos</h2>
<div class="menu-grid">
    <a href="<?= site_url('admin/reservas') ?>" class="menu-tile">
        <div class="tile-icon"><?= mc_icon('inbox') ?></div>
        <h3>Reservas pendientes</h3>
        <p>Aprobá una reserva para registrarla como alquiler o rechazala.</p>
    </a>

    <a href="<?= site_url('admin/alquileres') ?>" class="menu-tile">
        <div class="tile-icon"><?= mc_icon('key') ?></div>
        <h3>Alquileres vigentes</h3>
        <p>Controlá los vehículos alquilados y registrá devoluciones.</p>
    </a>

    <a href="<?= site_url('admin/vehiculos') ?>" class="menu-tile">
        <div class="tile-icon"><?= mc_icon('car') ?></div>
        <h3>ABM de vehículos</h3>
        <p>Administrá la flota, precios y altas/bajas lógicas.</p>
    </a>

    <a href="<?= site_url('admin/clientes') ?>" class="menu-tile">
        <div class="tile-icon"><?= mc_icon('users') ?></div>
        <h3>ABM de clientes</h3>
        <p>Editá datos de clientes o gestioná sus accesos.</p>
    </a>
</div>

<?= $this->endSection() ?>
