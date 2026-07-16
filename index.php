<?php

include "config/conexion.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Servidores - MVC</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para los iconos de editar y borrar -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

    <h1 class="text-center p-3 text-secondary">Panel de Control de Servidores (Sistemas)</h1>

    <div class="container-fluid row p-4">
        
        <form class="col-4 p-3 bg-white shadow rounded-3" action="controlador/registrar_servidor.php" method="POST" style="height: fit-content;">
            <h3 class="text-center text-secondary">Registrar Servidor</h3>
            
            <div class="mb-3">
                <label class="form-label">Nombre del Host</label>
                <input type="text" class="form-control" name="nombre_host" required placeholder="Ej: vps-web-prod">
            </div>
            <div class="mb-3">
                <label class="form-label">Dirección IP</label>
                <input type="text" class="form-control" name="direccion_ip" required placeholder="Ej: 192.168.1.1">
            </div>
            <div class="mb-3">
                <label class="form-label">Sistema Operativo</label>
                <input type="text" class="form-control" name="sistema_operativo" required placeholder="Ej: Ubuntu 24.04 / Windows Server">
            </div>
            <div class="mb-3">
                <label class="form-label">Estado</label>
                <select class="form-select" name="estado" required>
                    <option value="Activo">Activo</option>
                    <option value="Inactivo">Inactivo</option>
                    <option value="Mantenimiento">Mantenimiento</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100" name="btnregistrar" value="ok">Registrar Servidor</button>
        </form>

        
        <div class="col-8 p-4">
            <table class="table table-hover table-striped bg-white shadow rounded-3 overflow-hidden">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre Host</th>
                        <th scope="col">Dirección IP</th>
                        <th scope="col">S.O.</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    
                    $sql = $conexion->query("SELECT * FROM servidores");
                    
                    
                    while ($datos = $sql->fetch_object()) { ?>
                        <tr>
                            <td><?= $datos->id ?></td>
                            <td><?= $datos->nombre_host ?></td>
                            <td><?= $datos->direccion_ip ?></td>
                            <td><?= $datos->sistema_operativo ?></td>
                            <td>
                                <span class="badge <?= $datos->estado == 'Activo' ? 'bg-success' : ($datos->estado == 'Mantenimiento' ? 'bg-warning text-dark' : 'bg-danger') ?>">
                                    <?= $datos->estado ?>
                                </span>
                            </td>
                            <td>
                                
                                <a href="modificar_servidor.php?id=<?= $datos->id ?>" class="btn btn-small btn-warning"><i class="fa-solid fa-pen-to-square"></i></a>
                                
                                
                                <button type="button" class="btn btn-small btn-danger" onclick="confirmarEliminar(<?= $datos->id ?>)">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    
    <script>
    function confirmarEliminar(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "Esta acción no se puede deshacer de la base de datos",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
            
                window.location.href = "controlador/eliminar_servidor.php?id=" + id;
            }
        })
    }
    </script>
</body>
</html>