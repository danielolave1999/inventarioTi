<?php 
    if(isset($_POST["orden_compra"]))
    {
        $orden_compra = $_POST["orden_compra"];
    $serie_equipo = $_POST["serie_equipo"];
    
    
    $connect_sv = include './conexiones/sv_local_connect.php';
    $dsn = 'mysql:host=' . $connect_sv['db']['host'] . ';dbname=' . $connect_sv['db']['name'];
    $conexion = new PDO($dsn, $connect_sv['db']['user'], $connect_sv['db']['pass'], $connect_sv['db']['options']);
    $conexion ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $consulta = "INSERT INTO orden_serie (serie_equipo, orden_compra) 
    VALUES ('$serie_equipo', '$orden_compra');";
    
    $conexion->exec($sql);
    
    $respuesta = new stdClass();
    
    if($conexion->query($consulta)){
        $respuesta->mensaje = "Se guardo correctamente";
    }
    else {
        $respuesta->mensaje = "Ocurrió un error";
    }
    echo json_encode($respuesta);
    
}
?>