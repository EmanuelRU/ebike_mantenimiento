<?php
session_start();

if (!isset($_SESSION["id_usuarios"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es" class="<?= ($_SESSION['theme'] ?? 'light') === 'dark' ? 'dark' : '' ?>">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>EBike Mantenimiento - Panel de Mantenimiento</title>
  <link rel="stylesheet" href="../assets/css/output.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="../assets/css/styles.css"/>
</head>
<body class="text-on-background font-body-md antialiased selection:bg-secondary selection:text-on-secondary min-h-screen flex flex-col bg-surface">

<header class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-md shadow-sm px-margin-mobile py-sm flex justify-between items-center transition-all duration-300">
  <div class="flex items-center gap-3">
    <img id="ems-logo" src="<?= ($_SESSION['theme'] ?? 'light') === 'dark' ? '../assets/img/ems_dark.png' : '../assets/img/ems.png' ?>" alt="Logo EMS" class="h-8 w-auto" />
    <h1 class="font-headline-lg-mobile text-headline-lg-mobile font-bold text-secondary sm:hidden">EBike</h1>
  </div>
  <nav class="hidden md:flex items-center justify-end gap-6 w-full">
    <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="../index.php">
      <span class="material-symbols-outlined text-[20px]">home</span> Inicio
    </a>
    <?php if ($_SESSION["rol"] === "Administrador"): ?>
      <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="register.php">
        <span class="material-symbols-outlined text-[20px]">person_add</span> Registrar Técnico
      </a>
      <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="deactivate.php">
        <span class="material-symbols-outlined text-[20px]">no_accounts</span> Desactivar Técnico
      </a>
      <?php endif; ?>
    <a class="flex items-center gap-2 text-secondary scale-95 duration-150 px-3 py-2 rounded-lg font-label-md text-label-md bg-secondary-container/20" href="maintenance.php">
      <span class="material-symbols-outlined text-[20px] icon-fill">build_circle</span> Mantenimiento
    </a>
    <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="inventory.php">
      <span class="material-symbols-outlined text-[20px]">inventory_2</span> Inventario
    </a>
    <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md mr-5" href="audit.php">
      <span class="material-symbols-outlined text-[20px]">history</span> Auditoría
    </a>
  </nav>
  <div class="flex items-center gap-4">
    <div class="relative">
      <div id="divmenu"
          class="w-8 h-8 rounded-full overflow-hidden bg-surface-variant flex items-center justify-center cursor-pointer active:scale-95 transition-transform">
        <button onclick="toggleMenu()" aria-label="Menú de usuario">
            <?php if (!empty($_SESSION["foto_perfil"])): ?>
              <img src="../../uploads/<?= htmlspecialchars(basename($_SESSION["foto_perfil"]), ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil" class="w-full h-full object-cover">
            <?php else: ?>
              <span class="text-on-secondary-container text-2xl font-bold">
              <?= htmlspecialchars(strtoupper(substr($_SESSION["nombre"] ?? 'U', 0, 1) . substr($_SESSION["apellido"] ?? '', 0, 1))) ?>
              </span>
            <?php endif; ?>
        </button>
      </div>

      <nav id="menu" class="oculto absolute right-0 top-full mt-2 bg-surface rounded-lg shadow-lg p-2 min-w-[160px] z-50">
        <ul class="flex flex-col gap-1">
          <li><a href="profile.php" class="block px-3 py-1.5 hover:bg-surface-container-low rounded font-medium">Perfil</a></li>
          <li><a href="../../config/procesarLogout.php" class="block px-3 py-1.5 hover:bg-error-container text-error rounded font-medium">Cerrar Sesión</a></li>
        </ul>
      </nav>
    </div>
  </div>
</header>

  <main class="flex-grow max-w-[1280px] w-full mx-auto px-margin-mobile md:px-margin-desktop pt-[100px] pb-xl grid grid-cols-12 gap-gutter">
    <div class="col-span-12 mb-md animate-fade-in-up" style="animation-delay: 0.1s;">
      <h1 class="font-display-lg text-display-lg text-on-surface">Panel de Mantenimiento</h1>
      <p class="font-body-lg text-body-lg text-on-surface-variant mt-2 max-w-2xl">Resumen operativo de la flota. Monitorea el estado de salud, tareas en curso y alertas críticas en tiempo real.</p>
    </div>

    <!-- Bento Grid Summary Cards -->
    <div class="col-span-12 grid grid-cols-1 md:grid-cols-3 gap-gutter mb-lg">
      <div class="bg-surface-container-lowest border border-surface-variant rounded-xl p-[24px] shadow-sm hover:shadow-md hover:-translate-y-[2px] transition-all duration-300 animate-fade-in-up group cursor-pointer" style="animation-delay: 0.2s;" onclick="app.filterByStatus('listo')">
        <div class="flex justify-between items-start mb-6">
          <div class="w-12 h-12 rounded-full bg-secondary-container/30 flex items-center justify-center text-secondary group-hover:scale-110 transition-transform">
            <span class="material-symbols-outlined text-[28px]">verified</span>
          </div>
          <span id="badge-listo" class="bg-secondary/20 text-on-secondary-fixed-variant font-label-sm text-label-sm px-3 py-1 rounded-full uppercase tracking-wider">Saludable</span>
        </div>
        <div class="flex items-baseline gap-2">
          <h2 id="count-listado" class="font-display-lg text-display-lg text-on-surface">0</h2>
          <span class="font-label-md text-label-md text-secondary">Listas</span>
        </div>
        <p class="font-body-md text-body-md text-on-surface-variant mt-1">Unidades Operativas</p>
      </div>

      <div class="bg-surface-container-lowest border border-surface-variant rounded-xl p-[24px] shadow-sm hover:shadow-md hover:-translate-y-[2px] transition-all duration-300 animate-fade-in-up group cursor-pointer" style="animation-delay: 0.3s;" onclick="app.filterByStatus('en_proceso')">
        <div class="flex justify-between items-start mb-6">
          <div class="w-12 h-12 rounded-full bg-surface-variant/50 flex items-center justify-center text-on-surface-variant group-hover:rotate-45 transition-transform duration-500">
            <span class="material-symbols-outlined text-[28px]">handyman</span>
          </div>
          <span id="badge-en-proceso" class="bg-surface-variant text-on-surface-variant font-label-sm text-label-sm px-3 py-1 rounded-full uppercase tracking-wider">En Proceso</span>
        </div>
        <div class="flex items-baseline gap-2">
          <h2 id="count-en-proceso-card" class="font-display-lg text-display-lg text-on-surface">0</h2>
          <span class="font-label-md text-label-md text-outline">En taller</span>
        </div>
        <p class="font-body-md text-body-md text-on-surface-variant mt-1">En Proceso de Reparación</p>
      </div>

      <div class="bg-surface-container-lowest border border-error-container rounded-xl p-[24px] shadow-sm hover:shadow-md hover:-translate-y-[2px] transition-all duration-300 animate-fade-in-up relative overflow-hidden group cursor-pointer" style="animation-delay: 0.4s;" onclick="app.filterByStatus('critico')">
        <div class="absolute left-0 top-0 bottom-0 w-1 bg-error"></div>
        <div class="flex justify-between items-start mb-6">
          <div class="w-12 h-12 rounded-full bg-error-container/50 flex items-center justify-center text-error group-hover:animate-pulse">
            <span class="material-symbols-outlined text-[28px]">warning</span>
          </div>
          <span id="badge-critico" class="bg-error-container text-on-error-container font-label-sm text-label-sm px-3 py-1 rounded-full uppercase tracking-wider">Crítico</span>
        </div>
        <div class="flex items-baseline gap-2">
          <h2 id="count-critico-card" class="font-display-lg text-display-lg text-on-surface">0</h2>
          <span class="font-label-md text-label-md text-error">Urgente</span>
        </div>
        <p class="font-body-md text-body-md text-on-surface-variant mt-1">Reparación Inmediata</p>
      </div>
    </div>

    <!-- Detailed Table Section -->
    <div class="col-span-12 bg-surface-container-lowest border border-surface-variant rounded-xl p-[24px] shadow-sm animate-fade-in-up" style="animation-delay: 0.5s;">
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <h3 class="font-headline-md text-headline-md text-on-surface">Registro de Intervenciones</h3>
        <div class="flex items-center gap-4 w-full sm:w-auto">
          <div class="relative w-full sm:w-64">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
            <input id="search-input" name="search" oninput="app.handleSearch(this.value)" class="w-full pl-10 pr-4 py-2 rounded-lg border border-surface-variant focus:border-secondary focus:ring-2 focus:ring-secondary/20 bg-surface font-body-md text-body-md outline-none transition-all" placeholder="Buscar ID, modelo o servicio..." type="text"/>
          </div>
          <select id="status-filter" onchange="app.handleFilter(this.value)" class="w-full sm:w-48 pl-3 pr-8 py-2 rounded-lg border border-surface-variant bg-surface font-body-md text-body-md outline-none transition-all">
            <option value="all">Todos los estados</option>
            <option value="pendiente">Pendiente</option>
            <option value="en_proceso">En Proceso</option>
            <option value="listo">Listo</option>
            <option value="critico">Crítico</option>
          </select>
          <button onclick="navigateTo('detail.php')" class="bg-primary hover:bg-primary/90 text-on-primary font-label-md text-label-md px-6 py-2 rounded-lg transition-colors flex items-center gap-2 whitespace-nowrap">
            <span class="material-symbols-outlined text-[18px]">add</span> Nueva Orden
          </button>
        </div>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead class="border-b border-surface-variant bg-surface-bright">
            <tr>
              <th class="py-4 px-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Unidad</th>
              <th class="py-4 px-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Modelo</th>
              <th class="py-4 px-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Ingreso</th>
              <th class="py-4 px-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Estado Actual</th>
              <th class="py-4 px-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Actualizar Estado</th>
              <th class="py-4 px-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-right">Detalles</th>
            </tr>
          </thead>
          <tbody id="orders-table-body" class="divide-y divide-surface-variant/50">
          </tbody>
        </table>
      </div>
      <div class="flex justify-between items-center mt-6 pt-4 border-t border-surface-variant">
        <span id="page-info" class="font-label-md text-label-md text-on-surface-variant">Mostrando 0 de 0 registros</span>
        <div class="flex gap-2">
          <button onclick="app.prevPage()" id="btn-prev" class="px-3 py-1 border border-surface-variant rounded-lg text-outline hover:bg-surface-container-low transition-colors" disabled>Anterior</button>
          <button onclick="app.nextPage()" id="btn-next" class="px-3 py-1 border border-surface-variant rounded-lg text-on-surface hover:bg-surface-container-low transition-colors">Siguiente</button>
        </div>
      </div>
    </div>
  </main>

  <nav class="md:hidden fixed bottom-0 left-0 w-full z-50 bg-surface shadow-lg rounded-t-xl">
    <div class="flex justify-around items-center px-4 pb-4 pt-2">
      <a href="../index.php" class="flex flex-col items-center justify-center text-on-surface-variant px-4 py-1 hover:text-secondary transition-colors">
        <span class="material-symbols-outlined text-[24px]">home</span>
        <span class="font-label-sm text-label-sm mt-1">Inicio</span>
      </a>
      <a href="maintenance.php" class="flex flex-col items-center justify-center bg-secondary-container text-on-secondary-container rounded-full px-4 py-1">
        <span class="material-symbols-outlined text-[24px] fill">build_circle</span>
        <span class="font-label-sm text-label-sm mt-1">Mantenimiento</span>
      </a>
      <a href="inventory.php" class="flex flex-col items-center justify-center text-on-surface-variant px-4 py-1 hover:text-secondary transition-colors">
        <span class="material-symbols-outlined text-[24px]">inventory_2</span>
        <span class="font-label-sm text-label-sm mt-1">Inventario</span>
      </a>
      <a href="audit.php" class="flex flex-col items-center justify-center text-on-surface-variant px-4 py-1 hover:text-secondary transition-colors">
        <span class="material-symbols-outlined text-[24px]">history</span>
        <span class="font-label-sm text-label-sm mt-1">Auditoría</span>
      </a>
    </div>
  </nav>

  <script src="../assets/js/data.js"></script>
  <script src="../assets/js/components.js"></script>
  <script src="../assets/js/chart.umd.min.js"></script>
  <script src="../assets/js/sweetalert2@11.js"></script>

  <script>
    const app = {
      page: 1,
      pageSize: 10,
      filter: 'all',
      search: '',
      filteredOrders: [],

      init() {
        this.render();
      },

      getFilteredOrders() {
        const data = getData();
        let list = (data.orders || []).slice();
        if (this.filter !== 'all') {
          list = list.filter(o => o.status === this.filter);
        }
        if (this.search) {
          const q = this.search.toLowerCase();
          list = list.filter(o =>
            (o.id && o.id.toLowerCase().includes(q)) ||
            (o.client && o.client.toLowerCase().includes(q)) ||
            (o.model && o.model.toLowerCase().includes(q)) ||
            (o.serviceType && o.serviceType.toLowerCase().includes(q))
          );
        }
        return list;
      },

      render() {
        this.filteredOrders = this.getFilteredOrders();
        const total = this.filteredOrders.length;
        const totalPages = Math.max(1, Math.ceil(total / this.pageSize));
        if (this.page > totalPages) this.page = totalPages;
        const start = (this.page - 1) * this.pageSize;
        const pageItems = this.filteredOrders.slice(start, start + this.pageSize);

        const data = getData();
        const allOrders = data.orders || [];
        const enProceso = allOrders.filter(o => o.status === 'en_proceso').length;
        const listos = allOrders.filter(o => o.status === 'listo').length;
        const criticos = allOrders.filter(o => o.status === 'critico').length;

        document.getElementById('count-listado').textContent = listos;
        document.getElementById('count-en-proceso-card').textContent = enProceso;
        document.getElementById('count-critico-card').textContent = criticos;

        document.getElementById('page-info').textContent = total === 0
          ? 'Sin registros'
          : `Mostrando ${start + 1}-${Math.min(start + this.pageSize, total)} de ${total} registros`;
        document.getElementById('btn-prev').disabled = this.page <= 1;
        document.getElementById('btn-next').disabled = this.page >= totalPages;

        const tbody = document.getElementById('orders-table-body');
        tbody.innerHTML = '';
        if (pageItems.length === 0) {
          tbody.innerHTML = `<tr><td colspan="6" class="py-8 text-center text-on-surface-variant">No se encontraron órdenes.</td></tr>`;
          return;
        }

        pageItems.forEach((order) => {
          const tr = document.createElement('tr');
          tr.className = 'hover:bg-surface-container-low transition-colors duration-150 group';
          tr.innerHTML = `
            <td class="py-4 px-4">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-surface-variant flex items-center justify-center">
                  <span class="material-symbols-outlined text-[16px] text-on-surface-variant">electric_bike</span>
                </div>
                <span class="font-body-md text-body-md text-on-surface font-medium">#${escapeHtml(order.id)}</span>
              </div>
            </td>
            <td class="py-4 px-4 font-body-md text-body-md text-on-surface-variant">${escapeHtml(order.model || '-')}</td>
            <td class="py-4 px-4 font-body-md text-body-md text-on-surface-variant">${formatDate(order.entryDate)}</td>
            
            <!-- Estado Actual -->
            <td class="py-4 px-4">${getStatusBadge(order.status)}</td>
            
            <!-- Formulario Actualizar Estado -->
            <td class="py-4 px-4">
              <form action="../../controllers/MaintenanceController.php?action=actualizar_estado" method="POST" class="m-0">
                <input type="hidden" name="id_mantenimiento" value="${escapeHtml(order.id_manten || '')}">
                <select name="nuevo_estado" onchange="this.form.submit()" class="border border-surface-variant rounded-md px-2 py-1 text-sm bg-surface hover:border-outline focus:outline-none text-on-surface">
                    <option value="" disabled selected>Cambiar...</option>
                    <option value="pendiente" ${order.status === 'pendiente' ? 'selected' : ''}>Pendiente</option>
                    <option value="en_proceso" ${order.status === 'en_proceso' ? 'selected' : ''}>En Proceso</option>
                    <option value="listo" ${order.status === 'listo' ? 'selected' : ''}>Listo</option>
                    <option value="critico" ${order.status === 'critico' ? 'selected' : ''}>Crítico</option>
                </select>
              </form>
            </td>

            <td class="py-4 px-4 text-right">
              <button onclick="navigateTo('detail.php?id=${encodeURIComponent(order.id)}')" class="w-8 h-8 rounded-full hover:bg-surface-variant flex items-center justify-center text-outline group-hover:text-secondary transition-colors ml-auto" aria-label="Ver detalle">
                <span class="material-symbols-outlined">arrow_forward</span>
              </button>
            </td>
          `;
          tbody.appendChild(tr);
        });
      },

      handleSearch(val) {
        this.search = val;
        this.page = 1;
        this.render();
      },

      handleFilter(val) {
        this.filter = val;
        this.page = 1;
        this.render();
      },

      filterByStatus(status) {
        this.filter = status;
        document.getElementById('status-filter').value = status;
        this.page = 1;
        this.render();
      },

      prevPage() {
        if (this.page > 1) { this.page--; this.render(); }
      },

      nextPage() {
        const totalPages = Math.max(1, Math.ceil(this.filteredOrders.length / this.pageSize));
        if (this.page < totalPages) { this.page++; this.render(); }
      }
    };

    document.addEventListener('DOMContentLoaded', () => {
      fetchBackendOrders(() => app.init());
    });
  </script>
</body>
</html>