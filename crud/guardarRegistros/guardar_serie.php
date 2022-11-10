<?php

// if (isset($_POST['oc_serie_btn'])){

try {
    // VARIABLES DEL FORMULARIO 
    $proveedor = $_GET['proveedor'];
    $guia_despacho = $_GET['guia_despacho'];
    $serie_equipo = $_GET['serie'];
    $data = file_get_contents("php://input");

    if (!$guia_despacho and !$serie_equipo and !$proveedor) {
        echo "debe indicar parámetros necesarios";
        return false;
    }

    include('../../conexiones/conexionRim.php');


    $consulta1 = "INSERT INTO serie_equipo ( serie_equipo ) 
                        VALUES ('$serie_equipo');";
    if ($conexion->connect_error) {
        die("Error al conectar a la base de datos" . $conexion->connect_error);
    }

    $resultado1 = mysqli_query($conexion, $consulta1);

    if ($resultado1) {

        $consulta2 = "INSERT INTO guia_despacho ( guia_despacho, id_proveedor ) 
                            VALUES ('$guia_despacho', '$proveedor');";

        if ($conexion->connect_error) {
            die("Error al conectar a la base de datos" . $conexion->connect_error);
        }

        $resultado2 = mysqli_query($conexion, $consulta2);

        if ($resultado2) {

            $consulta3 = "SELECT id_guia_despacho FROM guia_despacho WHERE guia_despacho = '".$guia_despacho."';";
            $resultado3 =  mysqli_query($conexion, $consulta3);
            $id_guia = mysqli_fetch_row($resultado3);

            $consulta4 = "INSERT INTO gd_serie ( serie_equipo, id_guia_despacho ) 
            VALUES ('".$serie_equipo."', ".$id_guia[0].");";
            $resultado4 =  mysqli_query($conexion, $consulta4);

            if ($resultado4) {
                header('location: ../../pantallas/ingresarSerie.php');
                exit;
            }
        }
    }
} catch (PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
    $conexion = null;
}
    
// }
