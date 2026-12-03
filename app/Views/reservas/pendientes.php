<?php $pageTitle = 'Reservas pendientes'; ?>
<?= $this->extend('insider/layout') ?>
<?= $this->section('content') ?>

<div class="section-header">
    <div>
        <h1>Reservas pendientes</h1>
        <p class="text-muted" style="margin:.2rem 0 0 0;">Aprobá una reserva para registrarla como alquiler; las demás reservas pendientes de ese vehículo se rechazarán automáticamente.</p>
    </div>
    <a href="<?= site_url('home') ?>" class="btn btn-sm"><?= mc_icon('arrow-left') ?> Volver</a>
</div>

<?php if (empty($reservas)): ?>
    <div class="card empty-state">No hay reservas pendientes en este momento.</div>
<?php else: ?>
    <div class="card table-wrap">
        <table>
            <thead>
            <tr>
                <th>Cliente</th>
                <th>Email</th>
                <th>Vehículo</th>
                <th>Fecha desde</th>
                <th>Días</th>
                <th>Precio/día</th>
                <th>Total est.</th>
                <th class="text-right">Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($reservas as $r): ?>
                <?php $total = (float) $r['precio_dia'] * (int) $r['cantidad_dias']; ?>
                <tr>
                    <td><strong><?= esc($r['nombre']) ?> <?= esc($r['apellido']) ?></strong></td>
                    <td class="text-muted"><?= esc($r['email']) ?></td>
                    <td><strong><?= esc($r['marca']) ?> <?= esc($r['modelo']) ?></strong></td>
                    <td class="nowrap tabular"><?= esc($r['fecha_desde']) ?></td>
                    <td class="tabular"><?= esc($r['cantidad_dias']) ?></td>
                    <td class="tabular">$<?= number_format((float) $r['precio_dia'], 2, ',', '.') ?></td>
                    <td class="tabular"><strong>$<?= number_format($total, 2, ',', '.') ?></strong></td>
                    <td class="text-right">
                        <div class="actions-row" style="justify-content:flex-end;">
                            <form method="post" action="<?= site_url('admin/reservas/aprobar/' . $r['id']) ?>" data-confirm="¿Aprobar esta reserva y registrarla como alquiler?">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-ok"><?= mc_icon('check') ?> Aprobar</button>
                            </form>
                            <form method="post" action="<?= site_url('admin/reservas/rechazar/' . $r['id']) ?>" data-confirm="¿Rechazar esta reserva?">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-danger"><?= mc_icon('x') ?> Rechazar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
