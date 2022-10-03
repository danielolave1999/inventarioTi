<?php 
    $conexion = new mysqli('localhost','root','','inventario2_db');
    if($conexion->connect_errno){
        echo 'Falló la conexion mysqli'. $conexion->connect_errno;
    }
?>