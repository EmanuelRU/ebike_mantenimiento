<?php
session_start();

if (!isset($_SESSION["id_usuarios"])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET["success"]) && $_GET["success"] === "1") {
  $message = $_SESSION["message"] ?? '';
    if ($message == 1) {
      echo "<script>
            window.addEventListener('load', function () {
                Swal.fire({
                    icon: 'success',
                    title: '¡Perfil actualizado!',
                    text: 'Las modificaciones fueron guardadas en el sistema.'
                });
            });
            </script>;";
      unset($_SESSION["message"]);
    }
}
?>

<!DOCTYPE html>
<html lang="es" class="<?= ($_SESSION['theme'] ?? 'light') === 'dark' ? 'dark' : '' ?>">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>EBike Mantenimiento - Perfil</title>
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
    <a class="flex items-center gap-2 text-outline hover:bg-surface-container-low transition-colors px-3 py-2 rounded-lg font-label-md text-label-md" href="maintenance.php">
      <span class="material-symbols-outlined text-[20px]">build_circle</span> Mantenimiento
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

<main class="flex-grow flex items-center justify-center px-margin-mobile md:px-margin-desktop pt-24 pb-20">
  <div class="max-w-2xl w-full bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-md p-8 flex flex-col gap-6">
    <div class="flex items-center gap-4 pb-4 border-b border-outline-variant/20">
      <div class="w-16 h-16 rounded-full overflow-hidden bg-secondary-container flex items-center justify-center">
        <?php if (!empty($_SESSION["foto_perfil"])): ?>
          <img src="../../uploads/<?= htmlspecialchars(basename($_SESSION["foto_perfil"]), ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil" class="w-full h-full object-cover">
        <?php else: ?>
          <span class="text-on-secondary-container text-2xl font-bold">
            <?= htmlspecialchars(strtoupper(substr($_SESSION["nombre"] ?? 'U', 0, 1) . substr($_SESSION["apellido"] ?? '', 0, 1))) ?>
          </span>
        <?php endif; ?>
      </div>
      <div>
        <h1 class="text-2xl font-bold text-on-surface">Mi Perfil</h1>
        <p class="text-sm text-on-surface-variant">Información de la cuenta en el sistema de gestión</p>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div class="p-4 rounded-xl bg-surface-container-low/50 border border-outline-variant/10">
        <span class="text-xs uppercase text-outline tracking-wider font-semibold block mb-1">Nombre Completo</span>
        <p class="text-base font-medium text-on-surface">
          <?= htmlspecialchars(trim(($_SESSION["nombre"] ?? '') . ' ' . ($_SESSION["apellido"] ?? '')) ?: '-') ?>
        </p>
      </div>

      <div class="p-4 rounded-xl bg-surface-container-low/50 border border-outline-variant/10">
        <span class="text-xs uppercase text-outline tracking-wider font-semibold block mb-1">Rol en el Sistema</span>
        <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container">
          <span class="material-symbols-outlined text-[14px]">shield_person</span>
          <?= htmlspecialchars($_SESSION["rol"] ?? '-') ?>
        </span>
      </div>

      <div class="p-4 rounded-xl bg-surface-container-low/50 border border-outline-variant/10">
        <span class="text-xs uppercase text-outline tracking-wider font-semibold block mb-1">Correo Electrónico</span>
        <p class="text-base font-medium text-on-surface break-all">
          <?= htmlspecialchars($_SESSION["email"] ?? '-') ?>
        </p>
      </div>

      <div class="p-4 rounded-xl bg-surface-container-low/50 border border-outline-variant/10">
        <span class="text-xs uppercase text-outline tracking-wider font-semibold block mb-1">Teléfono de Contacto</span>
        <p class="text-base font-medium text-on-surface">
          <?= htmlspecialchars($_SESSION["telefono"] ?? '-') ?>
        </p>
      </div>
    </div>

    <div class="pt-4 border-t border-outline-variant/20 flex justify-end">
      <button id="theme-toggle" type="button" class="px-4 py-2 rounded-lg transition-colors text-sm font-semibold flex items-center gap-2 ml-3 cursor-pointer">
        <span id="theme-icon" class="material-symbols-outlined text-[18px]">dark_mode</span>
        <span id="theme-text">Modo Oscuro</span>
    </button>
      <a href="../../config/procesarLogout.php" class="px-5 py-2.5 rounded-lg bg-error-container text-on-error-container hover:bg-error hover:text-white transition-colors text-sm font-semibold flex items-center gap-2 ml-3">
        <span class="material-symbols-outlined text-[18px]">logout</span>
        Cerrar Sesión
      </a>
      <a href="edit_profile.php" class="px-5 py-2.5 rounded-lg transition-colors text-sm font-semibold flex items-center gap-2 ml-3">
        <span class="material-symbols-outlined text-[18px]">edit</span>
        Editar Perfil
      </a>
    </div>
  </div>
</main>

<nav class="md:hidden bg-surface fixed bottom-0 w-full z-50 rounded-t-xl shadow-lg border-t border-outline-variant/20">
  <ul class="flex justify-around items-center px-4 pb-4 pt-2">
    <li>
      <a href="../index.php" class="flex flex-col items-center justify-center text-on-surface-variant px-4 py-1 hover:text-secondary transition-colors">
        <span class="material-symbols-outlined font-label-md text-label-md">home</span>
        <span class="font-label-sm text-label-sm mt-1">Inicio</span>
      </a>
    </li>
    <li>
      <a href="maintenance.php" class="flex flex-col items-center justify-center text-on-surface-variant px-4 py-1 hover:text-secondary transition-colors">
        <span class="material-symbols-outlined font-label-md text-label-md">build_circle</span>
        <span class="font-label-sm text-label-sm mt-1">Mantenimiento</span>
      </a>
    </li>
    <li>
      <a href="inventory.php" class="flex flex-col items-center justify-center text-on-surface-variant px-4 py-1 hover:text-secondary transition-colors">
        <span class="material-symbols-outlined font-label-md text-label-md">inventory_2</span>
        <span class="font-label-sm text-label-sm mt-1">Inventario</span>
      </a>
    </li>
    <li>
      <a href="audit.php" class="flex flex-col items-center justify-center text-on-surface-variant px-4 py-1 hover:text-secondary transition-colors">
        <span class="material-symbols-outlined font-label-md text-label-md">history</span>
        <span class="font-label-sm text-label-sm mt-1">Auditoría</span>
      </a>
    </li>
  </ul>
</nav>

<script src="../assets/js/components.js"></script>
<script src="../assets/js/sweetalert2@11.js"></script>
</body>
</html>