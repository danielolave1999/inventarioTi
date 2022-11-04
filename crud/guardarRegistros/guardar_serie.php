<?php

// if (isset($_POST['oc_serie_btn'])){
        
    try {
        // VARIABLES DEL FORMULARIO 
        $guia_despacho = $_GET['guia_despacho'];
        $serie_equipo = $_GET['serie'];
        $data = file_get_contents("php://input");
        var_dump($data);
        if(!$guia_despacho and !$serie_equipo){
            echo "debe indicar parámetros necesarios";
            return false;
        }

    // CONEXION A BASE DE DATOS 
    include('../../conexiones/conexionRim.php');
    
    // INSERT A TABLA EQUIPO 
    $consulta = "INSERT INTO guia_despacho (serie_equipo, guia_despacho) 
                VALUES ('$serie_equipo', '$guia_despacho');";
            // $respuesta = new stdClass();
            // echo json_encode($respuesta);

    if($conexion->connect_error){die("Error al conectar a la base de datos" .$conexion->connect_error );}

    $resultado = mysqli_query($conexion, $consulta);
        try {
            
            if ($resultado) {
                header('location: ../../pantallas/ingresarSerie.php');
            exit;
            }
        } catch (\Throwable $th) {
                echo '
                <div class=" container alert alert-danger d-flex alert-dismissible fade show align-items-center" role="alert">
                    <p><strong>Error en el registro.</strong><br> Compruebe que la serie no haya sido registrada anteriormente</p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
                header('location: ../../pantallas/ingresarSerie.php');
            }

    } catch (PDOException $e) {
        echo $sql . "<br>" . $e->getMessage();
        $conexion = null;
    }
    header('location: ../../pantallas/ingresarSerie.php');
    exit();
    
// }

?>

   