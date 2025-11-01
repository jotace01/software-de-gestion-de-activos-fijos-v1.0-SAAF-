<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$usuario = $_SESSION['usuario'];
$rol = $_SESSION['rol'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel Principal - SAAF</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <script>
        Swal.fire({
            icon: 'success',
            title: 'Bienvenido',
            text: 'Has iniciado sesión correctamente, <?php echo $usuario; ?>',
            confirmButtonText: 'Continuar'
        });
    </script>

    <h2>Panel Principal</h2>
    <p>Usuario: <?php echo $usuario; ?></p>
    <p>Rol: <?php echo $rol; ?></p>

    <a href="logout.php">Cerrar sesión</a>

</body>

</html>