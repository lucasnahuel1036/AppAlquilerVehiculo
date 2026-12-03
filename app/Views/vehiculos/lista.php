<?php $pageTitle = 'Vehículos disponibles'; ?>
<?= $this->extend('insider/layout') ?>
<?= $this->section('content') ?>

<div class="section-header">
    <div>
        <h1>Vehículos disponibles</h1>
        <p class="text-muted" style="margin:.2rem 0 0 0;">Elegí el vehículo ideal y reservá tu fecha en segundos.</p>
    </div>
    <div class="actions-row">
        <?php if (! empty($vehiculos)): ?>
            <div class="search-box">
                <?= mc_icon('search') ?>
                <input type="search" id="vehicleSearch" placeholder="Buscar por marca, modelo o motor...">
            </div>
        <?php endif; ?>
        <a href="<?= site_url('home') ?>" class="btn btn-sm"><?= mc_icon('arrow-left') ?> Volver</a>
    </div>
</div>

<?php if (empty($vehiculos)): ?>
    <div class="card empty-state">No hay vehículos disponibles para alquilar en este momento.</div>
<?php else: ?>
    <div class="vehicle-grid">
        <?php foreach ($vehiculos as $v): ?>
            <?php $searchMeta = $v['marca'] . ' ' . $v['modelo'] . ' ' . $v['anio'] . ' ' . $v['motor']; ?>
            <div class="vehicle-card" data-vehicle-search="<?= esc($searchMeta, 'attr') ?>">
                <div class="vehicle-media">
                    <img src="<?= base_url('assets/img/vehiculos/' . esc($v['imagen'], 'url')) ?>"
                         alt="<?= esc($v['marca'] . ' ' . $v['modelo']) ?>">
                    <span class="price-pill">$<?= number_format((float) $v['precio_dia'], 0, ',', '.') ?> <small>/ día</small></span>
                </div>

                <div class="vehicle-body">
                    <div>
                        <div class="vehicle-title"><?= esc($v['marca']) ?> <?= esc($v['modelo']) ?></div>
                        <div class="vehicle-sub">Año <?= esc($v['anio']) ?></div>
                    </div>

                    <div class="vehicle-specs">
                        <span>Plazas: <strong><?= esc($v['plazas']) ?></strong></span>
                        <span>Motor: <strong><?= esc($v['motor']) ?></strong></span>
                        <span>Km: <strong><?= number_format((float) $v['kilometraje'], 0, ',', '.') ?> km</strong></span>
                        <span>Estado: <strong style="color:var(--ok-text);">Disponible</strong></span>
                    </div>

                    <?php if (session('rol') === 'cliente'): ?>
                        <div class="vehicle-actions">
                            <a href="<?= site_url('vehiculos/reservar/' . $v['id']) ?>" class="btn btn-primary btn-block">
                                <?= mc_icon('calendar') ?> Reservar ahora
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div id="vehicleSearchEmpty" class="card empty-state" style="display:none; margin-top:1rem;">
        No se encontraron vehículos que coincidan con tu búsqueda.
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
