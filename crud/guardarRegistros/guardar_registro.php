<?php

try {
    include('../../conexiones/conexionRim.php');
    // VARIABLES DEL FORMULARIO 
    $serie_equipo = $_GET['serie_equipo'];
    $tipo_equipo = $_GET['tipo_equipo'];
    $marca = $_GET['marca'];
    $modelo = $_GET['modelo'];
    $recinto = $_GET['recinto'];
    $servicio = $_GET['servicio'];
    $recepciona = $_GET['recepciona'];
    $entrega = $_GET['entrega'];
    $id_guia_despacho = $_GET['id_guia'];

    $consulta0 = "SELECT serie_equipo from equipo as e where exists
                    (select * from equipo as e where e.serie_equipo = '$serie_equipo' and e.id_guia_despacho = $id_guia_despacho);";
    if ($conexion->connect_error) {
        die("Error al conectar a la base de datos" . $conexion->connect_error);
    }

    $resultado0 = mysqli_query($conexion, $consulta0);

    if ($fila = mysqli_fetch_row($resultado0) < 1) {

        $consulta1 = "INSERT INTO m_rim.equipo ( serie_equipo, id_tipo_equipo, id_marca, id_modelo, id_recinto, id_servicio, recepciona, entrega, id_guia_despacho) 
                            VALUES ( '$serie_equipo' , $tipo_equipo, $marca, $modelo,  $recinto,  $servicio,  '$recepciona', '$entrega', $id_guia_despacho)";
        if ($conexion->connect_error) {
            die("Error al conectar a la base de datos" . $conexion->connect_error);
        }

        try {
            $resultado1 = mysqli_query($conexion, $consulta1);
            if ($resultado1) {
                header('location: ../../pantallas/Home.php');
                exit;
            }
        } catch (\Throwable $th) {
            $th;
        }
    } else {
        echo '<script>
                alert("Esta serie ya tiene un registro");
                window.location.replace("../../pantallas/home.php");
            </script>';
    }
} catch (PDOException $e) {
    echo $consulta . "<br>" . $e->getMessage();
    $conexion = null;
}
