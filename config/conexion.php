<?php
$host = "localhost";
$usuario = "root";
$password = "";
$bd = "pcm_sistemas";


$conexion = new mysqli($host, $usuario, $password, $bd);


$conexion->set_charset("utf8");


if ($conexion->connect_error) {
    die("Error crítico de conexión: " . $conexion->connect_error);
}
?>