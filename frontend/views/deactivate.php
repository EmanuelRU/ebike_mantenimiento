<?php
session_start();

if (!isset($_SESSION["id_usuarios"])) {
    header("Location: login.php");
    exit();
}

if (($_SESSION["rol"] ?? '') !== "Administrador") {
    header("Location: ../index.php?unauthorized=1");
    exit();
}

if (!function_exists('e')) {
    function e($valor): string {
        return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
    }
}

require_once __DIR__ . '/../../controllers/DeactivateController.php';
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
      <a class="flex items-center gap-2 text-secondary scale-95 duration-150 px-3 py-2 rounded-lg font-label-md text-label-md bg-secondary-container/20" href="deactivate.php">
        <span class="material-symbols-outlined text-[20px] icon-fill">no_accounts</span> Desactivar Técnico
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
      <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-error-container text-on-error-container">
        <span class="material-symbols-outlined text-[22px]">no_accounts</span>
      </span>
      <span class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Administración</span>
    </div>
    <h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mb-2">Desactivación de Técnicos</h1>
    <p class="font-body-md text-body-md text-on-surface-variant">Seleccione una cuenta para impedir que el técnico vuelva a iniciar sesión.</p>
  </div>
    </div>

  <?php if (!empty($errores)): ?>
    <div class="mb-md rounded-lg border border-error/30 bg-error-container text-on-error-container px-4 py-3">
      <?php foreach ($errores as $error): ?>
        <p><?= e($error) ?></p>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <section class="bg-surface-container-lowest rounded-xl p-md md:p-lg border border-outline-variant/40 shadow-sm animate-fade-in-up">
    <div class="flex items-center justify-between gap-3 mb-md">
      <div>
        <h2 class="font-headline-md text-headline-md text-on-surface">Técnicos con cuenta activa</h2>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Las cuentas desactivadas dejarán de tener acceso al sistema.</p>
      </div>
      <span class="material-symbols-outlined text-outline text-[28px]">manage_accounts</span>
    </div>

    <?php if (empty($tecnicos)): ?>
      <div class="text-center py-10 text-on-surface-variant">
        <span class="material-symbols-outlined text-[36px]">person_off</span>
        <p class="font-label-md mt-2">No hay técnicos con cuentas activas.</p>
      </div>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="w-full text-left">
          <thead>
            <tr class="border-b border-outline-variant/40 text-on-surface-variant font-label-sm">
              <th class="py-3 px-2">Técnico</th>
              <th class="py-3 px-2">Correo</th>
              <th class="py-3 px-2">Teléfono</th>
              <th class="py-3 px-2 text-right">Acción</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($tecnicos as $tecnico): ?>
              <tr class="border-b border-outline-variant/20">
                <td class="py-3 px-2 font-label-md text-on-surface"><?= e($tecnico['nombre'] . ' ' . $tecnico['apellido']) ?></td>
                <td class="py-3 px-2 font-body-sm text-on-surface-variant"><?= e($tecnico['email']) ?></td>
                <td class="py-3 px-2 font-body-sm text-on-surface-variant"><?= e($tecnico['telefono']) ?></td>
                <td class="py-3 px-2 text-right">
                  <form method="POST" action="" onsubmit="return confirm('¿Está seguro de que desea desactivar esta cuenta? El técnico ya no podrá iniciar sesión.');">
                    <input type="hidden" name="id_usuarios" value="<?= e($tecnico['id_usuarios']) ?>">
                    <button type="submit" class="inline-flex items-center gap-1 bg-error text-on-error hover:opacity-90 transition-opacity font-label-sm px-3 py-2 rounded-lg active:scale-95">
                      <span class="material-symbols-outlined text-[18px]">person_off</span>
                      Desactivar
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <div class="mt-md">
    <a href="../index.php" class="inline-flex items-center justify-center gap-2 text-on-surface-variant hover:text-secondary transition-colors font-label-md text-label-md px-3 py-2 rounded-lg hover:bg-surface-container-low">
      <span class="material-symbols-outlined text-[20px]">arrow_back</span> Volver al inicio
    </a>
  </div>
</main>

<nav class="md:hidden fixed bottom-0 left-0 w-full z-50 bg-surface shadow-lg rounded-t-xl border-t border-outline-variant/20">
  <ul class="flex justify-around items-center px-2 pb-4 pt-2">
    <li><a href="../index.php" class="flex flex-col items-center justify-center text-on-surface-variant px-2 py-1"><span class="material-symbols-outlined text-[24px]">home</span><span class="font-label-sm text-[11px] mt-1">Inicio</span></a></li>
    <li><a href="register.php" class="flex flex-col items-center justify-center text-on-surface-variant px-2 py-1"><span class="material-symbols-outlined text-[24px]">person_add</span><span class="font-label-sm text-[11px] mt-1">Registrar</span></a></li>
    <li><a href="deactivate.php" aria-current="page" class="flex flex-col items-center justify-center bg-secondary-container text-on-secondary-container rounded-full px-3 py-1"><span class="material-symbols-outlined text-[24px]">no_accounts</span><span class="font-label-sm text-[11px] mt-1 font-bold">Desactivar</span></a></li>
    <li><a href="maintenance.php" class="flex flex-col items-center justify-center text-on-surface-variant px-2 py-1"><span class="material-symbols-outlined text-[24px]">build_circle</span><span class="font-label-sm text-[11px] mt-1">Mantenim.</span></a></li>
    <li><a href="inventory.php" class="flex flex-col items-center justify-center text-on-surface-variant px-2 py-1"><span class="material-symbols-outlined text-[24px]">inventory_2</span><span class="font-label-sm text-[11px] mt-1">Inventario</span></a></li>
  </ul>
</nav>

<script src="../assets/js/components.js"></script>
<script>
</script>
</body>
</html>