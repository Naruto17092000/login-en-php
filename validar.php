<?php

include('db.php');

$USUARIO=$_POST['usuario'];
$PASSWORD=$_POST['password'];

$consulta = "SELECT* FROM Personal where usuario = '$USUARIO' and password ='$PASSWORD' ";
$resultado= mysqli_query($conexion, $consulta);

$filas=mysqli_num_rows($resultado);

if($filas){
    header("location:home.hmtl");

}else{
    include("index.html");
?>
<h1>ERROR DE AUTENTICACION</h1>
<?php

}
mysqli_free_result($resultado);
mysqli_close($conexion);

?>
