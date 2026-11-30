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
  <title>Detalle - EBike Mantenimiento</title>
  <link rel="stylesheet" href="../assets/css/output.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="../assets/css/styles.css"/>
</head>
<body class="bg-surface text-on-surface font-body-md text-body-md antialiased min-h-screen flex flex-col pb-24 md:pb-0 pt-[72px]">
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
        <span class="material-symbols-outlined text-[20px]">person_add</span> Registrar Tecnico
      </a>
      <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="deactivate.php">
        <span class="material-symbols-outlined text-[20px]">no_accounts</span> Desactivar Tecnico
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

  <main class="flex-grow w-full max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop py-lg">
    <div class="mb-lg">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-md mb-md">
        <div>
          <div class="flex items-center gap-sm mb-xs">
            <span class="font-label-md text-label-md text-outline">ID Bicicleta / Orden:</span>
            <span id="order-id" class="font-label-sm text-label-sm bg-surface-container text-on-surface-variant px-2 py-1 rounded">#NUEVA</span>
          </div>
          <h2 class="font-display-lg text-display-lg text-primary">Detalle de Mantenimiento</h2>
        </div>
        <div class="flex items-center gap-sm">
          <a id="link-auditoria" href="#" class="hidden inline-flex items-center gap-1 text-xs font-medium px-2.5 py-1 rounded-md bg-secondary-container/30 text-secondary hover:bg-secondary-container/50 border border-secondary/20 transition-colors">
            <span class="material-symbols-outlined text-[16px]">history</span> Ver Auditoría
          </a>
          <span class="font-label-md text-label-md text-on-surface-variant">Estado:</span>
          <span id="current-status-badge" class="bg-[#fff3cd] text-[#856404] px-3 py-1 rounded-full font-label-md text-label-md flex items-center gap-xs shadow-sm">
            <span class="material-symbols-outlined text-[18px]">build</span> Pendiente
          </span>
        </div>
      </div>
      <p class="text-on-surface-variant max-w-2xl">Complete el diagnostico y seleccione los repuestos necesarios para registrar o actualizar el mantenimiento.</p>
    </div>

    <form action="../../controllers/MaintenanceController.php?action=guardar" method="POST" id="maintenance-form">
      <input type="hidden" name="id_mantenimiento" id="id_mantenimiento" value=""/>
      <input type="hidden" name="repuestos_json" id="repuestos_json" value="[]"/>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
        <div class="lg:col-span-8 flex flex-col gap-md">
          <div class="bg-on-primary rounded-xl p-md border border-outline-variant shadow-sm hover:shadow-md hover:-translate-y-[2px] transition-all duration-300 relative overflow-hidden group animate-fade-in-up delay-100">
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-secondary opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <h3 class="font-headline-md text-headline-md text-primary mb-md flex items-center gap-sm">
              <span class="material-symbols-outlined text-secondary">stethoscope</span> Diagnóstico Técnico
            </h3>
            <div class="space-y-md">
              <div>
                <label class="block font-label-md text-label-md text-on-surface-variant mb-xs" for="diagnostico">Detalles del problema reportado *</label>
                <textarea id="diagnostico" name="detalles_problema" required class="w-full bg-surface border border-outline-variant rounded-lg p-sm font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-shadow" placeholder="Describa los síntomas observados o el problema reportado..." rows="4"></textarea>
              </div>
              <div>
                <label class="block font-label-md text-label-md text-on-surface-variant mb-xs" for="tipo-mantenimiento">Tipo de Mantenimiento Recomendado *</label>
                <select id="tipo-mantenimiento" name="tipo_mantenimiento" required class="w-full bg-surface border border-outline-variant rounded-lg p-sm font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none appearance-none">
                  <option disabled selected value="">Seleccione un tipo...</option>
                  <option value="Preventivo Básico">Preventivo Básico</option>
                  <option value="Preventivo Completo">Preventivo Completo</option>
                  <option value="Correctivo Menor">Correctivo Menor</option>
                  <option value="Overhaul Completo">Overhaul Completo</option>
                  <option value="Revisión Sistema Eléctrico">Revisión Sistema Eléctrico</option>
                  <option value="Cambio Frenos">Cambio Frenos</option>
                  <option value="Lubricación Cadena">Lubricación Cadena</option>
                </select>
              </div>
              <div>
                <label class="block font-label-md text-label-md text-on-surface-variant mb-xs" for="cliente">Cliente / Responsable</label>
                <input id="cliente" name="cliente" type="text" class="w-full bg-surface border border-outline-variant rounded-lg p-sm font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-shadow" placeholder="Nombre del cliente o asignado"/>
              </div>
              <div>
                <label class="block font-label-md text-label-md text-on-surface-variant mb-xs" for="id_bicicleta">Bicicleta de la Flota *</label>
                <select id="id_bicicleta" name="id_bicicleta" required onchange="app.onBicicletaChange()" class="w-full bg-surface border border-outline-variant rounded-lg p-sm font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none">
                  <option value="" disabled selected>Cargando bicicletas de la flota...</option>
                </select>
                <input type="hidden" id="modelo" name="modelo" value=""/>
              </div>
              <div>
                <label class="block font-label-md text-label-md text-on-surface-variant mb-xs" for="horas">Horas Estimadas de Mano de Obra</label>
                <input id="horas" name="horas" type="number" step="0.5" min="0" class="w-full bg-surface border border-outline-variant rounded-lg p-sm font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-shadow" placeholder="0.0"/>
              </div>
            </div>
          </div>

          <div class="bg-on-primary rounded-xl p-md border border-outline-variant shadow-sm hover:shadow-md hover:-translate-y-[2px] transition-all duration-300 animate-fade-in-up delay-200">
            <div class="flex justify-between items-center mb-md">
              <h3 class="font-headline-md text-headline-md text-primary flex items-center gap-sm">
                <span class="material-symbols-outlined text-secondary">settings</span> Selección de Repuestos
              </h3>
              <button type="button" onclick="app.addPart()" class="flex items-center gap-xs font-label-md text-label-md text-secondary hover:text-on-secondary-container transition-colors">
                <span class="material-symbols-outlined text-[18px]">add</span> Añadir Repuesto
              </button>
            </div>
            <div id="parts-list" class="space-y-sm"></div>
          </div>
        </div>

        <div class="lg:col-span-4 flex flex-col gap-md">
          <div class="bg-on-primary rounded-xl p-md border border-outline-variant shadow-sm sticky top-[100px] animate-fade-in-up delay-300">
            <h3 class="font-headline-md text-headline-md text-primary mb-md border-b border-surface-variant pb-sm">Desglose de Costos</h3>
            <div class="space-y-sm mb-md">
              <div class="flex justify-between items-center text-on-surface-variant">
                <span class="font-body-md text-body-md">Repuestos (<span id="parts-count">0</span> items)</span>
                <span id="parts-total" class="font-body-md text-body-md font-medium">$0.00</span>
              </div>
              <div class="flex justify-between items-center text-on-surface-variant">
                <span class="font-body-md text-body-md">Mano de Obra (<span id="labor-hours">0</span> hrs)</span>
                <span id="labor-total" class="font-body-md text-body-md font-medium">$0.00</span>
              </div>
              <div class="flex justify-between items-center text-on-surface-variant pt-xs">
                <span class="font-body-md text-body-md">Impuestos (16%)</span>
                <span id="tax-total" class="font-body-md text-body-md font-medium">$0.00</span>
              </div>
            </div>
            <div class="border-t border-surface-variant pt-sm mb-lg">
              <div class="flex justify-between items-center text-primary">
                <span class="font-headline-md text-headline-md">Total Estimado</span>
                <span id="grand-total" class="font-headline-md text-headline-md text-secondary animate-value-pop">$0.00</span>
                <input type="hidden" name="costo" id="costo_input" value="0.00"/>
              </div>
            </div>
            <div class="space-y-sm">
              <button type="submit" id="btn-submit-mantenimiento"
                class="w-full bg-secondary text-on-secondary hover:bg-secondary-fixed hover:text-on-secondary transition-all duration-200 py-3 rounded-lg flex justify-center items-center gap-2 font-medium">
                <span class="material-symbols-outlined text-[20px]">save</span>
                <span id="btn-submit-text">Guardar Mantenimiento</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </form>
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
  <script src="../assets/js/sweetalert2@11.js"></script>
  <script>
    const app = {
      orderId: null,
      order: null,
      bicycles: [],
      laborRate: 30,

      async init() {
        this.orderId = getQueryParam('id');
        await this.loadBicycles();

        if (!this.orderId) {
          // Modo creación de nuevo mantenimiento
          this.order = {
            id: 'NUEVA',
            bikeId: 'EBK-' + String(Date.now()).slice(-4),
            client: '',
            model: '',
            entryDate: new Date().toISOString(),
            status: 'pendiente',
            serviceType: '',
            diagnosis: '',
            parts: [],
            laborHours: 0,
            notes: ''
          };
          this.loadForm();
          this.renderParts();
          this.renderCosts();
          return;
        }

        // Consultar el detalle completo directo a MySQL con sus repuestos asociados
        const numericId = String(this.orderId).replace(/\D/g, '');
        if (numericId) {
          try {
            const res = await fetch(`../../controllers/obtener_mantenimientos.php?id=${numericId}`);
            if (res.ok) {
              const dataBD = await res.json();
              let st = String(dataBD.estado || 'pendiente').toLowerCase();
              if (st === 'crítico') st = 'critico';
              if (st === 'completado') st = 'listo';

              const parts = (dataBD.repuestos || []).map(r => ({
                id: parseInt(r.id_repuesto, 10),
                id_repuesto: parseInt(r.id_repuesto, 10),
                name: r.nombre_rep,
                sku: r.sku,
                price: parseFloat(r.precio_unitario || 0),
                qty: parseInt(r.cantidad || 1, 10),
                total: parseFloat(r.subtotal || (r.precio_unitario * r.cantidad) || 0),
                selected: true
              }));

              const partsTotal = parts.reduce((s, p) => s + (p.price * (p.qty || 1)), 0);
              const costoTotal = parseFloat(dataBD.costo || 0);
              // Desglosar mano de obra a partir del total guardado (incluye IVA 16%)
              const subtotalSinIva = costoTotal > 0 ? (costoTotal / 1.16) : 0;
              const laborTotal = Math.max(0, subtotalSinIva - partsTotal);
              const laborHours = laborTotal > 0 ? (Math.round((laborTotal / this.laborRate) * 10) / 10) : 0;

              this.order = {
                id_manten: dataBD.id_manten,
                id: `BK-${dataBD.id_manten}`,
                bikeId: `EBK-${dataBD.id_bicicleta || dataBD.id_manten}`,
                id_bicicleta: dataBD.id_bicicleta,
                client: dataBD.cliente || 'Cliente General',
                model: dataBD.modelo || dataBD.modelo_bicicleta || '',
                entryDate: dataBD.fecha_ingreso || new Date().toISOString(),
                status: st,
                serviceType: dataBD.tipo_manten || 'Mantenimiento General',
                diagnosis: dataBD.diagnostico || '',
                cost: dataBD.costo || '0.00',
                parts: parts,
                laborHours: laborHours,
                notes: ''
              };
            }
          } catch (e) {
            console.warn("No se pudo cargar el detalle directo desde BD:", e);
          }
        }

        // Si no se pudo cargar de MySQL, buscar en appData.orders
        if (!this.order) {
          this.order = (appData.orders || []).find(o => 
            o.id === this.orderId || 
            String(o.id_manten) === this.orderId ||
            ('BK-' + o.id_manten) === this.orderId
          );
        }

        if (!this.order) {
          this.order = {
            id: this.orderId,
            bikeId: this.orderId,
            client: '',
            model: '',
            entryDate: new Date().toISOString(),
            status: 'pendiente',
            serviceType: '',
            diagnosis: '',
            parts: [],
            laborHours: 0,
            notes: ''
          };
        }

        this.loadForm();
        this.renderParts();
        this.renderCosts();
      },

      async loadBicycles() {
        try {
          const res = await fetch('../../controllers/obtener_bicicletas.php');
          if (res.ok) {
            this.bicycles = await res.json();
            const select = document.getElementById('id_bicicleta');
            select.innerHTML = '<option value="" disabled selected>Seleccione una bicicleta...</option>';
            this.bicycles.forEach(b => {
              const opt = document.createElement('option');
              opt.value = b.id_bicicleta;
              opt.dataset.modelo = b.modelo;
              opt.textContent = `${b.modelo} (QR: ${b.codigo_qr} | Serie: ${b.num_serie}) - ${b.estado}`;
              select.appendChild(opt);
            });
          }
        } catch (err) {
          console.warn('No se pudo cargar la lista de bicicletas:', err);
        }
      },

      onBicicletaChange() {
        const select = document.getElementById('id_bicicleta');
        const selectedOpt = select.options[select.selectedIndex];
        if (selectedOpt && selectedOpt.dataset.modelo) {
          document.getElementById('modelo').value = selectedOpt.dataset.modelo;
        }
      },

      loadForm() {
        const isEdit = this.order.id_manten || (this.order.id && this.order.id !== 'NUEVA');
        const inputIdManten = document.getElementById('id_mantenimiento');
        const btnText = document.getElementById('btn-submit-text');

        const linkAudit = document.getElementById('link-auditoria');
        if (isEdit) {
          const numericId = this.order.id_manten || String(this.order.id).replace(/\D/g, '');
          inputIdManten.value = numericId;
          btnText.textContent = 'Actualizar Mantenimiento';
          if (linkAudit) {
            linkAudit.href = `audit.php?orderId=BK-${numericId}`;
            linkAudit.classList.remove('hidden');
          }
        } else {
          inputIdManten.value = '';
          btnText.textContent = 'Guardar Mantenimiento';
          if (linkAudit) {
            linkAudit.classList.add('hidden');
          }
        }

        document.getElementById('order-id').textContent = '#' + escapeHtml(this.order.bikeId || this.order.id);
        document.getElementById('diagnostico').value = this.order.diagnosis || '';
        document.getElementById('tipo-mantenimiento').value = this.order.serviceType || '';
        document.getElementById('cliente').value = this.order.client || '';
        document.getElementById('modelo').value = this.order.model || '';
        document.getElementById('horas').value = this.order.laborHours || 0;

        // Seleccionar bicicleta si ya tiene una asignada
        if (this.order.id_bicicleta) {
          document.getElementById('id_bicicleta').value = this.order.id_bicicleta;
          this.onBicicletaChange();
        } else if (this.order.model) {
          // Intentar coincidir por modelo
          const select = document.getElementById('id_bicicleta');
          for (let i = 0; i < select.options.length; i++) {
            if (select.options[i].dataset.modelo === this.order.model) {
              select.selectedIndex = i;
              this.onBicicletaChange();
              break;
            }
          }
        }

        this.updateStatusBadge();
      },

      updateStatusBadge() {
        const badge = document.getElementById('current-status-badge');
        const meta = getStatusMeta(this.order.status);
        const colorMap = {
          'outline': 'bg-surface-container-low text-on-surface-variant border border-outline-variant',
          'surface': 'bg-surface-container text-on-surface-variant border border-outline-variant/30',
          'surface-tint': 'bg-surface-tint/10 text-on-surface-variant border border-surface-tint/30',
          'primary-fixed': 'bg-primary-fixed text-on-primary-fixed-variant border border-primary-fixed',
          'secondary-container': 'bg-secondary-container text-on-secondary-container border border-secondary-container',
          'error-container': 'bg-error-container text-on-error-container border border-error-container'
        };
        badge.className = `px-3 py-1 rounded-full font-label-md text-label-md flex items-center gap-xs shadow-sm ${colorMap[meta.color] || colorMap.outline}`;
        badge.innerHTML = `<span class="material-symbols-outlined text-[18px]">${meta.icon}</span> ${escapeHtml(meta.label)}`;
      },

      renderParts() {
        const container = document.getElementById('parts-list');
        container.innerHTML = '';
        const parts = this.order.parts || [];
        if (parts.length === 0) {
          container.innerHTML = '<p class="text-on-surface-variant text-sm">Sin repuestos seleccionados.</p>';
        } else {
          parts.forEach((part, idx) => {
            const qty = part.qty || 1;
            const subtotal = Number(part.price || 0) * qty;
            const div = document.createElement('div');
            div.className = 'flex items-center justify-between p-sm border border-surface-variant rounded-lg hover:bg-surface-container-lowest transition-colors';
            div.innerHTML = `
              <div class="flex items-center gap-sm">
                <input ${part.selected ? 'checked' : ''} onchange="app.togglePart(${idx})" class="w-5 h-5 rounded border-outline-variant text-secondary focus:ring-secondary transition-transform duration-200 hover:scale-110 active:scale-75" type="checkbox"/>
                <div>
                  <p class="font-label-md text-label-md text-on-surface font-medium">${escapeHtml(part.name)}${qty > 1 ? ` (x${qty})` : ''}</p>
                  <p class="font-label-sm text-label-sm text-outline">SKU: ${escapeHtml(part.sku || '-')}</p>
                </div>
              </div>
              <div class="flex items-center gap-md">
                <span class="font-body-md text-body-md text-on-surface font-semibold">${formatCurrency(subtotal)}</span>
                <button type="button" onclick="app.removePart(${idx})" class="text-outline hover:text-error transition-colors" aria-label="Eliminar repuesto">
                  <span class="material-symbols-outlined text-[20px]">delete</span>
                </button>
              </div>
            `;
            container.appendChild(div);
          });
        }
        document.getElementById('parts-count').textContent = parts.filter(p => p.selected).length;
        this.renderCosts();
      },

      renderCosts() {
        const parts = (this.order.parts || []).filter(p => p.selected);
        const partsTotal = parts.reduce((s, p) => s + (Number(p.price || 0) * (p.qty || 1)), 0);
        const hours = Number(document.getElementById('horas').value) || 0;
        const laborTotal = hours * this.laborRate;
        const tax = (partsTotal + laborTotal) * 0.16;
        const grand = partsTotal + laborTotal + tax;

        document.getElementById('parts-total').textContent = formatCurrency(partsTotal);
        document.getElementById('labor-hours').textContent = hours;
        document.getElementById('labor-total').textContent = formatCurrency(laborTotal);
        document.getElementById('tax-total').textContent = formatCurrency(tax);
        document.getElementById('grand-total').textContent = formatCurrency(grand);

        const inputCosto = document.getElementById('costo_input');
        if (inputCosto) {
          inputCosto.value = grand.toFixed(2); 
        }

        // Sincronizar repuestos serializados para el envío POST
        const partsToSubmit = parts.map(p => ({
          id_repuesto: p.id_repuesto || p.id,
          sku: p.sku,
          cantidad: p.qty || 1,
          precio_unitario: Number(p.price || 0)
        }));
        document.getElementById('repuestos_json').value = JSON.stringify(partsToSubmit);
      },

      togglePart(idx) {
        if (this.order.parts && this.order.parts[idx]) {
          this.order.parts[idx].selected = !this.order.parts[idx].selected;
          this.renderParts();
        }
      },

      removePart(idx) {
        if (this.order.parts) {
          this.order.parts.splice(idx, 1);
          this.renderParts();
        }
      },

      async addPart() {
        const inventory = (appData.inventory || []).filter(item => Number(item.stock || 0) > 0);
        if (inventory.length === 0) {
          Swal.fire({
            icon: 'warning',
            title: 'Sin inventario disponible',
            text: 'No hay repuestos registrados con stock disponible en este momento.'
          });
          return;
        }

        const options = {};
        inventory.forEach(i => {
          const id = i.id_repuesto || i.id;
          options[id] = `${i.name} (${i.sku || 'S/N'}) - $${Number(i.price).toFixed(2)} [Stock: ${i.stock}]`;
        });

        const { value: selectedId } = await Swal.fire({
          title: 'Seleccionar Repuesto',
          text: 'Elija el repuesto del catálogo de inventario:',
          input: 'select',
          inputOptions: options,
          inputPlaceholder: 'Seleccione un repuesto...',
          showCancelButton: true,
          confirmButtonText: 'Añadir',
          cancelButtonText: 'Cancelar',
          confirmButtonColor: '#286b33'
        });

        if (selectedId) {
          const item = inventory.find(i => String(i.id_repuesto || i.id) === String(selectedId));
          if (item) {
            if (!Array.isArray(this.order.parts)) {
              this.order.parts = [];
            }
            this.order.parts.push({
              id_repuesto: item.id_repuesto || item.id,
              sku: item.sku,
              name: item.name,
              price: item.price,
              selected: true
            });
            this.renderParts();
          }
        }
      }
    };

    document.getElementById('horas').addEventListener('input', () => app.renderCosts());

    document.addEventListener('DOMContentLoaded', () => {
      fetchBackendInventory(() => {
        fetchBackendOrders(() => app.init());
      });
    });
  </script>
</body>
</html>