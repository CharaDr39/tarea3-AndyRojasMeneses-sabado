<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = 'localhost';
$user = 'root';          // profe, aqui debes de cambiar esto por tu usuario de MySQL, sino no sirve
$pass = '';              // lo mismo con la contraseña
$database = 'tienda_app';
$mysqli = new mysqli($host,$user,$pass,$database);
if($mysqli->connect_error){
    echo "<div class='alert alert-danger'>Error en la conexion a la base de datos</div>";
}else {
    $mysqli->set_charset('utf8mb4');
}
?>