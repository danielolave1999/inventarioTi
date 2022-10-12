<?php

    if (isset($_POST['guardar_proveedor'])){
        include('../pantallas/ingresarproveedor.php');        
        
        try {
             // VARIABLES DEL FORMULARIO 
            $proveedor = $_POST['proveedor'];
            // $orden_compra = $_POST['orden_compra'];

            // CONEXION A BASE DE DATOS 
            $connect_sv = include '../conexiones/sv_local_connect.php';
            $dsn = 'mysql:host=' . $connect_sv['db']['host'] . ';dbname=' . $connect_sv['db']['name'];
            $conexion = new PDO($dsn, $connect_sv['db']['user'], $connect_sv['db']['pass'], $connect_sv['db']['options']);
            $conexion ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
                // INSERT A TABLA EQUIPO 
                $sql = "INSERT INTO m_rim.proveedores (nombre_proveedor) 
                        VALUES ('$proveedor')";
                
                if ($_POST['guardar_proveedor']!='') {
                    $conexion->exec($sql);
                    $lastIdEquipo = $conexion->lastInsertId();

                    }
                else {
                    echo '
                    <div class=" container alert alert-danger d-flex alert-dismissible fade show align-items-center" role="alert">
                        <strong>Error en losdatos.</strong> Verifique los campos y vuelva a intentarlo.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';
                }
                
                } catch (PDOException $e) {
                    echo $sql . "<br>" . $e->getMessage();
                    $conexion = null;
                }

    header('location: ../pantallas/ingresarproveedor.php');
    exit();
    
}

?>

   