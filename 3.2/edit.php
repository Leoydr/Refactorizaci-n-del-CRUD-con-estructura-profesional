<?php include("includes/db.php"); ?>
<?php include("includes/navbar.php"); ?>

<?php
$id=$_GET['id'];
$resultado=$conexion->query("SELECT * FROM estudiantes WHERE id=$id");
$fila=$resultado->fetch_assoc();
?>

<h3>Editar estudiante</h3>

<form action="edit.php" method="POST">

<input type="hidden" name="id" value="<?php echo $fila['id']; ?>">

Nombre:<br>
<input type="text" name="nombre" value="<?php echo $fila['nombre']; ?>"><br>

Edad:<br>
<input type="number" name="edad" value="<?php echo $fila['edad']; ?>"><br>

Carrera:<br>
<input type="text" name="carrera" value="<?php echo $fila['carrera']; ?>"><br>

Correo:<br>
<input type="email" name="correo" value="<?php echo $fila['correo']; ?>"><br><br>

<button type="submit" name="actualizar">Actualizar</button>

</form>

<?php
if(isset($_POST['actualizar'])){

$id=$_POST['id'];
$nombre=$_POST['nombre'];
$edad=$_POST['edad'];
$carrera=$_POST['carrera'];
$correo=$_POST['correo'];

$sql="UPDATE estudiantes SET
nombre='$nombre',
edad='$edad',
carrera='$carrera',
correo='$correo'
WHERE id=$id";

$conexion->query($sql);

header("Location: index.php");
}
?>

<?php include("includes/footer.php"); ?>