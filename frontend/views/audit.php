<?php
session_start();

if (!isset($_SESSION["id_usuarios"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Auditoría - EBike Mantenimiento</title>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Montserrat:wght@100..900&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="../assets/css/output.css"/>
  <link rel="stylesheet" href="../assets/css/styles.css"/>
</head>
<body class="bg-surface text-on-surface font-body-md antialiased min-h-screen flex flex-col">
<header class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-md shadow-sm px-margin-mobile py-sm flex justify-between items-center transition-all duration-300">
  <div class="flex items-center gap-3">
    <img src="../assets/img/ems.png" alt="Logo EMS" class="h-8 w-auto" />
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
    <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="maintenance.php">
      <span class="material-symbols-outlined text-[20px]">build_circle</span> Mantenimiento
    </a>
    <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="inventory.php">
      <span class="material-symbols-outlined text-[20px]">inventory_2</span> Inventario
    </a>
    <a class="flex items-center gap-2 text-secondary scale-95 duration-150 px-3 py-2 rounded-lg font-label-md text-label-md bg-secondary-container/20 mr-5" href="audit.php">
      <span class="material-symbols-outlined text-[20px] icon-fill">history</span> Auditoría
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

  <main class="flex-1 w-full max-w-4xl mx-auto pt-24 pb-32 px-margin-mobile md:px-margin-desktop">
    <div class="mb-lg">
      <div class="inline-flex items-center gap-2 mb-sm">
        <span class="material-symbols-outlined text-outline text-sm">directions_bike</span>
        <select id="order-select" onchange="app.loadOrder(this.value)" class="font-label-sm text-label-sm bg-surface-container text-on-surface-variant px-3 py-1.5 rounded-lg border border-outline-variant outline-none">
          <option value="">Seleccione una orden...</option>
        </select>
      </div>
      <h2 id="audit-title" class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mb-2">Auditoría de Reparación</h2>
      <p class="font-body-md text-body-md text-on-surface-variant">Historial detallado de cambios de estado para el vehículo eléctrico. Transparencia total en el proceso de mantenimiento.</p>
    </div>

    <div id="timeline-container" class="relative"></div>
  </main>

  <nav class="hidden md:flex items-center justify-end gap-6 w-full">
    <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="../index.php">
      <span class="material-symbols-outlined text-[20px]">home</span> Inicio
    </a>
    <?php if ($_SESSION["rol"] === "Administrador"): ?>
      <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="register.php">
        <span class="material-symbols-outlined text-[20px]">person_add</span> Registrar Tecnico
      </a>
      <?php endif; ?>
    <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="maintenance.php">
      <span class="material-symbols-outlined text-[20px] icon-fill">build_circle</span> Mantenimiento
    </a>
    <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="inventory.php">
      <span class="material-symbols-outlined text-[20px]">inventory_2</span> Inventario
    </a>
    <a class="flex items-center gap-2 text-secondary scale-95 duration-150 px-3 py-2 rounded-lg font-label-md text-label-md bg-secondary-container/20 mr-5" href="audit.php">
      <span class="material-symbols-outlined text-[20px]">history</span> Auditoría
    </a>
  </nav>

  <script src="../assets/js/data.js"></script>
  <script src="../assets/js/components.js"></script>
  <script src="../assets/js/chart.umd.min.js"></script>
  <script src="../assets/js/sweetalert2@11.js"></script>
  <script>
    const app = {
      selectedOrderId: null,

      init() {
        this.populateSelect();
        const urlParam = getQueryParam('orderId');
        if (urlParam) {
          const sel = document.getElementById('order-select');
          if (sel) sel.value = urlParam;
          this.loadOrder(urlParam);
        } else {
          // Si no hay parámetro, cargar la primera orden si existe
          const sel = document.getElementById('order-select');
          if (sel && sel.options.length > 1) {
            sel.selectedIndex = 1;
            this.loadOrder(sel.value);
          }
        }
      },

      populateSelect() {
        const data = getData();
        const sel = document.getElementById('order-select');
        sel.innerHTML = '<option value="">Seleccione una orden...</option>';
        (data.orders || []).forEach(o => {
          const opt = document.createElement('option');
          opt.value = o.id;
          opt.textContent = `${escapeHtml(o.id)} - ${escapeHtml(o.client || 'Cliente')} (${escapeHtml(o.model || 'EcoBike')})`;
          sel.appendChild(opt);
        });
      },

      async loadOrder(orderId) {
        this.selectedOrderId = orderId;
        const container = document.getElementById('timeline-container');
        if (!orderId) {
          container.innerHTML = '';
          return;
        }

        const numericId = String(orderId).replace(/\D/g, '');
        const order = getOrderById(orderId) || (getData().orders || []).find(o => 
          o.id === orderId || String(o.id_manten) === numericId
        );

        document.getElementById('audit-title').textContent = `Auditoría de Reparación - Orden #${escapeHtml(orderId)}`;
        container.innerHTML = '<p class="text-on-surface-variant py-4">Consultando historial en base de datos...</p>';
        
        let logs = [];
        try {
          const res = await fetch(`../../controllers/obtener_auditoria.php?id_manten=${numericId}`);
          if (res.ok) {
            const logsBD = await res.json();
            if (Array.isArray(logsBD) && logsBD.length > 0) {
              logs = logsBD.map(l => {
                let stAnterior = String(l.estado_anterior || 'sin_estado').toLowerCase().trim();
                if (stAnterior === 'crítico') stAnterior = 'critico';
                if (stAnterior === 'completado') stAnterior = 'listo';

                let stNuevo = String(l.estado_nuevo || 'pendiente').toLowerCase().trim();
                if (stNuevo === 'crítico') stNuevo = 'critico';
                if (stNuevo === 'completado') stNuevo = 'listo';

                const labelAnterior = stAnterior === 'sin_estado' ? 'Sin Estado' : (getStatusMeta(stAnterior).label || stAnterior.toUpperCase());
                const labelNuevo   = getStatusMeta(stNuevo).label || stNuevo.toUpperCase();

                return {
                  id: 'AUD-' + l.id_log,
                  orderId: orderId,
                  timestamp: l.fecha_hora,
                  user: l.usuario_nombre || 'Sistema',
                  fromStatus: stAnterior,
                  toStatus: stNuevo,
                  notes: `Cambio de estado: ${labelAnterior} → ${labelNuevo}`
                };
              });
              // Ordenar de más antiguo a más reciente (el SQL ya viene ASC, pero por si acaso)
              logs.sort((a, b) => new Date(a.timestamp) - new Date(b.timestamp));
            }
          } else {
            console.warn('obtener_auditoria devolvió status:', res.status);
          }
        } catch (err) {
          console.warn('No se pudo obtener logs de MySQL:', err);
        }

        // Si no hay log en auditoría pero la orden existe, mostrar al menos su estado actual de ingreso
        if (logs.length === 0 && order) {
          logs = [{
            id: 'AUD-INI',
            orderId: order.id,
            timestamp: order.entryDate || new Date().toISOString(),
            user: 'Recepción Taller',
            fromStatus: 'sin_estado',
            toStatus: order.status || 'pendiente',
            notes: order.diagnosis ? `Diagnóstico inicial: ${order.diagnosis}` : 'Ingreso registrado en el sistema.'
          }];
        }

        container.innerHTML = '';
        if (logs.length === 0) {
          container.innerHTML = '<p class="text-on-surface-variant py-4">Sin registros de auditoría para esta orden.</p>';
          return;
        }

        logs.forEach((log) => {
          const toMeta = getStatusMeta(log.toStatus);
          const div = document.createElement('div');
          div.className = 'timeline-item flex relative mb-md timeline-line';
          div.innerHTML = `
            <div class="timeline-node relative z-10 w-10 h-10 rounded-full bg-secondary-container border-4 border-surface flex items-center justify-center shrink-0 mt-2 shadow-sm">
              <span class="material-symbols-outlined text-on-secondary-container text-sm fill">${toMeta.icon}</span>
            </div>
            <div class="timeline-content ml-4 md:ml-gutter flex-1 bg-surface-container-lowest rounded-xl p-md border border-outline-variant/30 shadow-[0_2px_10px_rgba(0,0,0,0.02)] hover:-translate-y-0.5 hover:shadow-md transition-all duration-300">
              <div class="flex flex-col md:flex-row md:items-center justify-between mb-sm gap-2">
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-outline text-sm">schedule</span>
                  <span class="font-label-md text-label-md text-on-surface-variant">${formatDateTime(log.timestamp)}</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-outline text-sm">person</span>
                  <span class="font-label-md text-label-md text-on-surface font-medium">${escapeHtml(log.user || 'Sistema')}</span>
                </div>
              </div>
              <div class="bg-surface-container-low rounded-lg p-sm mt-3 flex flex-wrap items-center gap-3">
                ${getStatusBadge(log.fromStatus)}
                <span class="material-symbols-outlined text-outline text-sm">arrow_forward</span>
                ${getStatusBadge(log.toStatus)}
              </div>
              <p class="font-body-md text-body-md text-on-surface-variant mt-3 text-sm">${escapeHtml(log.notes || '')}</p>
            </div>
          `;
          container.appendChild(div);
        });
      }
    };

    document.addEventListener('DOMContentLoaded', () => {
      fetchBackendOrders(() => app.init());
    });
  </script>
</body>
</html>