<?php
$pageTitle = 'Alquileres vigentes';
$hoy       = date('Y-m-d');
?>
<?= $this->extend('insider/layout') ?>
<?= $this->section('content') ?>

<div class="section-header">
    <div>
        <h1>Alquileres vigentes</h1>
        <p class="text-muted" style="margin:.2rem 0 0 0;">Vehículos actualmente alquilados. Registrá la devolución cuando el vehículo sea entregado.</p>
    </div>
    <a href="<?= site_url('home') ?>" class="btn btn-sm"><?= mc_icon('arrow-left') ?> Volver</a>
</div>

<?php if (empty($alquileres)): ?>
    <div class="card empty-state">No hay alquileres vigentes en este momento.</div>
<?php else: ?>
    <div class="card table-wrap">
        <table>
            <thead>
            <tr>
                <th>Vehículo</th>
                <th>Cliente</th>
                <th>Teléfono</th>
                <th>Desde</th>
                <th>Hasta</th>
                <th>Estado</th>
                <th class="text-right">Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($alquileres as $a): ?>
                <?php $vencido = $a['fecha_hasta'] < $hoy; ?>
                <tr>
                    <td><strong><?= esc($a['marca']) ?> <?= esc($a['modelo']) ?></strong> <span class="text-faint">(<?= esc($a['anio']) ?>)</span></td>
                    <td>
                        <strong><?= esc($a['nombre']) ?> <?= esc($a['apellido']) ?></strong><br>
                        <small class="text-muted"><?= esc($a['email']) ?></small>
                    </td>
                    <td class="nowrap"><?= esc($a['telefono']) ?></td>
                    <td class="nowrap tabular"><?= esc($a['fecha_desde']) ?></td>
                    <td class="nowrap tabular"><?= esc($a['fecha_hasta']) ?></td>
                    <td>
                        <?php if ($vencido): ?>
                            <span class="badge badge-bad">Vencido</span>
                        <?php elseif ($a['fecha_hasta'] === $hoy): ?>
                            <span class="badge badge-warn">Vence hoy</span>
                        <?php else: ?>
                            <span class="badge badge-ok">En curso</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-right">
                        <form method="post" action="<?= site_url('admin/alquileres/devolver/' . $a['id']) ?>" data-confirm="¿Registrar la devolución de este vehículo?">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-ok"><?= mc_icon('rotate') ?> Registrar devolución</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
