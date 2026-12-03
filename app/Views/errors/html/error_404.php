<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyCar · Página no encontrada (404)</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="auth-page">
    <div class="auth-card wide" style="text-align:center;">
        <div class="auth-brand">
            <span class="logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 17H3a1 1 0 0 1-1-1v-4.5l2.2-5A2 2 0 0 1 6 5.2h12a2 2 0 0 1 1.8 1.3l2.2 5V16a1 1 0 0 1-1 1h-2"/>
                    <circle cx="7" cy="17" r="2"/>
                    <circle cx="17" cy="17" r="2"/>
                    <path d="M9 17h6"/>
                </svg>
            </span>
            <span class="name">MyCar</span>
        </div>

        <div style="font-size:4rem; font-weight:800; line-height:1; letter-spacing:-0.04em; color:var(--accent-hover); margin-bottom:.5rem;">
            404
        </div>

        <h1 style="margin-bottom:.4rem;">Página no encontrada</h1>
        <p class="subtitle" style="margin-bottom:1.25rem;">
            La ruta que intentaste abrir no existe o fue movida.
        </p>

        <?php if (ENVIRONMENT !== 'production' && ! empty($message)) : ?>
            <div class="alert alert-error" style="text-align:left; cursor:default; font-size:.82rem; margin-bottom:1.35rem;">
                <?= nl2br(esc($message)) ?>
            </div>
        <?php endif; ?>

        <div class="form-actions" style="justify-content:center; margin-top:.5rem;">
            <a href="<?= site_url('/') ?>" class="btn btn-primary">
                Ir al inicio
            </a>
            <button type="button" class="btn" onclick="history.back()">
                Volver atrás
            </button>
        </div>
    </div>
</div>
</body>
</html>
