<?php $pageTitle = 'Historial de alquileres'; ?>
<?= $this->extend('insider/layout') ?>
<?= $this->section('content') ?>

<div class="section-header">
    <div>
        <h1>Historial de alquileres</h1>
        <p class="text-muted" style="margin:.2rem 0 0 0;">Registro completo de alquileres vigentes y finalizados.</p>
    </div>
    <a href="<?= site_url('home') ?>" class="btn btn-sm"><?= mc_icon('arrow-left') ?> Volver</a>
</div>

<?php if (empty($alquileres)): ?>
    <div class="card empty-state">Todavía no hay alquileres registrados.</div>
<?php else: ?>
    <div class="card table-wrap">
        <table>
            <thead>
            <tr>
                <th>Vehículo</th>
                <th>Cliente</th>
                <th>Desde</th>
                <th>Hasta</th>
                <th>Devolución</th>
                <th>Estado</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($alquileres as $a): ?>
                <tr>
                    <td><strong><?= esc($a['marca']) ?> <?= esc($a['modelo']) ?></strong> <span class="text-faint">(<?= esc($a['anio']) ?>)</span></td>
                    <td><?= esc($a['nombre']) ?> <?= esc($a['apellido']) ?></td>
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
