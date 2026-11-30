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
  <title>EBike Mantenimiento - Inventario de Repuestos</title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="../assets/css/styles.css"/>
  <style>
    html.dark header {
      background-color: rgba(13, 19, 22, 0.88);
      border-bottom: 1px solid #3a454b;
    }
    html.dark nav a.text-secondary.bg-secondary-container\/20 {
      background-color: rgba(40, 107, 51, 0.24);
      color: #8ce097;
    }
    html.dark header > nav a:hover {
      background-color: #1f2b31;
      color: #e3e7e9;
    }
    html.dark nav.md\:flex a:hover {
      background-color: #1f2b31;
      color: #e3e7e9;
    }
    html.dark #menu {
      background-color: #161f24;
      border: 1px solid #3a454b;
    }
    html.dark #menu a {
      color: #e3e7e9;
    }
    html.dark #menu a:hover {
      background-color: #1f2b31;
      color: #e3e7e9;
    }
    html.dark #menu a.text-error {
      color: #ffb4ab;
    }
    html.dark #menu a.text-error:hover {
      background-color: #4a1515;
      color: #ffb4ab;
    }
    html.dark main h2,
    html.dark main h3,
    html.dark main .text-primary,
    html.dark #modal-nuevo h3 {
      color: #e3e7e9;
    }
    html.dark main p,
    html.dark main .text-on-surface-variant,
    html.dark main .text-outline,
    html.dark #modal-nuevo label,
    html.dark #modal-nuevo .text-outline {
      color: #b4bec3;
    }
    html.dark #modal-nuevo .border-surface-variant {
      border-color: #2c373d;
    }
    html.dark #search-input {
      background-color: #161f24;
      color: #e3e7e9;
      border-color: #3a454b;
    }
    html.dark #search-input::placeholder {
      color: #8b969c;
    }
    html.dark main button.bg-primary {
      background-color: #263840;
      color: #e3e7e9;
    }
    html.dark #inventory-grid article {
      background-color: #161f24;
      border-color: #2c373d;
    }
    html.dark #inventory-grid article .bg-surface-container-low {
      background-color: #1f2b31;
    }
    html.dark #inventory-grid article img.mix-blend-multiply {
      mix-blend-mode: normal;
      opacity: 1;
    }
    html.dark #inventory-grid article .border-outline-variant\/30 {
      border-color: rgba(169, 179, 184, 0.2);
    }
    html.dark #modal-nuevo > div {
      background-color: #161f24;
      border-color: #3a454b;
      color: #e3e7e9;
    }
    html.dark #modal-nuevo input,
    html.dark #modal-nuevo select {
      background-color: #0d1316;
      color: #e3e7e9;
      border-color: #3a454b;
    }
    html.dark nav.md\:hidden {
      background-color: #161f24;
      border-top: 1px solid #3a454b;
    }
  </style>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "on-tertiary-fixed": "#141d20", "secondary-container": "#abf4ac", "primary-fixed": "#d7e4ec",
            "outline": "#73787a", "on-primary-fixed-variant": "#3c494f", "surface-dim": "#d8dadb",
            "secondary-fixed-dim": "#90d792", "surface-container": "#eceeef", "on-primary": "#ffffff",
            "on-surface-variant": "#43474a", "error-container": "#ffdad6", "surface-container-highest": "#e1e3e4",
            "on-primary-fixed": "#111d23", "tertiary": "#151d20", "on-secondary-container": "#2e7238",
            "primary-container": "#263238", "on-tertiary-fixed-variant": "#3f484c", "inverse-on-surface": "#eff1f2",
            "secondary": "#286b33", "on-error-container": "#93000a", "on-background": "#191c1d",
            "surface-variant": "#e1e3e4", "on-secondary": "#ffffff", "on-surface": "#191c1d", "error": "#ba1a1a",
            "secondary-fixed": "#abf4ac", "primary-fixed-dim": "#bbc8d0", "surface-tint": "#546067",
            "inverse-primary": "#bbc8d0", "tertiary-fixed": "#dbe4e8", "inverse-surface": "#2e3132",
            "on-tertiary-container": "#919a9e", "on-error": "#ffffff", "surface-container-lowest": "#ffffff",
            "on-secondary-fixed": "#002107", "surface-container-high": "#e6e8e9", "surface-bright": "#f8fafb",
            "tertiary-fixed-dim": "#bfc8cc", "on-primary-container": "#8d9aa1", "tertiary-container": "#293235",
            "outline-variant": "#c3c7ca", "primary": "#111d23", "on-tertiary": "#ffffff",
            "surface-container-low": "#f2f4f5", "surface": "#f8fafb", "background": "#f8fafb",
            "on-secondary-fixed-variant": "#07521d"
          },
          borderRadius: { DEFAULT: "0.125rem", lg: "0.25rem", xl: "0.5rem", full: "0.75rem" },
          spacing: { gutter: "24px", md: "24px", "margin-desktop": "64px", sm: "12px", lg: "48px", xs: "4px", base: "8px", "margin-mobile": "16px", xl: "80px" },
          fontFamily: {
            "label-sm": ["Inter"], "headline-lg": ["Montserrat"], "body-md": ["Inter"], "body-lg": ["Inter"],
            "label-md": ["Inter"], "headline-lg-mobile": ["Montserrat"], "display-lg": ["Montserrat"], "headline-md": ["Montserrat"]
          },
          fontSize: {
            "label-sm": ["12px", { lineHeight: "16px", fontWeight: "600" }],
            "headline-lg": ["32px", { lineHeight: "40px", fontWeight: "600" }],
            "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }],
            "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
            "label-md": ["14px", { lineHeight: "20px", letterSpacing: "0.01em", fontWeight: "500" }],
            "headline-lg-mobile": ["24px", { lineHeight: "32px", fontWeight: "600" }],
            "display-lg": ["48px", { lineHeight: "56px", letterSpacing: "-0.02em", fontWeight: "700" }],
            "headline-md": ["24px", { lineHeight: "32px", fontWeight: "600" }]
          }
        }
      }
    }
  </script>
