<?php
include "config/conexion.php";


$id = $_GET["id"];


if (!empty($_POST["btnmodificar"])) {
    if (!empty($_POST["nombre_host"]) && !empty($_POST["direccion_ip"]) && !empty($_POST["sistema_operativo"]) && !empty($_POST["estado"])) {
        
        $id_update = $_POST["id_servidor"];
        $nombre = $_POST["nombre_host"];
        $ip = $_POST["direccion_ip"];
        $so = $_POST["sistema_operativo"];
        $estado = $_POST["estado"];

        // Query de actualización en la base de datos
        $sql_update = $conexion->query("UPDATE servidores SET nombre_host='$nombre', direccion_ip='$ip', sistema_operativo='$so', estado='$estado' WHERE id=$id_update");

        if ($sql_update == 1) {
            header("location:index.php");
            exit();
        } else {
            echo '<div class="alert alert-danger text-center">Error al modificar el servidor.</div>';
        }
    } else {
        echo '<div class="alert alert-warning text-center">Por favor, rellena todos los campos.</div>';
    }
}

$sql = $conexion->query("SELECT * FROM servidores WHERE id=$id");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Servidor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        
        <form class="col-6 p-4 bg-white shadow rounded-3" action="" method="POST">
            <h3 class="text-center text-secondary mb-3">Modificar Datos del Servidor</h3>
            
            <input type="hidden" name="id_servidor" value="<?= $id ?>">

            <?php
            while($datos = $sql->fetch_object()) { ?>
                <div class="mb-3">
                    <label class="form-label">Nombre del Host</label>
                    <input type="text" class="form-control" name="nombre_host" value="<?= $datos->nombre_host ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Dirección IP</label>
                    <input type="text" class="form-control" name="direccion_ip" value="<?= $datos->direccion_ip ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Sistema Operativo</label>
                    <input type="text" class="form-control" name="sistema_operativo" value="<?= $datos->sistema_operativo ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Estado</label>
                    <select class="form-select" name="estado" required>
                        <option value="Activo" <?= $datos->estado == 'Activo' ? 'selected' : '' ?>>Activo</option>
                        <option value="Inactivo" <?= $datos->estado == 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                        <option value="Mantenimiento" <?= $datos->estado == 'Mantenimiento' ? 'selected' : '' ?>>Mantenimiento</option>
                    </select>
                </div>
            <?php } ?>
            
            <button type="submit" class="btn btn-warning w-100" name="btnmodificar" value="ok">Guardar Cambios</button>
            <a href="index.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
        </form>
    </div>
</body>
</html>