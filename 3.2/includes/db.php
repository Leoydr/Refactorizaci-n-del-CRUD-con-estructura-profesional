<?php
$conexion = new mysqli("localhost","root","root","crud_estudiantes");

if($conexion->connect_error){
    die("Error: " . $conexion->connect_error);
}else{
    echo "Conectado";
}
?>