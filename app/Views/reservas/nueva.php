<?php
$pageTitle = 'Reservar vehículo';
$errors    = session('errors') ?? [];
?>
<?= $this->extend('insider/layout') ?>
<?= $this->section('content') ?>

<div class="section-header">
    <div>
        <h1>Reservar vehículo</h1>
        <p class="text-muted" style="margin:.2rem 0 0 0;">Completá las fechas y enviá tu solicitud de reserva.</p>
    </div>
    <a href="<?= site_url('vehiculos') ?>" class="btn btn-sm"><?= mc_icon('arrow-left') ?> Volver al catálogo</a>
</div>

<div class="dashboard-grid">
    <div class="col-4">
        <div class="vehicle-card">
            <div class="vehicle-media">
                <img src="<?= base_url('assets/img/vehiculos/' . esc($vehiculo['imagen'], 'url')) ?>"
                     alt="<?= esc($vehiculo['marca'] . ' ' . $vehiculo['modelo']) ?>">
                <span class="price-pill">$<?= number_format((float) $vehiculo['precio_dia'], 0, ',', '.') ?> <small>/ día</small></span>
            </div>
            <div class="vehicle-body">
                <div>
                    <div class="vehicle-title"><?= esc($vehiculo['marca']) ?> <?= esc($vehiculo['modelo']) ?></div>
                    <div class="vehicle-sub">Año <?= esc($vehiculo['anio']) ?></div>
                </div>
                <div class="vehicle-specs">
                    <span>Plazas: <strong><?= esc($vehiculo['plazas']) ?></strong></span>
                    <span>Motor: <strong><?= esc($vehiculo['motor']) ?></strong></span>
                    <span>Km: <strong><?= number_format((float) $vehiculo['kilometraje'], 0, ',', '.') ?> km</strong></span>
                    <span>Estado: <strong style="color:var(--ok-text);">Disponible</strong></span>
                </div>
            </div>
        </div>
    </div>

    <div class="card col-8" style="margin-bottom:0;">
        <div class="card-header">
            <h2>Detalle de la reserva</h2>
        </div>

        <form method="post" action="<?= site_url('reservas') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="vehiculo_id" value="<?= esc($vehiculo['id']) ?>">

            <div class="form-grid">
                <div class="form-group">
                    <label for="fecha_desde">Fecha de retiro</label>
                    <input type="date" id="fecha_desde" name="fecha_desde" value="<?= old('fecha_desde') ?>" data-min-today>
                    <?php if (isset($errors['fecha_desde'])): ?><div class="field-error"><?= esc($errors['fecha_desde']) ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="cantidad_dias">Cantidad de días (máx. 60)</label>
                    <input type="number" id="cantidad_dias" name="cantidad_dias" value="<?= old('cantidad_dias') ?: 1 ?>" min="1" max="60">
                    <?php if (isset($errors['cantidad_dias'])): ?><div class="field-error"><?= esc($errors['cantidad_dias']) ?></div><?php endif; ?>
                    <span class="hint">La reserva quedará pendiente hasta ser aprobada por el administrador.</span>
                </div>
            </div>

            <div class="estimate-box">
                <div>
                    <div class="estimate-label">Total estimado del alquiler</div>
                    <div class="hint" style="font-size:.76rem; color:var(--text-muted);">Tarifa diaria: $<?= number_format((float) $vehiculo['precio_dia'], 2, ',', '.') ?></div>
                </div>
                <div class="estimate-total" id="reservaTotalEstimado" data-precio-dia="<?= esc($vehiculo['precio_dia']) ?>">
                    $<?= number_format((float) $vehiculo['precio_dia'], 2, ',', '.') ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= mc_icon('calendar') ?> Confirmar reserva</button>
                <a href="<?= site_url('vehiculos') ?>" class="btn">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
