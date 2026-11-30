<?php
session_start();

if (!isset($_SESSION["id_usuarios"])) {
    header("Location: login.php");
    exit();
}

if (!function_exists('e')) {
    function e($valor): string {
        return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
    }
}

$errores = $_SESSION["errores"] ?? [];
unset($_SESSION["errores"]);

$datos = $_SESSION["form_data"] ?? [];
unset($_SESSION["form_data"]);
?>

<!DOCTYPE html>
<html lang="es" class="<?= ($_SESSION['theme'] ?? 'light') === 'dark' ? 'dark' : '' ?>">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>EBike Mantenimiento - Editar Perfil</title>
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
  <div class="max-w-3xl w-full bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-md p-8 flex flex-col gap-6">
    <div class="flex items-center gap-4 pb-4 border-b border-outline-variant/20">
      <div class="w-16 h-16 rounded-full overflow-hidden bg-secondary-container flex items-center justify-center">

        <?php if (!empty($_SESSION["foto_perfil"])): ?>
          <img src="../../uploads/<?= e(basename($_SESSION["foto_perfil"])) ?>" alt="Foto de perfil" class="w-full h-full object-cover">
        <?php else: ?>
          <span class="text-on-secondary-container text-2xl font-bold">
            <?= htmlspecialchars(strtoupper(substr($_SESSION["nombre"] ?? 'U', 0, 1) . substr($_SESSION["apellido"] ?? '', 0, 1))) ?>
          </span>
        <?php endif; ?>

      </div>
      <div>
        <h1 class="text-2xl font-bold text-on-surface">Mi Perfil</h1>
        <p class="text-sm text-on-surface-variant">Información <strong>actual</strong> de la cuenta en el sistema de gestión.</p>
      </div>
    </div>

    <form action="../../controllers/ProfileController.php" method="POST" enctype="multipart/form-data">

      <?php if (isset($errores["general"])): ?>
        <div class="error">
          <?= e($errores["general"]) ?>
        </div>
      <?php endif; ?>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <!-- Foto de perfil -->
        <div class="p-4 rounded-xl bg-surface-container-low/50 border border-outline-variant/10 sm:col-span-2">
          <span class="text-xs uppercase text-outline tracking-wider font-semibold block mb-2">
          Foto de perfil
          </span>
          <input type="file" name="foto_perfil" accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-on-surface">
          <p class="text-xs text-outline mt-2">Formatos permitidos: JPG, PNG y WEBP. Tamaño máximo: 2 MB.</p>
          <?php if (isset($errores["foto_perfil"])): ?>
            <p class="error"><?= e($errores["foto_perfil"]) ?></p>
          <?php endif; ?>
        </div>

        <div class="p-4 rounded-xl bg-surface-container-low/50 border border-outline-variant/10">
          <span class="text-xs uppercase text-outline tracking-wider font-semibold block mb-1">Nombre</span>
          <input type="text" class="w-full bg-transparent border-none text-base font-medium text-on-surface focus:outline-none" value="<?= e($datos["nombre"] ?? $_SESSION["nombre"] ?? '-') ?>" name="nombre">
          <?php if (isset($errores["nombre"])): ?>
            <p class="error"><?= e($errores["nombre"]) ?></p>
          <?php endif; ?>
        </div>

        <div class="p-4 rounded-xl bg-surface-container-low/50 border border-outline-variant/10">
          <span class="text-xs uppercase text-outline tracking-wider font-semibold block mb-1">Apellido</span>
          <input type="text" class="w-full bg-transparent border-none text-base font-medium text-on-surface focus:outline-none" value="<?= e($datos["apellido"] ?? $_SESSION["apellido"] ?? '-') ?>" name="apellido">
          <?php if (isset($errores["apellido"])): ?>
            <p class="error"><?= e($errores["apellido"]) ?></p>
          <?php endif; ?>
        </div>

        <div class="p-4 rounded-xl bg-surface-container-low/50 border border-outline-variant/10">
          <span class="text-xs uppercase text-outline tracking-wider font-semibold block mb-1">Correo Electrónico</span>
          <input type="text" class="w-full bg-transparent border-none text-base font-medium text-on-surface focus:outline-none" value="<?= e($datos["email"] ?? $_SESSION["email"] ?? '-') ?>" name="email">
          <?php if (isset($errores["email"])): ?>
            <p class="error"><?= e($errores["email"]) ?></p>
          <?php endif; ?>
        </div>

        <div class="p-4 rounded-xl bg-surface-container-low/50 border border-outline-variant/10">
          <span class="text-xs uppercase text-outline tracking-wider font-semibold block mb-1">Teléfono de Contacto</span>
          <input type="tel" class="w-full bg-transparent border-none text-base font-medium text-on-surface focus:outline-none" value="<?= e($datos["telefono"] ?? $_SESSION["telefono"] ?? '-') ?>" name="telefono">
          <?php if (isset($errores["telefono"])): ?>
            <p class="error"><?= e($errores["telefono"]) ?></p>
          <?php endif; ?>
        </div>

        <div class="p-4 rounded-xl bg-surface-container-low/50 border border-outline-variant/10">
          <span class="text-xs uppercase text-outline tracking-wider font-semibold block mb-1">Nueva Contraseña</span>
          <input type="password" class="w-full bg-transparent border-none text-base font-medium text-on-surface focus:outline-none" value="" name="password" placeholder="Deje en blanco si no desea cambiarla">
          <?php if (isset($errores["password"])): ?>
            <p class="error"><?= e($errores["password"]) ?></p>
          <?php endif; ?>
        </div>

        <div class="p-4 rounded-xl bg-surface-container-low/50 border border-outline-variant/10">
          <span class="text-xs uppercase text-outline tracking-wider font-semibold block mb-1">Confirmar Contraseña</span>
          <input type="password" class="w-full bg-transparent border-none text-base font-medium text-on-surface focus:outline-none" value="" name="confirmar_password" placeholder="Deje en blanco si no desea cambiarla">
          <?php if (isset($errores["confirmar_password"])): ?>
            <p class="error"><?= e($errores["confirmar_password"]) ?></p>
          <?php endif; ?>
        </div>

      </div>

      <div class="pt-4 border-t border-outline-variant/20 flex justify-end">
        <a href="profile.php" class="px-5 py-2.5 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-600 hover:text-white transition-colors text-sm font-semibold flex items-center gap-2 ml-3">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
          Volver a ver el perfil
        </a>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary-container text-on-primary-container hover:bg-primary hover:text-white transition-colors text-sm font-semibold flex items-center gap-2 ml-3">
          <span class="material-symbols-outlined text-[18px]">save</span>
          Guardar Cambios
        </button>
      </div>
    </form>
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
<script src="../assets/js/chart.umd.min.js"></script>
<script src="../assets/js/sweetalert2@11.js"></script>

</body>
</html>
