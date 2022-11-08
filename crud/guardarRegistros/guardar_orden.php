<?php

if (isset($_POST['oc_serie_btn'])) {

    try {
        // VARIABLES DEL FORMULARIO 
        $proveedor = $_POST['proveedor'];
        $guia_despacho = $_POST['guia_despacho'];
        $orden_compra = $_POST['orden_compra'];
        $data = file_get_contents("php://input");
        var_dump($guia_despacho, $orden_compra);
        if (!$guia_despacho and !$orden_compra) {
            echo "debe indicar parámetros necesarios";
            return false;
        }

        // CONEXION A BASE DE DATOS 
        include('../../conexiones/conexionRim.php');

        // INSERT A TABLA EQUIPO 
        $consulta = "INSERT INTO orden_compra (id_guia_despacho, orden_compra, id_proveedor ) 
                VALUES ('$guia_despacho','$orden_compra', '$proveedor');";
        
        if ($conexion->connect_error) {
            die("Error al conectar a la base de datos" . $conexion->connect_error);
        }

        $resultado = mysqli_query($conexion, $consulta);
        try {

            if ($resultado) {
                header('location: ../../pantallas/ingresarOrden.php');
                exit;
            }
        } catch (\Throwable $th) {
            echo '
                <div class=" container alert alert-danger d-flex alert-dismissible fade show align-items-center" role="alert">
                    <p><strong>Error en el registro.</strong><br> Compruebe que la serie no haya sido registrada anteriormente</p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
            header('location: ../../pantallas/ingresarOrden.php');
        }
    } catch (PDOException $e) {
        echo $sql . "<br>" . $e->getMessage();
        $conexion = null;
    }
    header('location: ../../pantallas/ingresarOrden.php');
    exit();

    // }
}
