<?php $pageTitle = 'Mis reservas y alquileres'; ?>
<?= $this->extend('insider/layout') ?>
<?= $this->section('content') ?>

<div class="section-header">
    <div>
        <h1>Mis reservas</h1>
        <p class="text-muted" style="margin:.2rem 0 0 0;">Seguimiento de solicitudes enviadas y alquileres activos.</p>
    </div>
    <div class="actions-row">
        <a href="<?= site_url('vehiculos') ?>" class="btn btn-primary"><?= mc_icon('car') ?> Nueva reserva</a>
        <a href="<?= site_url('home') ?>" class="btn btn-sm"><?= mc_icon('arrow-left') ?> Volver</a>
    </div>
</div>

<?php if (empty($reservas)): ?>
    <div class="card empty-state">Todavía no realizaste ninguna reserva.</div>
<?php else: ?>
    <div class="card table-wrap">
        <table>
            <thead>
            <tr>
                <th>Vehículo</th>
                <th>Fecha desde</th>
                <th>Días</th>
                <th>Precio/día</th>
                <th>Total est.</th>
                <th>Estado</th>
                <th class="text-right">Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($reservas as $r): ?>
                <?php $total = (float) $r['precio_dia'] * (int) $r['cantidad_dias']; ?>
                <tr>
                    <td><strong><?= esc($r['marca']) ?> <?= esc($r['modelo']) ?></strong></td>
                    <td class="nowrap tabular"><?= esc($r['fecha_desde']) ?></td>
                    <td class="tabular"><?= esc($r['cantidad_dias']) ?></td>
                    <td class="tabular">$<?= number_format((float) $r['precio_dia'], 2, ',', '.') ?></td>
                    <td class="tabular"><strong>$<?= number_format($total, 2, ',', '.') ?></strong></td>
                    <td>
                        <?php if ($r['estado'] === 'pendiente'): ?>
                            <span class="badge badge-warn">Pendiente</span>
                        <?php elseif ($r['estado'] === 'aprobada'): ?>
                            <span class="badge badge-ok">Aprobada</span>
                        <?php else: ?>
                            <span class="badge badge-bad">Rechazada</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-right">
                        <?php if ($r['estado'] === 'pendiente'): ?>
                            <form method="post" action="<?= site_url('reservas/cancelar/' . $r['id']) ?>" data-confirm="¿Cancelar esta reserva pendiente?">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-danger"><?= mc_icon('x') ?> Cancelar</button>
                            </form>
                        <?php else: ?>
                            <span class="text-faint">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<h2>Mis alquileres</h2>

<?php if (empty($alquileres)): ?>
    <div class="card empty-state">Todavía no tenés alquileres registrados.</div>
<?php else: ?>
    <div class="card table-wrap">
        <table>
            <thead>
            <tr>
                <th>Vehículo</th>
                <th>Desde</th>
                <th>Hasta</th>
                <th>Devolución</th>
                <th>Estado</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($alquileres as $a): ?>
                <tr>
                    <td><strong><?= esc($a['marca']) ?> <?= esc($a['modelo']) ?></strong></td>
                    <td class="nowrap tabular"><?= esc($a['fecha_desde']) ?></td>
                    <td class="nowrap tabular"><?= esc($a['fecha_hasta']) ?></td>
                    <td class="nowrap tabular"><?= $a['fecha_devolucion'] ? esc($a['fecha_devolucion']) : '—' ?></td>
                    <td>
                        <?php if ($a['devuelto']): ?>
                            <span class="badge">Devuelto</span>
                        <?php else: ?>
                            <span class="badge badge-ok">Vigente</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
