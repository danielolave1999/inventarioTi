<?php

    if (isset($_POST['save_task'])){
        include('includes/headerHome.php');        
        
        try {
            
             // VARIABLES DEL FORMULARIO 
            $serie_equipo = $_POST['id_serie_equipo'];
            $tipo_equipo = $_POST['tipo_equipo'];
            $marca = $_POST['marca'];
            $modelo = $_POST['modelo'];
            $recinto = $_POST['recinto'];
            $servicio = $_POST['servicio'];
            $recepciona = $_POST['recepciona'];
            $entrega = $_POST['entrega'];

            // CONEXION A BASE DE DATOS 
            $connect_sv = include './conexiones/sv_local_connect.php';
            $dsn = 'mysql:host=' . $connect_sv['db']['host'] . ';dbname=' . $connect_sv['db']['name'];
            $conexion = new PDO($dsn, $connect_sv['db']['user'], $connect_sv['db']['pass'], $connect_sv['db']['options']);
            $conexion ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
                // INSERT A TABLA EQUIPO 
                $sql = "INSERT INTO m_rim.equipo ( id_serie_equipo, id_tipo_equipo, id_marca, id_modelo, id_recinto, id_servicio, recepciona, entrega) 
                        VALUES ( '$serie_equipo', '$tipo_equipo', '$marca', '$modelo',  '$ubicacion',  '$servicio',  '$recepciona', '$entrega')
                        ";
                        
                
                // if ($_POST['serie_equipo']!='') {
                    $conexion->exec($sql);
                    $lastIdEquipo = $conexion->lastInsertId();

                    // }
                // else {
                //     echo '
                //     <div class=" container alert alert-danger d-flex alert-dismissible fade show align-items-center" role="alert">
                //         <strong>Error de autentificación.</strong> Verifique los campos y vuelva a intentarlo.
                //         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                //     </div>';
                // }
                
                } catch (PDOException $e) {
                    echo $sql . "<br>" . $e->getMessage();
                    $conexion = null;
                }

    header('location:home.php');
    exit();
    
}

?>

   