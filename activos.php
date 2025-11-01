<?php
session_start();
include('conexion.php');

// Verificar sesión activa
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Crear registro
if (isset($_POST['agregar'])) {
    $id_cliente = $conn->real_escape_string($_POST['id_cliente']);
    $nombre_responsable = $conn->real_escape_string($_POST['nombre_responsable']);
    $nombre_activo = $conn->real_escape_string($_POST['nombre_activo']);
    $fecha_asignacion = $conn->real_escape_string($_POST['fecha_asignacion']);
    $fecha_revision = $conn->real_escape_string($_POST['fecha_revision']);
    $fecha_baja = $conn->real_escape_string($_POST['fecha_baja']);
    $estado = $conn->real_escape_string($_POST['estado']);
    $ubicacion = $conn->real_escape_string($_POST['ubicacion']);
    $observaciones = $conn->real_escape_string($_POST['observaciones']);

    $sql = "INSERT INTO activos_fijos (id_cliente, nombre_responsable, nombre_activo, fecha_asignacion, fecha_revision, fecha_baja, estado, ubicacion, observaciones, activo)
            VALUES ('$id_cliente', '$nombre_responsable', '$nombre_activo', '$fecha_asignacion', '$fecha_revision', '$fecha_baja', '$estado', '$ubicacion', '$observaciones', 1)";

    if ($conn->query($sql) === TRUE) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Activo agregado',
            text: 'El activo fue registrado correctamente',
            confirmButtonText: 'Aceptar'
        }).then(() => {
            window.location = 'activos.php';
        });
        </script>";
        exit();
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo registrar el activo'
        });
        </script>";
    }
}

// Eliminación lógica (actualiza campo activo a 0)
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];
    if ($conn->query("UPDATE activos_fijos SET activo = 0 WHERE id = $id") === TRUE) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Activo desactivado',
            text: 'El activo fue desactivado correctamente',
            confirmButtonText: 'Aceptar'
        }).then(() => {
            window.location = 'activos.php';
        });
        </script>";
        exit();
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo desactivar el activo'
        });
        </script>";
    }
}

// Obtener registros activos
$result = $conn->query("SELECT * FROM activos_fijos WHERE activo = 1 ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Activos - SAAF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="panel_principal.php">SAAF</a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">Usuario: <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
                <button class="btn btn-outline-light" onclick="cerrarSesion()">Cerrar sesión</button>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="text-center mb-4 text-primary">Gestión de Activos Fijos</h2>

        <!-- Botones principales -->
        <div class="text-end mb-3">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAgregar">Agregar Activo</button>
            <a href="panel_principal.php" class="btn btn-secondary">Volver al Panel</a>
        </div>

        <!-- Tabla -->
        <div class="table-responsive shadow bg-white p-3 rounded">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>ID</th>
                        <th>ID Cliente</th>
                        <th>Responsable</th>
                        <th>Nombre del Activo</th>
                        <th>Fecha Asignación</th>
                        <th>Fecha Revisión</th>
                        <th>Estado</th>
                        <th>Ubicación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['id_cliente']) ?></td>
                            <td><?= htmlspecialchars($row['nombre_responsable']) ?></td>
                            <td><?= htmlspecialchars($row['nombre_activo']) ?></td>
                            <td><?= htmlspecialchars($row['fecha_asignacion']) ?></td>
                            <td><?= htmlspecialchars($row['fecha_revision']) ?></td>
                            <td><?= htmlspecialchars($row['estado']) ?></td>
                            <td><?= htmlspecialchars($row['ubicacion']) ?></td>
                            <td class="text-center">
                                <a href="editar_activo.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="?eliminar=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmarEliminacion(event)">Eliminar</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal agregar -->
    <div class="modal fade" id="modalAgregar" tabindex="-1" aria-labelledby="modalAgregarLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" action="">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="modalAgregarLabel">Agregar Nuevo Activo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">ID Cliente</label>
                                <input type="number" name="id_cliente" class="form-control" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Nombre del Responsable</label>
                                <input type="text" name="nombre_responsable" class="form-control" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Nombre del Activo</label>
                                <input type="text" name="nombre_activo" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Fecha Asignación</label>
                                <input type="date" name="fecha_asignacion" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Fecha Revisión</label>
                                <input type="date" name="fecha_revision" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Fecha Baja</label>
                                <input type="date" name="fecha_baja" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Estado</label>
                                <select name="estado" class="form-select" required>
                                    <option value="Activo">Activo</option>
                                    <option value="En mantenimiento">En mantenimiento</option>
                                    <option value="Dado de baja">Dado de baja</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Ubicación</label>
                                <input type="text" name="ubicacion" class="form-control">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Observaciones</label>
                                <textarea name="observaciones" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="agregar" class="btn btn-success">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>

    <script>
        function confirmarEliminacion(e) {
            e.preventDefault();
            const url = e.currentTarget.getAttribute('href');
            Swal.fire({
                title: '¿Seguro que deseas desactivar este activo?',
                text: 'El registro no se eliminará de la base de datos, solo se ocultará.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, desactivar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        }

        function cerrarSesion() {
            Swal.fire({
                title: '¿Cerrar sesión?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí',
                cancelButtonText: 'No'
            }).then((r) => {
                if (r.isConfirmed) window.location.href = 'logout.php';
            });
        }
    </script>
</body>

</html>