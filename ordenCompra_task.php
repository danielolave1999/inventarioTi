<?php

    if (isset($_POST['oc_serie_btn'])){
        
        include('./ordenCompra.php');        
        try {
            
             // VARIABLES DEL FORMULARIO 
            $serie_equipo = $_POST['serie_equipo'];
            $orden_compra = $_POST['orden_compra'];

            // CONEXION A BASE DE DATOS 
            $connect_sv = include './conexiones/sv_local_connect.php';
            $dsn = 'mysql:host=' . $connect_sv['db']['host'] . ';dbname=' . $connect_sv['db']['name'];
            $conexion = new PDO($dsn, $connect_sv['db']['user'], $connect_sv['db']['pass'], $connect_sv['db']['options']);
            $conexion ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
                // INSERT A TABLA EQUIPO 
                $sql = "INSERT INTO orden_serie (serie_equipo, orden_compra) 
                        VALUES ('$serie_equipo', '$orden_compra');";
                    $respuesta = new stdClass();
                    $conexion->exec($sql);
                    $lastIdEquipo = $conexion->lastInsertId();
                    echo json_encode($respuesta);

                } catch (PDOException $e) {
                    echo $sql . "<br>" . $e->getMessage();
                    $conexion = null;
                }
    exit();
    
}

?>

   