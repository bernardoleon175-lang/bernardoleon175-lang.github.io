<?php

$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "formulario-deregistro";

$conex = mysqli_connect($host, $user, $password, $database);

if (!$conex) {
    die("Error de Conexión: " . mysqli_connect_error());
}

mysqli_set_charset($conex, "utf8mb4");
?>