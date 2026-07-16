<?php

include "../config/conexion.php";


if (!empty($_POST["btnregistrar"])) {
    
   
    if (!empty($_POST["nombre_host"]) && !empty($_POST["direccion_ip"]) && !empty($_POST["sistema_operativo"]) && !empty($_POST["estado"])) {
        
       
        $nombre_host = $_POST["nombre_host"];
        $direccion_ip = $_POST["direccion_ip"];
        $sistema_operativo = $_POST["sistema_operativo"];
        $estado = $_POST["estado"];

        
        $sql = $conexion->query("INSERT INTO servidores (nombre_host, direccion_ip, sistema_operativo, estado) VALUES ('$nombre_host', '$direccion_ip', '$sistema_operativo', '$estado')");

        
        if ($sql == 1) {
            echo '<div class="alert alert-success">Servidor registrado correctamente</div>';
            header("location:../index.php");
        } else {
            echo '<div class="alert alert-danger">Error al registrar el servidor</div>';
        }

    } else {
        echo '<div class="alert alert-warning">Alguno de los campos está vacío</div>';
    }
}
?>