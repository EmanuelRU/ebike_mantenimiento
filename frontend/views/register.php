<?php
session_start();

if (!isset($_SESSION["id_usuarios"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["rol"] !== "Administrador") {
    header("Location: ../index.php?unauthorized=1");
    exit();
}

if (!function_exists('e')) {
    function e($valor): string {
        return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
    }
}

require_once __DIR__ . '/../../controllers/RegisterController.php';
?>

<!DOCTYPE html>
<html lang="es" class="<?= ($_SESSION['theme'] ?? 'light') === 'dark' ? 'dark' : '' ?>">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Registrar Técnico - EBike Management System</title>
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
      <a class="flex items-center gap-2 text-secondary scale-95 duration-150 px-3 py-2 rounded-lg font-label-md text-label-md bg-secondary-container/20" href="register.php">
        <span class="material-symbols-outlined text-[20px] icon-fill">person_add</span> Registrar Técnico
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

<main class="flex-grow w-full max-w-4xl mx-auto px-margin-mobile md:px-margin-desktop pt-24 pb-32">
  <div class="mb-lg animate-slide-up-fade">
    <div class="flex items-center gap-sm mb-sm">
      <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container">
        <span class="material-symbols-outlined fill text-[22px]">person_add</span>
      </span>
      <span class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Administración</span>
    </div>
    <h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mb-2">Registro de Técnicos</h1>
    <p class="font-body-md text-body-md text-on-surface-variant">Complete los datos para registrar un nuevo técnico en el sistema.</p>
  </div>

  <?php if (!empty($mensaje)): ?>
    <div class="mb-md animate-fade-in-up"><?= $mensaje ?></div>
  <?php endif; ?>

  <form action="" method="POST" class="bg-surface-container-lowest rounded-xl p-md md:p-lg border border-outline-variant/40 shadow-sm animate-fade-in-up delay-100 space-y-md">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
      <!-- Nombre -->
      <div>
        <label for="nombre" class="block font-label-md text-label-md text-on-surface-variant mb-xs">Nombre <span class="text-error">*</span></label>
        <div class="relative">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[20px]">person</span>
          <input type="text" id="nombre" name="nombre" value="<?= e($_POST['nombre'] ?? '') ?>" placeholder="Ej. Juan" autocomplete="given-name"
            <?= isset($errores["nombre"]) ? 'aria-invalid="true" aria-describedby="err-nombre"' : '' ?>
            class="w-full pl-10 pr-3 py-2.5 bg-surface border rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:ring-2 focus:border-transparent outline-none transition-shadow <?= isset($errores["nombre"]) ? 'border-error focus:ring-error' : 'border-outline-variant focus:ring-secondary' ?>"/>
        </div>
        <?php if (isset($errores["nombre"])): ?>
          <p id="err-nombre" class="error mt-1.5 flex items-center gap-1 font-label-sm text-label-sm text-error"><span class="material-symbols-outlined text-[16px]">error</span><?= e($errores["nombre"]) ?></p>
        <?php endif; ?>
      </div>

      <!-- Apellido -->
      <div>
        <label for="apellido" class="block font-label-md text-label-md text-on-surface-variant mb-xs">Apellido <span class="text-error">*</span></label>
        <div class="relative">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[20px]">badge</span>
          <input type="text" id="apellido" name="apellido" value="<?= e($_POST['apellido'] ?? '') ?>" placeholder="Ej. Pérez" autocomplete="family-name"
            <?= isset($errores["apellido"]) ? 'aria-invalid="true" aria-describedby="err-apellido"' : '' ?>
            class="w-full pl-10 pr-3 py-2.5 bg-surface border rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:ring-2 focus:border-transparent outline-none transition-shadow <?= isset($errores["apellido"]) ? 'border-error focus:ring-error' : 'border-outline-variant focus:ring-secondary' ?>"/>
        </div>
        <?php if (isset($errores["apellido"])): ?>
          <p id="err-apellido" class="error mt-1.5 flex items-center gap-1 font-label-sm text-label-sm text-error"><span class="material-symbols-outlined text-[16px]">error</span><?= e($errores["apellido"]) ?></p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Email -->
    <div>
      <label for="email" class="block font-label-md text-label-md text-on-surface-variant mb-xs">Correo electrónico <span class="text-error">*</span></label>
      <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[20px]">mail</span>
        <input type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="tecnico@ebike.com" autocomplete="email"
          <?= isset($errores["email"]) ? 'aria-invalid="true" aria-describedby="err-email"' : '' ?>
          class="w-full pl-10 pr-3 py-2.5 bg-surface border rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:ring-2 focus:border-transparent outline-none transition-shadow <?= isset($errores["email"]) ? 'border-error focus:ring-error' : 'border-outline-variant focus:ring-secondary' ?>"/>
      </div>
      <?php if (isset($errores["email"])): ?>
        <p id="err-email" class="error mt-1.5 flex items-center gap-1 font-label-sm text-label-sm text-error"><span class="material-symbols-outlined text-[16px]">error</span><?= e($errores["email"]) ?></p>
      <?php endif; ?>
    </div>

    <!-- Teléfono -->
    <div>
      <label for="telefono" class="block font-label-md text-label-md text-on-surface-variant mb-xs">Teléfono <span class="text-error">*</span></label>
      <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[20px]">phone</span>
        <input type="tel" id="telefono" name="telefono" value="<?= e($_POST['telefono'] ?? '') ?>" placeholder="1234567890" autocomplete="tel"
          <?= isset($errores["telefono"]) ? 'aria-invalid="true" aria-describedby="err-telefono"' : '' ?>
          class="w-full pl-10 pr-3 py-2.5 bg-surface border rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:ring-2 focus:border-transparent outline-none transition-shadow <?= isset($errores["telefono"]) ? 'border-error focus:ring-error' : 'border-outline-variant focus:ring-secondary' ?>"/>
      </div>
      <?php if (isset($errores["telefono"])): ?>
        <p id="err-telefono" class="error mt-1.5 flex items-center gap-1 font-label-sm text-label-sm text-error"><span class="material-symbols-outlined text-[16px]">error</span><?= e($errores["telefono"]) ?></p>
      <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
      <!-- Contraseña -->
      <div>
        <label for="password" class="block font-label-md text-label-md text-on-surface-variant mb-xs">Contraseña <span class="text-error">*</span></label>
        <div class="relative">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[20px]">lock</span>
          <input type="password" id="password" name="password" placeholder="Por defecto: Tecnico123"
            <?= isset($errores["password"]) ? 'aria-invalid="true" aria-describedby="err-password"' : '' ?>
            class="w-full pl-10 pr-11 py-2.5 bg-surface border rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:ring-2 focus:border-transparent outline-none transition-shadow <?= isset($errores["password"]) ? 'border-error focus:ring-error' : 'border-outline-variant focus:ring-secondary' ?>"/>
          <button type="button" data-toggle-password="password" aria-label="Mostrar contraseña"
            class="absolute right-2 top-1/2 -translate-y-1/2 p-1 rounded-full text-outline hover:text-secondary hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-[20px]">visibility</span>
          </button>
        </div>
        <?php if (isset($errores["password"])): ?>
          <p id="err-password" class="error mt-1.5 flex items-center gap-1 font-label-sm text-label-sm text-error"><span class="material-symbols-outlined text-[16px]">error</span><?= e($errores["password"]) ?></p>
        <?php endif; ?>
      </div>

      <!-- Confirmar contraseña -->
      <div>
        <label for="confirmar_password" class="block font-label-md text-label-md text-on-surface-variant mb-xs">Confirmar contraseña <span class="text-error">*</span></label>
        <div class="relative">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[20px]">lock_reset</span>
          <input type="password" id="confirmar_password" name="confirmar_password" placeholder="Por defecto: Tecnico123"
            <?= isset($errores["confirmar_password"]) ? 'aria-invalid="true" aria-describedby="err-confirmar_password"' : '' ?>
            class="w-full pl-10 pr-11 py-2.5 bg-surface border rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:ring-2 focus:border-transparent outline-none transition-shadow <?= isset($errores["confirmar_password"]) ? 'border-error focus:ring-error' : 'border-outline-variant focus:ring-secondary' ?>"/>
          <button type="button" data-toggle-password="confirmar_password" aria-label="Mostrar contraseña"
            class="absolute right-2 top-1/2 -translate-y-1/2 p-1 rounded-full text-outline hover:text-secondary hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-[20px]">visibility</span>
          </button>
        </div>
        <?php if (isset($errores["confirmar_password"])): ?>
          <p id="err-confirmar_password" class="error mt-1.5 flex items-center gap-1 font-label-sm text-label-sm text-error"><span class="material-symbols-outlined text-[16px]">error</span><?= e($errores["confirmar_password"]) ?></p>
        <?php endif; ?>
      </div>
    </div>

    <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-sm pt-md border-t border-surface-variant">
      <a href="../index.php" class="inline-flex items-center justify-center gap-2 text-on-surface-variant hover:text-secondary transition-colors font-label-md text-label-md px-3 py-2 rounded-lg hover:bg-surface-container-low">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span> Volver al inicio
      </a>
      <button type="submit"
        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-secondary text-on-secondary hover:bg-secondary/90 transition-colors font-label-md text-label-md px-6 py-2.5 rounded-lg shadow-sm active:scale-95">
        <span class="material-symbols-outlined text-[20px]">person_add</span>
        Registrar técnico
      </button>
    </div>
  </form>
</main>

<nav class="md:hidden fixed bottom-0 left-0 w-full z-50 bg-surface shadow-lg rounded-t-xl border-t border-outline-variant/20">
  <ul class="flex justify-around items-center px-2 pb-4 pt-2">
    <li>
      <a href="../index.php" class="flex flex-col items-center justify-center text-on-surface-variant px-2 py-1 hover:text-secondary transition-colors">
        <span class="material-symbols-outlined text-[24px]">home</span>
        <span class="font-label-sm text-[11px] leading-4 mt-1">Inicio</span>
      </a>
    </li>
    <li>
      <a href="register.php" aria-current="page" class="flex flex-col items-center justify-center bg-secondary-container text-on-secondary-container rounded-full px-3 py-1 scale-90 shadow-sm">
        <span class="material-symbols-outlined text-[24px] fill">person_add</span>
        <span class="font-label-sm text-[11px] leading-4 mt-1 font-bold">Registrar</span>
      </a>
    </li>
    <li>
      <a href="maintenance.php" class="flex flex-col items-center justify-center text-on-surface-variant px-2 py-1 hover:text-secondary transition-colors">
        <span class="material-symbols-outlined text-[24px]">build_circle</span>
        <span class="font-label-sm text-[11px] leading-4 mt-1">Mantenim.</span>
      </a>
    </li>
    <li>
      <a href="inventory.php" class="flex flex-col items-center justify-center text-on-surface-variant px-2 py-1 hover:text-secondary transition-colors">
        <span class="material-symbols-outlined text-[24px]">inventory_2</span>
        <span class="font-label-sm text-[11px] leading-4 mt-1">Inventario</span>
      </a>
    </li>
    <li>
      <a href="audit.php" class="flex flex-col items-center justify-center text-on-surface-variant px-2 py-1 hover:text-secondary transition-colors">
        <span class="material-symbols-outlined text-[24px]">history</span>
        <span class="font-label-sm text-[11px] leading-4 mt-1">Auditoría</span>
      </a>
    </li>
  </ul>
</nav>

<script src="../assets/js/components.js"></script>
<script src="../assets/js/sweetalert2@11.js"></script>
<script src="../assets/js/alerts.js"></script>
<script>

  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.dataset.togglePassword);
      if (!input) return;
      var mostrar = input.type === 'password';
      input.type = mostrar ? 'text' : 'password';
      btn.querySelector('span').textContent = mostrar ? 'visibility_off' : 'visibility';
      btn.setAttribute('aria-label', mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña');
    });
  });
</script>
</body>
</html>