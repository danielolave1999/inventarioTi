<?php

    if (isset($_POST['save_task'])){
        include('includes/headerHome.php');        
        
        try {
            
             // VARIABLES DEL FORMULARIO 
            $serie_equipo = $_POST['serie_equipo'];
            $ubicacion = $_POST['n_recinto'];
            $tipo_equipo = $_POST['tipo_equipo'];
            $orden_compra = $_POST['orden_compra'];

            // CONEXION A BASE DE DATOS 
            $connect_sv = include './conexiones/sv_local_connect.php';
            $dsn = 'mysql:host=' . $connect_sv['db']['host'] . ';dbname=' . $connect_sv['db']['name'];
            $conexion = new PDO($dsn, $connect_sv['db']['user'], $connect_sv['db']['pass'], $connect_sv['db']['options']);
            $conexion ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
                // INSERT A TABLA EQUIPO 
                $sql = "INSERT INTO equipo (serie_equipo, tipo_equipo, id_orden_compra, id_recinto) 
                        VALUES ('$serie_equipo', '$tipo_equipo', '$orden_compra', '$ubicacion')";
                
                if ($_POST['serie_equipo']!='') {
                    $conexion->exec($sql);
                    $lastIdEquipo = $conexion->lastInsertId();

                    }
                else {
                    echo'Verifique los campos a ingresar';
                }
                
                } catch (PDOException $e) {
                    echo $sql . "<br>" . $e->getMessage();
                    $conexion = null;
                }

    header('location:home.php');
    exit();
    
}

?>

   