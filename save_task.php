<?php

    if (isset($_POST['save_task'])){
        
        try {
            include('./conexiones/conexionRim.php');
            
             // VARIABLES DEL FORMULARIO 
            $serie_equipo = $_POST['serie_equipo'];
            $tipo_equipo = $_POST['tipo_equipo'];
            $marca = $_POST['marca'];
            $modelo = $_POST['modelo'];
            $recinto = $_POST['recinto'];
            $servicio = $_POST['servicio'];
            $recepciona = $_POST['recepciona'];
            $entrega = $_POST['entrega'];

                // INSERT A TABLA EQUIPO 
            $consulta = "INSERT INTO m_rim.equipo ( id_serie_equipo, id_tipo_equipo, id_marca, id_modelo, id_recinto, id_servicio, recepciona, entrega) 
                    VALUES ( '$serie_equipo', '$tipo_equipo', '$marca', '$modelo',  '$recinto',  '$servicio',  '$recepciona', '$entrega')";
            $consulta_tabla_orden_serie = "SELECT id_orden_serie from m_rim.orden_serie";  

            if($conexion->connect_error){
                die("Error al conectar a la base de datos" .$conexion->connect_error );
            }
            if($serie_equipo != $consulta_tabla_orden_serie){
                echo 'LA ID YA EXISTE';
            }
            $resultado = mysqli_query($conexion, $consulta);
            if (! $resultado) {
                echo "Error en la inserción: " . $mysqli->error;
            }else{
                echo '
                    <div class=" container alert alert-success d-flex alert-dismissible fade show align-items-center" role="alert">
                        <p>Se agregó un nuevo registro.</p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';
                include('home.php');
                exit;
                }

            // try {
            //     if (isset($resultado)) {
                    
                    
            // } }catch (\Throwable $th) {
            //     echo 'error en try';
            // }
               
                } catch (PDOException $e) {
                    echo $consulta . "<br>" . $e->getMessage();
                    $conexion = null;
                }
    exit();
}
?>

   