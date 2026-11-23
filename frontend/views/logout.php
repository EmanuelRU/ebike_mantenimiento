<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesión Cerrada - EMS</title>
    <link rel="stylesheet" href="../assets/css/logoutstyles.css">
    <script src="../assets/js/sweetalert2@11.js"></script>
</head>

<body>

    <div class="card-container">
        <div class="logo-wrapper">
            <img src="../assets/img/ems.png" alt="EMS Logo" class="logo-img">
            <span class="subtitle">eBike Management System</span>
        </div>

        <div class="status">
            <span class="dot"></span> Sesión finalizada
        </div>

        <h1 class="title">¡Sistema cerrado correctamente!</h1>

        <div class="actions">
            <a href="login.php" class="btn btn-primary">
                Volver a ingresar al sistema
            </a>
        </div>

        <p class="footer-text">Gracias por su servicio en EMS</p>
    </div>

    <script>
        window.history.pushState(null, null, window.location.href);
        window.onpopstate = function () {
            window.location.replace("login.php");
        };
    </script>

</body>
</html>