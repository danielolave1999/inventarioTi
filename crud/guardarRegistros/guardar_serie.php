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

    $consulta0 = "SELECT 
                    gd.guia_despacho,
                    gs.serie_equipo,
                    prov.id_proveedor
                    
                    from gd_serie gs 
                    
                    inner join guia_despacho gd on gd.id_guia_despacho = gs.id_guia_despacho
                    
                    inner join proveedores prov on prov.id_proveedor = gd.id_proveedor
                    
                    where gs.serie_equipo = '$serie_equipo' and prov.id_proveedor = $proveedor and gd.guia_despacho = '$guia_despacho' );";

    if ($conexion->connect_error) {
        die("Error al conectar a la base de datos" . $conexion->connect_error);
    }

    $resultado0 = mysqli_query($conexion, $consulta0);

    print_r($resultado0);

    if ($fila = mysqli_fetch_row($resultado0) < 1) {
        echo 'FILA: ' . $fila . '';
        $consulta1 = "INSERT INTO guia_despacho ( guia_despacho, id_proveedor ) 
            VALUES ('$guia_despacho', '$proveedor');";
        echo $consulta1;
        if ($conexion->connect_error) {
            die("Error al conectar a la base de datos" . $conexion->connect_error);
        }

        $resultado1 = mysqli_query($conexion, $consulta1);

        if ($resultado1) {

            $consulta2 = "SELECT id_guia_despacho FROM guia_despacho WHERE guia_despacho = '" . $guia_despacho . "' and id_proveedor = '" . $proveedor . "'  ;";
            $resultado2 =  mysqli_query($conexion, $consulta2);
            if ($id_guia = mysqli_fetch_row($resultado2)) {

                $consulta4 = "INSERT INTO gd_serie ( serie_equipo, id_guia_despacho ) 
                            VALUES ( '$serie_equipo ', $id_guia[0] );";
                echo $consulta4;
                $resultado4 =  mysqli_query($conexion, $consulta4);
                echo $resultado4;
                if ($resultado4) {
                    header('location: ../../pantallas/ingresarSerie.php');
                    exit;
                }
            }
        }
    }
} catch (PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
    $conexion = null;
}
    
// }
