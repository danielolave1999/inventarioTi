<?php 

$conexion = mysqli_connect ( "10.7.120.72", "rim", "rim_7222", "m_rim" );
if($conexion->connect_errno){
    echo 'Falló la conexion mysqli'. $conexion->connect_errno;
}
?>