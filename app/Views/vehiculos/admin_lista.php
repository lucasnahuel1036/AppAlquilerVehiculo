<?php $pageTitle = 'Vehículos (ABM)'; ?>
<?= $this->extend('insider/layout') ?>
<?= $this->section('content') ?>

<div class="section-header">
    <div>
        <h1>Vehículos</h1>
        <p class="text-muted" style="margin:.2rem 0 0 0;">Administración completa de la flota.</p>
    </div>
    <div class="actions-row">
        <a href="<?= site_url('admin/vehiculos/nuevo') ?>" class="btn btn-primary">
            <?= mc_icon('plus') ?> Registrar vehículo
        </a>
        <a href="<?= site_url('home') ?>" class="btn btn-sm"><?= mc_icon('arrow-left') ?> Volver</a>
    </div>
</div>

<?php if (empty($vehiculos)): ?>
    <div class="card empty-state">Todavía no hay vehículos registrados.</div>
<?php else: ?>
    <div class="card table-wrap">
        <table>
            <thead>
            <tr>
                <th>Foto</th>
                <th>Marca / Modelo</th>
                <th>Año</th>
                <th>Plazas</th>
                <th>Motor</th>
                <th>Kilometraje</th>
                <th>Precio/día</th>
                <th>Disponibilidad</th>
                <th>Estado</th>
                <th class="text-right">Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($vehiculos as $v): ?>
                <tr>
                    <td>
                        <img class="thumb-sm"
                             src="<?= base_url('assets/img/vehiculos/' . esc($v['imagen'], 'url')) ?>"
                             alt="<?= esc($v['marca']) ?>">
                    </td>
                    <td><strong><?= esc($v['marca']) ?></strong> <?= esc($v['modelo']) ?></td>
                    <td class="tabular"><?= esc($v['anio']) ?></td>
                    <td class="tabular"><?= esc($v['plazas']) ?></td>
                    <td><?= esc($v['motor']) ?></td>
                    <td class="tabular"><?= number_format((float) $v['kilometraje'], 0, ',', '.') ?> km</td>
                    <td class="tabular"><strong>$<?= number_format((float) $v['precio_dia'], 2, ',', '.') ?></strong></td>
                    <td>
                        <?php if ($v['disponible']): ?>
                            <span class="badge badge-ok">Disponible</span>
                        <?php else: ?>
                            <span class="badge badge-warn">Alquilado</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($v['estado']): ?>
                            <span class="badge badge-ok">Activo</span>
                        <?php else: ?>
                            <span class="badge badge-bad">De baja</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-right">
                        <div class="actions-row" style="justify-content:flex-end;">
                            <a href="<?= site_url('admin/vehiculos/editar/' . $v['id']) ?>" class="btn btn-sm" title="Modificar">
                                <?= mc_icon('edit') ?> Editar
                            </a>
                            <?php if ($v['estado']): ?>
                                <form method="post" action="<?= site_url('admin/vehiculos/baja/' . $v['id']) ?>" data-confirm="¿Dar de baja este vehículo?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger" title="Dar de baja">
                                        <?= mc_icon('trash') ?> Baja
                                    </button>
                                </form>
                            <?php else: ?>
                                <form method="post" action="<?= site_url('admin/vehiculos/alta/' . $v['id']) ?>" data-confirm="¿Reactivar este vehículo?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-ok" title="Reactivar">
                                        <?= mc_icon('rotate') ?> Reactivar
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
