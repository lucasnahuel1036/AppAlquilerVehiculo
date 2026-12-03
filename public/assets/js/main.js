// MyCar - Interacciones de la interfaz

document.addEventListener('DOMContentLoaded', function () {

  // ── Hamburguesa (sidebar en mobile) ──────────────────────────────────────
  var btn     = document.getElementById('hamburgerBtn');
  var sidebar = document.getElementById('sidebar');
  var overlay = document.getElementById('sidebarOverlay');

  function abrirSidebar() {
    sidebar.classList.add('open');
    overlay.classList.add('open');
    btn.setAttribute('aria-expanded', 'true');
  }

  function cerrarSidebar() {
    sidebar.classList.remove('open');
    overlay.classList.remove('open');
    btn.setAttribute('aria-expanded', 'false');
  }

  if (btn && sidebar && overlay) {
    btn.addEventListener('click', function () {
      sidebar.classList.contains('open') ? cerrarSidebar() : abrirSidebar();
    });

    overlay.addEventListener('click', cerrarSidebar);

    sidebar.querySelectorAll('nav a').forEach(function (link) {
      link.addEventListener('click', cerrarSidebar);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') cerrarSidebar();
    });
  }

  // ── Confirmación para acciones destructivas ───────────────────────────────
  document.querySelectorAll('[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var msg = form.getAttribute('data-confirm') || '¿Confirma la operación?';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  // ── Fecha mínima de hoy en inputs de tipo date ────────────────────────────
  var today = new Date().toISOString().split('T')[0];
  document.querySelectorAll('input[type="date"][data-min-today]').forEach(function (input) {
    input.setAttribute('min', today);
  });

  // ── Cierra alertas al hacer click ─────────────────────────────────────────
  document.querySelectorAll('.alert').forEach(function (alertBox) {
    alertBox.addEventListener('click', function () {
      alertBox.style.display = 'none';
    });
  });

  // ── Filtro instantáneo de vehículos en catálogo ───────────────────────────
  var vehicleSearch = document.getElementById('vehicleSearch');
  if (vehicleSearch) {
    var cards = document.querySelectorAll('[data-vehicle-search]');
    var emptySearch = document.getElementById('vehicleSearchEmpty');

    vehicleSearch.addEventListener('input', function () {
      var q = vehicleSearch.value.trim().toLowerCase();
      var visibles = 0;

      cards.forEach(function (card) {
        var text = (card.getAttribute('data-vehicle-search') || '').toLowerCase();
        var match = text.indexOf(q) !== -1;
        card.style.display = match ? '' : 'none';
        if (match) visibles++;
      });

      if (emptySearch) {
        emptySearch.style.display = visibles === 0 ? 'block' : 'none';
      }
    });
  }

  // ── Calculadora en vivo de total estimado en reserva ──────────────────────
  var diasInput   = document.getElementById('cantidad_dias');
  var totalOutput = document.getElementById('reservaTotalEstimado');
  if (diasInput && totalOutput) {
    var precioDia = parseFloat(totalOutput.getAttribute('data-precio-dia') || '0');

    function actualizarTotal() {
      var dias = parseInt(diasInput.value, 10);
      if (isNaN(dias) || dias < 1) dias = 1;
      if (dias > 60) dias = 60;
      var total = precioDia * dias;
      totalOutput.textContent = '$' + total.toLocaleString('es-AR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    }

    diasInput.addEventListener('input', actualizarTotal);
    actualizarTotal();
  }

  // ── Scroll Reveal (aparición progresiva al scrollear) ────────────────────
  var revealTargets = document.querySelectorAll('.stat-card, .dashboard-grid > .card, .vehicle-card, .menu-tile, main.content > .card');
  if (revealTargets.length > 0 && 'IntersectionObserver' in window) {
    revealTargets.forEach(function (el, index) {
      el.classList.add('reveal');
      var delay = Math.min((index % 6) * 55, 275);
      el.style.transitionDelay = delay + 'ms';
    });

    var observer = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });

    revealTargets.forEach(function (el) {
      observer.observe(el);
    });
  }

});
