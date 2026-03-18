<?php
include("includes/db.php");

$nombre=$_POST['nombre'];
$edad=$_POST['edad'];
$carrera=$_POST['carrera'];
$correo=$_POST['correo'];

if($nombre!="" && $edad!="" && $carrera!="" && $correo!=""){

$sql="INSERT INTO estudiantes(nombre,edad,carrera,correo)
VALUES('$nombre','$edad','$carrera','$correo')";

$conexion->query($sql);
}

header("Location: index.php");
?>