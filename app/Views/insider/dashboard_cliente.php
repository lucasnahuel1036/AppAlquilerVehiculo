<?php $pageTitle = 'Menú principal'; ?>
<?= $this->extend('insider/layout') ?>
<?= $this->section('content') ?>

<div class="section-header">
    <div>
        <h1>Hola, <?= esc(session('cliente_nombre') ?? session('usuario_nombre')) ?></h1>
        <p class="text-muted" style="margin:.2rem 0 0 0;">Explorá los vehículos disponibles o seguí el estado de tus reservas.</p>
    </div>
    <a href="<?= site_url('vehiculos') ?>" class="btn btn-primary"><?= mc_icon('car') ?> Ver catálogo</a>
</div>

<div class="card-grid">
    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Vehículos disponibles</span>
            <span class="stat-icon info"><?= mc_icon('car') ?></span>
        </div>
        <div class="stat-value"><?= (int) ($disponiblesCount ?? 0) ?></div>
        <div class="stat-sub">Listos para reservar ahora</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Reservas pendientes</span>
            <span class="stat-icon warn"><?= mc_icon('inbox') ?></span>
        </div>
        <div class="stat-value"><?= (int) ($pendientesCount ?? 0) ?></div>
        <div class="stat-sub">Aguardando aprobación</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Alquileres vigentes</span>
            <span class="stat-icon ok"><?= mc_icon('key') ?></span>
        </div>
        <div class="stat-value"><?= (int) ($vigentesCount ?? 0) ?></div>
        <div class="stat-sub">En curso actualmente</div>
    </div>
</div>

<div class="menu-grid">
    <a href="<?= site_url('vehiculos') ?>" class="menu-tile">
        <div class="tile-icon"><?= mc_icon('car') ?></div>
        <h3>Vehículos disponibles</h3>
        <p>Consultá la flota disponible para alquilar y reservá el vehículo que prefieras.</p>
    </a>

    <a href="<?= site_url('mis-reservas') ?>" class="menu-tile">
        <div class="tile-icon"><?= mc_icon('calendar') ?></div>
        <h3>Mis reservas y alquileres</h3>
        <p>Revisá el estado de tus reservas, cancelá pendientes y consultá tu historial.</p>
    </a>
</div>

<?= $this->endSection() ?>
