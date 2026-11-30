/* components.js - Componentes y utilidades reutilizables */

function escapeHtml(str) {
  if (str === null || str === undefined) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function formatDate(iso) {
  if (!iso) return '-';
  const d = new Date(iso);
  if (isNaN(d.getTime())) return String(iso);
  return d.toLocaleDateString('es-ES', { day: 'numeric', month: 'short', year: 'numeric' });
}

function formatDateTime(iso) {
  if (!iso) return '-';
  const d = new Date(iso);
  if (isNaN(d.getTime())) return String(iso);
  return d.toLocaleDateString('es-ES', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
}

function formatCurrency(amount) {
  const num = Number(amount);
  return '$' + (isNaN(num) ? '0.00' : num.toFixed(2));
}

function getStatusMeta(statusKey) {
  const normalizedKey = String(statusKey || 'sin_estado').toLowerCase();
  const map = {
    sin_estado: { label: 'Sin Estado', color: 'outline', icon: 'login' },
    revision_inicial: { label: 'Revisión Inicial', color: 'surface', icon: 'search' },
    esperando_piezas: { label: 'Esperando Piezas', color: 'surface-tint', icon: 'inventory' },
    en_proceso: { label: 'En Proceso', color: 'primary-fixed', icon: 'build' },
    listo: { label: 'Listo', color: 'secondary-container', icon: 'check_circle' },
    completado: { label: 'Listo', color: 'secondary-container', icon: 'check_circle' },
    pendiente: { label: 'Pendiente', color: 'error-container', icon: 'pending_actions' },
    critico: { label: 'Crítico', color: 'error-container', icon: 'warning' },
    'crítico': { label: 'Crítico', color: 'error-container', icon: 'warning' }
  };
  return map[normalizedKey] || map.sin_estado;
}

function getStatusBadge(statusKey) {
  const meta = getStatusMeta(statusKey);
  const colorMap = {
    'outline': 'bg-surface-container-low text-on-surface-variant border border-outline-variant',
    'surface': 'bg-surface-container text-on-surface-variant border border-outline-variant/30',
    'surface-tint': 'bg-surface-tint/10 text-on-surface-variant border border-surface-tint/30',
    'primary-fixed': 'bg-primary-fixed text-on-primary-fixed-variant border border-primary-fixed',
    'secondary-container': 'bg-secondary-container text-on-secondary-container border border-secondary-container',
    'error-container': 'bg-error-container text-on-error-container border border-error-container'
  };
  const cls = colorMap[meta.color] || colorMap.outline;
  return `<span class="inline-flex items-center gap-1.5 font-label-sm text-label-sm px-2.5 py-1 rounded-full ${cls}">
    <span class="material-symbols-outlined text-[14px]">${meta.icon}</span> ${meta.label}
  </span>`;
}

function getStockBadge(stock, minStock) {
  if (stock === 0) {
    return `<span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-error-container text-on-error-container border border-error-container animate-subtle-pulse">
      <span class="material-symbols-outlined text-[14px]">error</span> Agotado
    </span>`;
  }
  if (stock <= minStock) {
    return `<span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-surface-tint/20 text-on-surface border border-surface-tint/30 animate-subtle-pulse">
      <span class="material-symbols-outlined text-[14px]">warning</span> Stock: ${stock} (Bajo)
    </span>`;
  }
  return `<span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container border border-secondary-container">
    <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Stock: ${stock}
  </span>`;
}

function initials(name) {
  if (!name || typeof name !== 'string') return '--';
  const parts = name.trim().split(/\s+/);
  if (parts.length === 0 || parts[0] === '') return '--';
  return parts.map(n => n[0]).join('').slice(0, 2).toUpperCase();
}

function navigateTo(url) {
  window.location.href = url;
}

function getQueryParam(param) {
  const params = new URLSearchParams(window.location.search);
  return params.get(param);
}

function setQueryParam(param, value) {
  const url = new URL(window.location.href);
  url.searchParams.set(param, value);
  window.history.replaceState({}, '', url);
}

function toggleMenu() {
  const menu = document.getElementById("menu");
  if (menu) menu.classList.toggle("oculto");
}

document.addEventListener("click", (e) => {
  const menu = document.getElementById("menu");
  const btn = document.getElementById("divmenu");
  if (!menu || !btn) return;
  if (!menu.contains(e.target) && !btn.contains(e.target)) {
    menu.classList.add("oculto");
  }
});

function syncThemeButtonUI(isDark) {
  const icon = document.getElementById('theme-icon');
  const text = document.getElementById('theme-text');

  if (icon) {
    icon.textContent = isDark ? 'light_mode' : 'dark_mode';
  }
  if (text) {
    text.textContent = isDark ? 'Modo Claro' : 'Modo Oscuro';
  }
}

async function persistUserTheme(theme) {
  try {
    const body = new URLSearchParams({ theme });

    const response = await fetch('../../controllers/GuardarTemaController.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: body.toString()
    });

    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }
  } catch (error) {
    console.error('No se pudo guardar el tema en el servidor:', error);
  }
}

function initThemeToggle() {
  const toggleBtn = document.getElementById('theme-toggle');
  if (!toggleBtn) return;

  const htmlEl = document.documentElement;
  syncThemeButtonUI(htmlEl.classList.contains('dark'));

  toggleBtn.addEventListener('click', () => {
    const isDarkNow = htmlEl.classList.toggle('dark');
    const nextTheme = isDarkNow ? 'dark' : 'light';

    syncThemeButtonUI(isDarkNow);
    persistUserTheme(nextTheme);
  });
}

function syncBrandLogo(isDark) {
  const logo = document.getElementById('ems-logo');
  if (!logo) return;

  const currentSrc = logo.getAttribute('src') || '';
  const hasViewsPrefix = currentSrc.includes('../assets/img/');
  const basePath = hasViewsPrefix ? '../assets/img/' : 'assets/img/';

  logo.setAttribute('src', isDark ? `${basePath}ems_dark.png` : `${basePath}ems.png`);
}

function syncThemeButtonUI(isDark) {
  const icon = document.getElementById('theme-icon');
  const text = document.getElementById('theme-text');

  if (icon) {
    icon.textContent = isDark ? 'light_mode' : 'dark_mode';
  }
  if (text) {
    text.textContent = isDark ? 'Modo Claro' : 'Modo Oscuro';
  }

  syncBrandLogo(isDark);
}

document.addEventListener('DOMContentLoaded', initThemeToggle);