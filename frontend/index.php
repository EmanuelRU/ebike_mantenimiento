<?php
session_start();

if (!isset($_SESSION["id_usuarios"])) {
    header("Location: views/login.php");
    exit();
}

if (isset($_SESSION["rol"]) && in_array($_SESSION["rol"], ["Usuario", "Invitado"], true)) {
    header("Location: views/unauthorized.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es" class="<?= ($_SESSION['theme'] ?? 'light') === 'dark' ? 'dark' : '' ?>">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>EBike Mantenimiento - Centro de Control</title>
  <link rel="stylesheet" href="assets/css/output.css"/>
  <script src="assets/js/chart.umd.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/css/styles.css"/>
</head>
<body class="bg-background text-on-background font-body-md min-h-screen pb-24 md:pb-0 pt-[72px]">

<header class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-md shadow-sm px-margin-mobile py-sm flex justify-between items-center transition-all duration-300">
  <div class="flex items-center gap-3">
    <img id="ems-logo" src="<?= ($_SESSION['theme'] ?? 'light') === 'dark' ? 'assets/img/ems_dark.png' : 'assets/img/ems.png' ?>" alt="Logo EMS" class="h-8 w-auto" />
    <h1 class="font-headline-lg-mobile text-headline-lg-mobile font-bold text-secondary sm:hidden">EBike</h1>
  </div>
  <nav class="hidden md:flex items-center justify-end gap-6 w-full">
    <a class="flex items-center gap-2 text-secondary scale-95 duration-150 px-3 py-2 rounded-lg font-label-md text-label-md bg-secondary-container/20" href="index.php">
      <span class="material-symbols-outlined text-[20px] icon-fill">home</span> Inicio
    </a>
    <?php if ($_SESSION["rol"] === "Administrador"): ?>
      <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="views/register.php">
        <span class="material-symbols-outlined text-[20px]">person_add</span> Registrar Técnico
      </a>
      <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="views/deactivate.php">
        <span class="material-symbols-outlined text-[20px]">no_accounts</span> Desactivar Técnico
      </a>
    <?php endif; ?>
    <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="views/maintenance.php">
      <span class="material-symbols-outlined text-[20px]">build_circle</span> Mantenimiento
    </a>
    <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="views/inventory.php">
      <span class="material-symbols-outlined text-[20px]">inventory_2</span> Inventario
    </a>
    <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md mr-5" href="views/audit.php">
      <span class="material-symbols-outlined text-[20px]">history</span> Auditoría
    </a>
  </nav>
  <div class="flex items-center gap-4">
    <div class="relative">
      <div id="divmenu" class="w-8 h-8 rounded-full overflow-hidden bg-surface-variant flex items-center justify-center cursor-pointer active:scale-95 transition-transform">
        <button onclick="toggleMenu()" aria-label="Menú de usuario">
            <?php if (!empty($_SESSION["foto_perfil"])): ?>
              <img src="../uploads/<?= htmlspecialchars(basename($_SESSION["foto_perfil"]), ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil" class="w-full h-full object-cover">
            <?php else: ?>
              <span class="text-on-secondary-container text-2xl font-bold">
              <?= htmlspecialchars(strtoupper(substr($_SESSION["nombre"] ?? 'U', 0, 1) . substr($_SESSION["apellido"] ?? '', 0, 1))) ?>
              </span>
            <?php endif; ?>
        </button>
      </div>
      <nav id="menu" class="oculto absolute right-0 top-full mt-2 bg-surface rounded-lg shadow-lg p-2 min-w-[160px] z-50">
        <ul class="flex flex-col gap-1">
          <li><a href="views/profile.php" class="block px-3 py-1.5 hover:bg-surface-container-low rounded font-medium">Perfil</a></li>
          <li><a href="../config/procesarLogout.php" class="block px-3 py-1.5 hover:bg-error-container text-error rounded font-medium">Cerrar Sesión</a></li>
        </ul>
      </nav>
    </div>
  </div>
</header>
<main class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop pt-lg pb-xl">

  <!-- Título -->
  <div class="mb-lg animate-slide-up-fade">
    <h1 class="font-headline-lg-mobile text-headline-lg-mobile md:font-headline-lg md:text-headline-lg text-on-surface mb-2"><br>Centro de Control Operativo</h1>
    <p class="font-body-md text-body-md text-on-surface-variant">Vista rápida y acciones prioritarias del taller.</p>
  </div>

  <!-- KPI Cards -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-md mb-lg">

    <!-- Bicicletas en Taller -->
    <div onclick="navigateTo('views/cajetilla1.php')" class="cursor-pointer animate-slide-up-fade delay-100 bg-secondary text-on-secondary rounded-xl p-md shadow-sm hover:shadow-md hover:-translate-y-0.5 active:scale-95 transition-all duration-300 relative overflow-hidden">
      <div class="flex items-start justify-between mb-3">
        <p class="font-label-md text-label-md text-on-secondary/80">Mantenimientos del equipo</p>
        <span class="material-symbols-outlined text-on-secondary/60 text-[28px]">trending_up</span>
      </div>
      <h3 id="count-total" class="font-display-lg text-[40px] font-bold leading-none mb-3">0</h3>
      <div class="w-full bg-on-secondary/20 h-1.5 rounded-full overflow-hidden mb-2">
        <div id="bar-total" class="bg-on-secondary h-full w-[0%] transition-all duration-700 rounded-full"></div>
      </div>
      <p class="font-label-sm text-label-sm text-on-secondary/70">en toda la flota</p>
    </div>

    <!-- Entregas Programadas -->
    <div onclick="navigateTo('views/cajetilla2.php')" class="cursor-pointer animate-slide-up-fade delay-200 bg-surface-tint text-on-primary rounded-xl p-md shadow-sm hover:shadow-md hover:-translate-y-0.5 active:scale-95 transition-all duration-300 relative overflow-hidden">
      <div class="flex items-start justify-between mb-3">
        <p class="font-label-md text-label-md text-on-primary/80">Entregas Programadas</p>
        <span class="material-symbols-outlined text-on-primary/60 text-[28px]">checklist</span>
      </div>
      <h3 id="count-listo" class="font-display-lg text-[40px] font-bold leading-none mb-3">0</h3>
      <p class="font-label-sm text-label-sm text-on-primary/70 mb-2">Clientes a notificar:</p>
      <div id="avatares-listos" class="flex gap-1 flex-wrap min-h-[24px]"></div>
    </div>

    <!-- Alertas Críticas -->
    <div onclick="navigateTo('views/cajetilla3.php')" class="cursor-pointer animate-slide-up-fade delay-300 bg-error text-on-error rounded-xl p-md shadow-sm hover:shadow-md hover:-translate-y-0.5 active:scale-95 transition-all duration-300 relative overflow-hidden">
      <div class="flex items-start justify-between mb-3">
        <p class="font-label-md text-label-md text-on-error/80">Alertas Críticas</p>
        <span class="material-symbols-outlined text-on-error/60 text-[28px] animate-pulse">emergency_heat</span>
      </div>
      <h3 id="count-critico" class="font-display-lg text-[40px] font-bold leading-none mb-3">0</h3>
      <p class="font-label-sm text-label-sm text-on-error/80">Requieren acción inmediata.</p>
    </div>
  </div>

  <!-- Acciones Prioritarias + Acciones Rápidas -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-md mb-xl">

    <!-- Acciones Prioritarias -->
    <div class="lg:col-span-2 animate-slide-up-fade delay-400 bg-surface rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden">
      <div class="flex items-center justify-between px-md pt-md pb-sm border-b border-outline-variant/20">
        <h2 class="font-headline-md text-headline-md text-on-surface">Acciones Prioritarias</h2>
        <a href="views/maintenance.php" class="font-label-md text-label-md text-secondary hover:underline flex items-center gap-1">
          Ver todas <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
        </a>
      </div>
      <div id="acciones-prioritarias" class="divide-y divide-outline-variant/20">
        <p class="text-center text-on-surface-variant py-8 font-label-md">Cargando...</p>
      </div>
    </div>

    <!-- Acciones Rápidas -->
    <div class="animate-slide-up-fade delay-500 bg-surface rounded-xl border border-outline-variant/30 shadow-sm p-md flex flex-col gap-3">
      <h2 class="font-headline-md text-headline-md text-on-surface mb-1">Acciones Rápidas</h2>
      <button onclick="navigateTo('views/detail.php')" class="flex items-center gap-3 w-full bg-primary text-on-primary px-4 py-3 rounded-xl font-label-md text-label-md hover:bg-on-tertiary-fixed transition-colors active:scale-95">
        <span class="material-symbols-outlined text-[20px]">add_circle</span> Nueva Orden de Servicio
      </button>
      <button onclick="navigateTo('views/maintenance.php')" class="flex items-center gap-3 w-full bg-surface-container text-on-surface px-4 py-3 rounded-xl font-label-md text-label-md hover:bg-surface-container-high transition-colors active:scale-95">
        <span class="material-symbols-outlined text-[20px]">build_circle</span> Ver Mantenimientos
      </button>
      <button onclick="navigateTo('views/inventory.php')" class="flex items-center gap-3 w-full bg-surface-container text-on-surface px-4 py-3 rounded-xl font-label-md text-label-md hover:bg-surface-container-high transition-colors active:scale-95">
        <span class="material-symbols-outlined text-[20px]">inventory_2</span> Ir a Inventario
      </button>
      <button onclick="navigateTo('views/audit.php')" class="flex items-center gap-3 w-full bg-surface-container text-on-surface px-4 py-3 rounded-xl font-label-md text-label-md hover:bg-surface-container-high transition-colors active:scale-95">
        <span class="material-symbols-outlined text-[20px]">history</span> Ver Auditoría
      </button>
    </div>
  </div>

  <!-- Analytics -->
  <div class="animate-slide-up-fade delay-500">
    <p class="font-label-sm text-label-sm text-outline uppercase tracking-widest mb-md">Analytics &amp; Rendimiento del Taller</p>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-md">

      <!-- Gráfica 1: Línea — Entradas últimos 7 días -->
      <div class="bg-surface rounded-xl border border-outline-variant/30 shadow-sm p-md">
        <h3 class="font-label-md text-label-md text-on-surface-variant mb-sm">Tendencia de Entradas (Últimos 7 Días)</h3>
        <div class="relative h-48">
          <canvas id="chart-tendencia"></canvas>
        </div>
      </div>

      <!-- Gráfica 2: Dona — Mix de tipos -->
      <div class="bg-surface rounded-xl border border-outline-variant/30 shadow-sm p-md">
        <h3 class="font-label-md text-label-md text-on-surface-variant mb-sm">Mix de Tipos de Mantenimiento</h3>
        <div class="relative h-48">
          <canvas id="chart-mix"></canvas>
        </div>
      </div>

      <!-- Gráfica 3: Barras — Mantenimientos por mes -->
      <div class="bg-surface rounded-xl border border-outline-variant/30 shadow-sm p-md">
        <h3 class="font-label-md text-label-md text-on-surface-variant mb-sm">Mantenimientos por Mes</h3>
        <div class="relative h-48">
          <canvas id="chart-mensual"></canvas>
        </div>
      </div>

    </div>
  </div>

</main>

<!-- FAB -->
<button onclick="navigateTo('views/detail.php')" aria-label="Nuevo Mantenimiento" class="fixed bottom-[88px] md:bottom-8 right-4 md:right-8 w-14 h-14 bg-primary text-on-primary rounded-full shadow-lg flex items-center justify-center hover:scale-110 active:scale-95 transition-transform duration-200 z-50">
  <span class="material-symbols-outlined text-[24px]">add</span>
</button>

<!-- BottomNavBar (Mobile Only) -->
<nav class="md:hidden fixed bottom-0 left-0 w-full z-50 bg-surface shadow-lg rounded-t-xl">
  <div class="flex justify-around items-center px-4 pb-4 pt-2">
    <a href="index.php" class="flex flex-col items-center justify-center bg-secondary-container text-on-secondary-container rounded-full px-4 py-1 hover:-translate-y-1 transition-transform duration-200">
      <span class="material-symbols-outlined text-[24px] fill">home</span>
      <span class="font-label-sm text-label-sm mt-1">Inicio</span>
    </a>
    <a href="views/maintenance.php" class="flex flex-col items-center justify-center text-on-surface-variant px-4 py-1 hover:text-secondary hover:-translate-y-1 transition-all duration-200">
      <span class="material-symbols-outlined text-[24px]">build_circle</span>
      <span class="font-label-sm text-label-sm mt-1">Mantenimiento</span>
    </a>
    <a href="views/inventory.php" class="flex flex-col items-center justify-center text-on-surface-variant px-4 py-1 hover:text-secondary hover:-translate-y-1 transition-all duration-200">
      <span class="material-symbols-outlined text-[24px]">inventory_2</span>
      <span class="font-label-sm text-label-sm mt-1">Inventario</span>
    </a>
    <a href="views/audit.php" class="flex flex-col items-center justify-center text-on-surface-variant px-4 py-1 hover:text-secondary hover:-translate-y-1 transition-all duration-200">
      <span class="material-symbols-outlined text-[24px]">history</span>
      <span class="font-label-sm text-label-sm mt-1">Auditoría</span>
    </a>
  </div>
</nav>

<script src="assets/js/data.js"></script>
<script src="assets/js/components.js"></script>
<script src="assets/js/chart.umd.min.js"></script>
<script src="assets/js/sweetalert2@11.js"></script>

<script>
  // ─── Instancias de Chart.js (guardadas para destruir antes de redibujar) ───
  let chartTendencia = null;
  let chartMix       = null;
  let chartMensual   = null;

  const MESES = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];

  // Paleta coherente con el tema Tailwind del proyecto
  const COLOR_GREEN   = '#286b33';
  const COLOR_YELLOW  = '#f5a623';
  const COLOR_RED     = '#ba1a1a';
  const COLOR_BLUE    = '#546067';
  const COLOR_LIGHT   = '#eceeef';

  const app = {
    init() {
      fetchBackendOrders(() => this.render());
    },

    render() {
      const data   = getData();
      const orders = data.orders || [];

      this.renderKPIs(orders);
      this.renderAccionesPrioritarias(orders);
      this.renderChartTendencia(orders);
      this.renderChartMix(orders);
      this.renderChartMensual(orders);
    },

    // ── KPI Cards ────────────────────────────────────────────────
    renderKPIs(orders) {
      const total    = orders.length;
      const criticos = orders.filter(o => o.status === 'critico').length;
      const listos   = orders.filter(o => o.status === 'listo').length;

      document.getElementById('count-total').textContent   = total;
      document.getElementById('count-critico').textContent = criticos;
      document.getElementById('count-listo').textContent   = listos;

      // Barra de progreso total (siempre llena al 100 cuando hay datos)
      document.getElementById('bar-total').style.width = total > 0 ? '100%' : '0%';

      // Avatares de órdenes listas (clientes a notificar)
      const avatarBox = document.getElementById('avatares-listos');
      avatarBox.innerHTML = '';
      orders
        .filter(o => o.status === 'listo')
        .slice(0, 6)
        .forEach(o => {
          const span = document.createElement('span');
          span.className = 'w-6 h-6 rounded-full bg-on-primary/30 text-on-primary flex items-center justify-center font-label-sm text-[10px] font-bold';
          span.title = o.client || '?';
          span.textContent = initials(o.client);
          avatarBox.appendChild(span);
        });
    },

    // ── Acciones Prioritarias ─────────────────────────────────────
    renderAccionesPrioritarias(orders) {
      const box = document.getElementById('acciones-prioritarias');
      const criticos = orders.filter(o => o.status === 'critico');

      if (criticos.length === 0) {
        box.innerHTML = `
          <div class="flex flex-col items-center justify-center py-10 text-on-surface-variant gap-2">
            <span class="material-symbols-outlined text-[36px] text-secondary">check_circle</span>
            <p class="font-label-md">Sin alertas críticas. ¡Todo bajo control!</p>
          </div>`;
        return;
      }

      box.innerHTML = criticos.map((o, i) => `
        <div class="flex items-center gap-3 px-md py-3 hover:bg-surface-container-low transition-colors animate-slide-up-fade" style="animation-delay:${i * 80}ms">
          <span class="font-label-sm text-label-sm text-outline w-5 text-center">${i + 1}</span>
          <div class="flex-grow min-w-0">
            <p class="font-label-md text-label-md text-on-surface truncate">#${escapeHtml(o.id)} &mdash; ${escapeHtml(o.client)}</p>
            <p class="font-label-sm text-label-sm text-outline truncate">${escapeHtml(o.serviceType)} &bull; ${escapeHtml(o.diagnosis || '')}</p>
          </div>
          <div class="flex items-center gap-2 flex-shrink-0">
            <span class="font-label-sm text-label-sm px-2 py-0.5 bg-error-container text-on-error-container rounded-full flex items-center gap-1">
              <span class="material-symbols-outlined text-[13px]">warning</span> Crítico
            </span>
            <button onclick="navigateTo('views/detail.php?id=${encodeURIComponent(o.id)}')"
              class="font-label-sm text-label-sm px-3 py-1 bg-secondary text-on-secondary rounded-lg hover:bg-on-tertiary-fixed transition-colors active:scale-95">
              Resolver
            </button>
          </div>
        </div>
      `).join('');
    },

    // ── Gráfica 1: Línea — Entradas por día (últimos 7 días) ─────
    renderChartTendencia(orders) {
      const ctx = document.getElementById('chart-tendencia').getContext('2d');
      if (chartTendencia) chartTendencia.destroy();

      // Generar etiquetas de los últimos 7 días
      const labels = [];
      const counts = [];
      for (let i = 6; i >= 0; i--) {
        const d = new Date();
        d.setDate(d.getDate() - i);
        const key = d.toISOString().slice(0, 10); // YYYY-MM-DD
        labels.push(MESES[d.getMonth()] + ' ' + d.getDate());
        counts.push(orders.filter(o => (o.entryDate || '').slice(0, 10) === key).length);
      }

      chartTendencia = new Chart(ctx, {
        type: 'line',
        data: {
          labels,
          datasets: [{
            label: 'Ingresos',
            data: counts,
            borderColor: COLOR_GREEN,
            backgroundColor: COLOR_GREEN + '22',
            borderWidth: 2,
            pointBackgroundColor: COLOR_GREEN,
            pointRadius: 4,
            fill: true,
            tension: 0.4
          }]
        },
        options: {
          responsive: true, maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: {
            x: { grid: { display: false }, ticks: { font: { size: 11 } } },
            y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } }, grid: { color: '#eceeef' } }
          }
        }
      });
    },

    // ── Gráfica 2: Dona — Mix de tipos de servicio ───────────────
    renderChartMix(orders) {
      const ctx = document.getElementById('chart-mix').getContext('2d');
      if (chartMix) chartMix.destroy();

      // Agrupar por serviceType
      const conteo = {};
      orders.forEach(o => {
        const tipo = o.serviceType || 'Otro';
        conteo[tipo] = (conteo[tipo] || 0) + 1;
      });

      const labels = Object.keys(conteo);
      const values = Object.values(conteo);
      const palette = [COLOR_GREEN, COLOR_YELLOW, COLOR_RED, COLOR_BLUE, '#90d792', '#bfc8cc'];

      chartMix = new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels,
          datasets: [{
            data: values,
            backgroundColor: palette.slice(0, labels.length),
            borderWidth: 2,
            borderColor: '#f8fafb'
          }]
        },
        options: {
          responsive: true, maintainAspectRatio: false,
          cutout: '60%',
          plugins: {
            legend: {
              position: 'bottom',
              labels: { font: { size: 10 }, boxWidth: 10, padding: 8 }
            }
          }
        }
      });
    },

    // ── Gráfica 3: Barras — Mantenimientos por mes ───────────────
    renderChartMensual(orders) {
      const ctx = document.getElementById('chart-mensual').getContext('2d');
      if (chartMensual) chartMensual.destroy();

      // Contar por mes del año en curso
      const año = new Date().getFullYear();
      const porMes = Array(12).fill(0);
      orders.forEach(o => {
        if (!o.entryDate) return;
        const fecha = new Date(o.entryDate);
        if (fecha.getFullYear() === año) {
          porMes[fecha.getMonth()]++;
        }
      });

      // Mostrar solo hasta el mes actual
      const mesActual = new Date().getMonth();
      const labels = MESES.slice(0, mesActual + 1);
      const values = porMes.slice(0, mesActual + 1);

      chartMensual = new Chart(ctx, {
        type: 'bar',
        data: {
          labels,
          datasets: [{
            label: 'Mantenimientos',
            data: values,
            backgroundColor: values.map((v, i) =>
              i === mesActual ? COLOR_GREEN : COLOR_GREEN + '66'
            ),
            borderRadius: 6,
            borderSkipped: false
          }]
        },
        options: {
          responsive: true, maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: {
            x: { grid: { display: false }, ticks: { font: { size: 11 } } },
            y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } }, grid: { color: '#eceeef' } }
          }
        }
      });
    }
  };

  document.addEventListener('DOMContentLoaded', () => app.init());
</script>
</body>
</html>
