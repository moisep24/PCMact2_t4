<?php

include "../config/conexion.php";


if (!empty($_GET["id"])) {
    $id = $_GET["id"];

    
    $sql = $conexion->query("DELETE FROM servidores WHERE id=$id");

    if ($sql == 1) {
    
        header("location:../index.php");
        exit();
    } else {
        echo '<div class="alert alert-danger text-center">Error al eliminar el servidor.</div>';
    }
}
?>