<?php
include('conexion.php');

// Verificar si se recibió el ID del activo
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Obtener datos del activo para prellenar el formulario
    $sql = "SELECT * FROM activos_fijos WHERE id = $id";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows > 0) {
        $activo = $resultado->fetch_assoc();
    } else {
        echo "<script>
            alert('Activo no encontrado');
            window.location.href = 'activos.php';
        </script>";
        exit();
    }
}

// Actualizar registro cuando se envíe el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $id_cliente = $_POST['id_cliente'];
    $nombre_responsable = $_POST['nombre_responsable'];
    $nombre_activo = $_POST['nombre_activo'];
    $fecha_asignacion = $_POST['fecha_asignacion'];
    $fecha_revision = $_POST['fecha_revision'];
    $fecha_baja = $_POST['fecha_baja'];
    $estado = $_POST['estado'];
    $ubicacion = $_POST['ubicacion'];
    $observaciones = $_POST['observaciones'];

    $sql = "UPDATE activos_fijos
            SET id_cliente='$id_cliente',
                nombre_responsable='$nombre_responsable',
                nombre_activo='$nombre_activo',
                fecha_asignacion='$fecha_asignacion',
                fecha_revision='$fecha_revision',
                fecha_baja='$fecha_baja',
                estado='$estado',
                ubicacion='$ubicacion',
                observaciones='$observaciones'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Actualización exitosa',
                text: 'El activo ha sido modificado correctamente',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                window.location.href = 'activos.php';
            });
        </script>";
        exit();
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo actualizar el registro: " . addslashes($conn->error) . "'
            });
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Activo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center">
            <h4>Editar Activo</h4>
        </div>
        <div class="card-body">
            <form action="editar_activo.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $activo['id']; ?>">

                <!-- ID Cliente -->
                <div class="mb-3">
                    <label for="id_cliente" class="form-label fw-bold">ID Cliente (Cédula)</label>
                    <input type="number" name="id_cliente" id="id_cliente" class="form-control"
                           value="<?php echo $activo['id_cliente']; ?>" required>
                </div>

                <!-- Nombre del Responsable -->
                <div class="mb-3">
                    <label for="nombre_responsable" class="form-label fw-bold">Nombre del Responsable</label>
                    <input type="text" name="nombre_responsable" id="nombre_responsable" class="form-control"
                           value="<?php echo $activo['nombre_responsable']; ?>" required>
                </div>

                <!-- Nombre del Activo -->
                <div class="mb-3">
                    <label for="nombre_activo" class="form-label fw-bold">Nombre del Activo</label>
                    <input type="text" name="nombre_activo" id="nombre_activo" class="form-control"
                           value="<?php echo $activo['nombre_activo']; ?>" required>
                </div>

                <!-- Fechas -->
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="fecha_asignacion" class="form-label fw-bold">Fecha Asignación</label>
                        <input type="date" name="fecha_asignacion" id="fecha_asignacion" class="form-control"
                               value="<?php echo $activo['fecha_asignacion']; ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="fecha_revision" class="form-label fw-bold">Fecha Revisión</label>
                        <input type="date" name="fecha_revision" id="fecha_revision" class="form-control"
                               value="<?php echo $activo['fecha_revision']; ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="fecha_baja" class="form-label fw-bold">Fecha Baja</label>
                        <input type="date" name="fecha_baja" id="fecha_baja" class="form-control"
                               value="<?php echo $activo['fecha_baja']; ?>">
                    </div>
                </div>

                <!-- Estado -->
                <div class="mb-3">
                    <label for="estado" class="form-label fw-bold">Estado</label>
                    <input type="text" name="estado" id="estado" class="form-control"
                           value="<?php echo $activo['estado']; ?>">
                </div>

                <!-- Ubicación -->
                <div class="mb-3">
                    <label for="ubicacion" class="form-label fw-bold">Ubicación</label>
                    <input type="text" name="ubicacion" id="ubicacion" class="form-control"
                           value="<?php echo $activo['ubicacion']; ?>">
                </div>

                <!-- Observaciones -->
                <div class="mb-3">
                    <label for="observaciones" class="form-label fw-bold">Observaciones</label>
                    <textarea name="observaciones" id="observaciones" class="form-control" rows="3"><?php echo $activo['observaciones']; ?></textarea>
                </div>

                <!-- Botones -->
                <div class="text-center">
                    <button type="submit" class="btn btn-success px-4 me-2">Guardar Cambios</button>
                    <a href="activos.php" class="btn btn-secondary px-4">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