</head>
<body class="bg-background text-on-background font-body-md antialiased min-h-screen flex flex-col">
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
      <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="maintenance.php">
        <span class="material-symbols-outlined text-[20px]">build_circle</span> Mantenimiento
      </a>
      <a class="flex items-center gap-2 text-secondary scale-95 duration-150 px-3 py-2 rounded-lg font-label-md text-label-md bg-secondary-container/20" href="inventory.php">
        <span class="material-symbols-outlined text-[20px] icon-fill">inventory_2</span> Inventario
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

  <main class="flex-grow pt-[88px] pb-[100px] md:pb-lg px-margin-mobile md:px-margin-desktop max-w-[1280px] w-full mx-auto">
    <section class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-lg">
      <div>
        <h2 class="font-headline-lg text-headline-lg text-primary">Gestión de Inventario</h2>
        <p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-2xl">Supervisa el stock de repuestos, gestiona alertas de bajo nivel y actualiza precios para garantizar operaciones de mantenimiento fluidas.</p>
      </div>
      <div class="flex w-full md:w-auto gap-4">
        <div class="relative w-full md:w-64">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline-variant">search</span>
          <input id="search-input" oninput="app.handleSearch(this.value)" class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest focus:ring-[3px] focus:ring-secondary/40 focus:border-secondary outline-none transition-all duration-300 font-body-md text-body-md text-primary placeholder-on-surface-variant/50 shadow-sm" placeholder="Buscar repuesto..." type="text"/>
        </div>
        <button onclick="app.openModal()" class="bg-primary text-on-primary px-6 py-2.5 rounded-lg font-label-md text-label-md flex items-center gap-2 hover:bg-on-tertiary-fixed transition-colors flex-shrink-0 shadow-sm">
          <span class="material-symbols-outlined text-sm">add</span> Nuevo
        </button>
      </div>
    </section>

    <div id="inventory-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-gutter"></div>
  </main>

  <!-- Modal para Agregar Nuevo Repuesto -->
  <div id="modal-nuevo" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/50 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-2xl max-w-lg w-full p-6 animate-slide-up-fade relative max-h-[90vh] overflow-y-auto">
      <div class="flex justify-between items-center pb-4 border-b border-surface-variant mb-4">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-secondary text-2xl">add_box</span>
          <h3 class="font-headline-md text-xl font-bold text-primary">Nuevo Repuesto / Artículo</h3>
        </div>
        <button type="button" onclick="app.closeModal()" class="text-outline hover:text-primary p-1 rounded-full hover:bg-surface-container-low transition-colors" aria-label="Cerrar">
          <span class="material-symbols-outlined text-2xl">close</span>
        </button>
      </div>

      <form id="form-nuevo-repuesto" action="../../controllers/InventoryController.php?action=guardar" method="POST" onsubmit="return app.handleSubmit(event)">
        <div class="space-y-4">
          <div>
            <label class="block font-label-md text-label-md text-on-surface mb-1" for="nombre_rep">Nombre del Repuesto *</label>
            <input type="text" id="nombre_rep" name="nombre_rep" required placeholder="Ej: Pastillas de Freno Cerámicas" class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-shadow"/>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-label-md text-label-md text-on-surface mb-1" for="sku">Código / SKU *</label>
              <input type="text" id="sku" name="sku" required placeholder="Ej: BRK-005" class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-shadow uppercase"/>
            </div>

            <div>
              <label class="block font-label-md text-label-md text-on-surface mb-1" for="categoria">Categoría</label>
              <select id="categoria" name="categoria" class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-shadow">
                <option value="Frenado">Frenado</option>
                <option value="Transmisión">Transmisión</option>
                <option value="Tracción">Tracción</option>
                <option value="Energía">Energía</option>
                <option value="Electrónica">Electrónica</option>
                <option value="Ruedas">Ruedas</option>
                <option value="General" selected>General</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-label-md text-label-md text-on-surface mb-1" for="cantidad_disponible">Stock Inicial *</label>
              <input type="number" id="cantidad_disponible" name="cantidad_disponible" min="0" value="10" required class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-shadow"/>
            </div>

            <div>
              <label class="block font-label-md text-label-md text-on-surface mb-1" for="stock_minimo">Stock Mínimo (Alerta)</label>
              <input type="number" id="stock_minimo" name="stock_minimo" min="1" value="5" class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-shadow"/>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-label-md text-label-md text-on-surface mb-1" for="precio_actual">Precio Venta ($) *</label>
              <input type="number" step="0.01" min="0" id="precio_actual" name="precio_actual" required placeholder="0.00" class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-shadow"/>
            </div>

            <div>
              <label class="block font-label-md text-label-md text-on-surface mb-1" for="costo_repuestos">Costo Compra ($)</label>
              <input type="number" step="0.01" min="0" id="costo_repuestos" name="costo_repuestos" placeholder="0.00" class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-shadow"/>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-label-md text-label-md text-on-surface mb-1" for="proveedor">Proveedor</label>
              <input type="text" id="proveedor" name="proveedor" placeholder="Ej: Shimano, BatteryCo" class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-shadow"/>
            </div>

            <div>
              <label class="block font-label-md text-label-md text-on-surface mb-1" for="costo_mano_obra">Mano de Obra ($)</label>
              <input type="number" step="0.01" min="0" id="costo_mano_obra" name="costo_mano_obra" value="0.00" class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-shadow"/>
            </div>
          </div>

          <div>
            <label class="block font-label-md text-label-md text-on-surface mb-1" for="imagen">URL de Imagen (Opcional)</label>
            <input type="url" id="imagen" name="imagen" placeholder="https://ejemplo.com/repuesto.jpg" class="w-full bg-surface border border-outline-variant rounded-lg p-2.5 font-body-md text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-shadow text-sm"/>
            <span class="text-xs text-outline block mt-1">Si la dejas vacía, se asignará automáticamente una imagen correspondiente a su categoría.</span>
          </div>
        </div>

        <div class="flex justify-end items-center gap-3 mt-6 pt-4 border-t border-surface-variant">
          <button type="button" onclick="app.closeModal()" class="px-4 py-2 border border-outline-variant rounded-lg text-outline hover:bg-surface-container-low transition-colors font-label-md text-sm">
            Cancelar
          </button>
          <button type="submit" id="btn-guardar-repuesto" class="px-6 py-2 bg-secondary text-on-secondary hover:bg-secondary-fixed hover:text-on-secondary rounded-lg transition-colors font-label-md text-sm font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">save</span> Guardar en Base de Datos
          </button>
        </div>
      </form>
    </div>
  </div>

  <nav class="md:hidden fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-4 pb-4 pt-2 bg-surface shadow-[0_-4px_20px_-4px_rgba(0,0,0,0.1)] rounded-t-xl transition-transform duration-300">
    <a href="../index.php" class="flex flex-col items-center justify-center text-on-surface-variant px-4 py-1 hover:text-secondary transition-colors group">
      <span class="material-symbols-outlined mb-1 group-hover:scale-110 transition-transform">home</span>
      <span class="font-label-sm text-label-sm">Inicio</span>
    </a>
    <a href="maintenance.php" class="flex flex-col items-center justify-center text-on-surface-variant px-4 py-1 hover:text-secondary transition-colors group">
      <span class="material-symbols-outlined mb-1 group-hover:scale-110 transition-transform">build_circle</span>
      <span class="font-label-sm text-label-sm">Mantenimiento</span>
    </a>
    <a href="inventory.php" class="flex flex-col items-center justify-center bg-secondary-container text-on-secondary-container rounded-full px-5 py-1.5 scale-90 transition-transform duration-200">
      <span class="material-symbols-outlined mb-0.5 icon-fill">inventory_2</span>
      <span class="font-label-sm text-[11px] font-bold">Inventario</span>
    </a>
    <a href="audit.php" class="flex flex-col items-center justify-center text-on-surface-variant px-4 py-1 hover:text-secondary transition-colors group">
      <span class="material-symbols-outlined mb-1 group-hover:scale-110 transition-transform">history</span>
      <span class="font-label-sm text-label-sm">Auditoría</span>
    </a>
  </nav>
  <div class="h-16 md:hidden"></div>

  <script src="../assets/js/data.js"></script>
  <script src="../assets/js/components.js"></script>
  <script src="../assets/js/chart.umd.min.js"></script>
  <script src="../assets/js/sweetalert2@11.js"></script>
  <script>
    const app = {
      search: '',

      init() {
        this.render();
      },

      handleSearch(val) {
        this.search = val;
        this.render();
      },

      render() {
        const data = getData();
        const grid = document.getElementById('inventory-grid');
        grid.innerHTML = '';
        let list = data.inventory || [];
        if (this.search) {
          const q = this.search.toLowerCase();
          list = list.filter(i => 
            (i.name && i.name.toLowerCase().includes(q)) || 
            (i.sku && i.sku.toLowerCase().includes(q)) || 
            (i.category && i.category.toLowerCase().includes(q))
          );
        }

        if (list.length === 0) {
          grid.innerHTML = '<div class="col-span-full py-12 text-center text-on-surface-variant">No se encontraron repuestos registrados.</div>';
          return;
        }

        list.forEach((item, idx) => {
          const article = document.createElement('article');
          article.className = `bg-surface-container-lowest rounded-xl p-md border border-outline-variant shadow-[0_4px_20px_-4px_rgba(0,0,0,0.04)] hover:-translate-y-[2px] hover:shadow-lg transition-all duration-300 flex flex-col group relative overflow-hidden animate-slide-up-fade`;
          article.style.animationDelay = `${(idx + 1) * 80}ms`;
          article.innerHTML = `
            <div class="absolute top-0 left-0 w-full h-1 ${item.stock === 0 ? 'bg-error' : item.stock <= item.minStock ? 'bg-surface-tint' : 'bg-secondary opacity-0 group-hover:opacity-100'} transition-opacity"></div>
            <div class="w-full h-40 rounded-lg bg-surface-container-low mb-4 overflow-hidden relative">
              <img class="w-full h-full object-cover mix-blend-multiply opacity-90 group-hover:scale-105 transition-transform duration-500" src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}"/>
              <div class="absolute top-3 right-3 ${item.stock === 0 ? 'bg-error-container text-on-error-container' : item.stock <= item.minStock ? 'bg-surface-tint/20 text-on-surface border border-surface-tint/30 animate-subtle-pulse' : 'bg-secondary-container text-on-secondary-container'} px-3 py-1 rounded-full font-label-sm text-label-sm flex items-center gap-1 shadow-sm backdrop-blur-sm bg-opacity-90">
                ${item.stock === 0 ? '<span class="material-symbols-outlined text-[14px]">error</span> Agotado' : item.stock <= item.minStock ? '<span class="material-symbols-outlined text-[14px]">warning</span> Stock: ' + item.stock + ' (Bajo)' : '<span class="w-2 h-2 rounded-full bg-secondary"></span> Stock: ' + item.stock}
              </div>
            </div>
            <div class="flex-grow">
              <p class="font-label-sm text-label-sm text-outline uppercase tracking-wider mb-1">${escapeHtml(item.category || 'General')}</p>
              <h3 class="font-headline-md text-headline-md text-primary mb-2 line-clamp-2 leading-tight">${escapeHtml(item.name)}</h3>
              <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2">SKU: ${escapeHtml(item.sku)}</p>
            </div>
            <div class="mt-6 flex items-center justify-between pt-4 border-t border-outline-variant/30">
              <span class="font-headline-md text-headline-md text-primary">${formatCurrency(item.price)}</span>
              <div class="flex gap-2">
                <button onclick="app.editStock('${escapeHtml(item.sku)}', -1, ${item.id_repuesto || 'null'})" class="text-outline hover:text-error p-2 rounded-full transition-all duration-300 hover:scale-110 active:scale-95" aria-label="Disminuir stock">
                  <span class="material-symbols-outlined text-[20px]">remove</span>
                </button>
                <button onclick="app.editStock('${escapeHtml(item.sku)}', 1, ${item.id_repuesto || 'null'})" class="text-outline hover:text-secondary p-2 rounded-full transition-all duration-300 hover:scale-110 active:scale-95" aria-label="Aumentar stock">
                  <span class="material-symbols-outlined text-[20px]">add</span>
                </button>
              </div>
            </div>
          `;
          grid.appendChild(article);
        });
      },

      editStock(sku, delta, id_repuesto) {
        // Actualizar en memoria local primero para respuesta inmediata
        const item = updateInventoryStock(sku, delta);
        if (item) this.render();

        // Enviar sincronización asíncrona a la base de datos MySQL
        const formData = new FormData();
        formData.append('sku', sku);
        if (id_repuesto) formData.append('id_repuesto', id_repuesto);
        formData.append('delta', delta);

        fetch('../../controllers/InventoryController.php?action=actualizar_stock', {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(res => {
          if (!res.success) {
            console.warn('Aviso: No se pudo sincronizar el stock con MySQL:', res.error);
          }
        })
        .catch(err => {
          console.warn('Sincronización en segundo plano con BD no disponible:', err);
        });
      },

      openModal() {
        const modal = document.getElementById('modal-nuevo');
        if (modal) {
          modal.classList.remove('hidden');
          modal.classList.add('flex');
          document.getElementById('form-nuevo-repuesto').reset();
          setTimeout(() => document.getElementById('nombre_rep').focus(), 100);
        }
      },

      closeModal() {
        const modal = document.getElementById('modal-nuevo');
        if (modal) {
          modal.classList.add('hidden');
          modal.classList.remove('flex');
        }
      },

      handleSubmit(event) {
        event.preventDefault();
        const form = document.getElementById('form-nuevo-repuesto');
        const formData = new FormData(form);
        const submitBtn = document.getElementById('btn-guardar-repuesto');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]">progress_activity</span> Guardando...';

        fetch(form.action, {
          method: 'POST',
          body: formData,
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
          }
        })
        .then(res => {
          if (!res.ok) throw new Error('Error HTTP ' + res.status);
          return res.json();
        })
        .then(data => {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<span class="material-symbols-outlined text-[18px]">save</span> Guardar en Base de Datos';
          
          if (data.success) {
            this.closeModal();
            // Recargar el inventario desde la base de datos
            fetchBackendInventory(() => this.render());
          } else {
            alert('Error al guardar: ' + (data.error || 'Intente nuevamente.'));
          }
        })
        .catch(err => {
          console.warn('Fallback: guardando de forma tradicional o local...', err);
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<span class="material-symbols-outlined text-[18px]">save</span> Guardar en Base de Datos';
          // Si falla AJAX, enviar el formulario de forma convencional POST
          form.submit();
        });

        return false;
      }
    };

    // Cerrar modal al hacer clic en el backdrop
    document.addEventListener('click', (e) => {
      const modal = document.getElementById('modal-nuevo');
      if (modal && !modal.classList.contains('hidden') && e.target === modal) {
        app.closeModal();
      }
    });

    // Cerrar modal con tecla Escape
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') app.closeModal();
    });

    document.addEventListener('DOMContentLoaded', () => {
      fetchBackendInventory(() => app.init());
    });
  </script>
</body>
</html>