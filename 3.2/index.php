<?php include("includes/db.php"); ?>
<?php include("includes/navbar.php"); ?>

<h3>Agregar estudiante</h3>

<form action="create.php" method="POST">
Nombre:<br>
<input type="text" name="nombre"><br>

Edad:<br>
<input type="number" name="edad"><br>

Carrera:<br>
<input type="text" name="carrera"><br>

Correo:<br>
<input type="email" name="correo"><br><br>

<button type="submit">Guardar</button>
</form>

<hr>

<h3>Lista</h3>

<table border="1">
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Edad</th>
<th>Carrera</th>
<th>Correo</th>
<th>Acciones</th>
</tr>

<?php
$resultado=$conexion->query("SELECT * FROM estudiantes");

while($row=$resultado->fetch_assoc()){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['nombre']; ?></td>
<td><?php echo $row['edad']; ?></td>
<td><?php echo $row['carrera']; ?></td>
<td><?php echo $row['correo']; ?></td>

<td>
<a href="edit.php?id=<?php echo $row['id']; ?>">Editar</a>
<a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
</td>
</tr>

<?php } ?>

</table>

<?php include("includes/footer.php"); ?>