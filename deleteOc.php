<?php 
session_start();
    ?>
    <script>
        // LLAMADA A LA FUNCION ALERTA 
        alerta();
        // FUNCION ALERTA 
        const alerta=()=>{
            mensaje = confirm("¿Desea eliminar por completo este campo?");
        }
    </script>
    <?php    
if(isset($_GET['id'])){
    $id = $_GET['id'];
    include('./conexiones/conexionRim.php');
    
    ?>
    <?php
    
    $consulta = "DELETE FROM orden_serie WHERE `orden_serie`.`id_orden_serie` = $id";
    $result = mysqli_query( $conexion, $consulta );

        if(!$result){
            die( 'Consulta fallida');
        }
        $_SESSION['message'] = 'Elemento eliminado con exito';
        header('location: ../inventarioti/ordenCompra.php');
    }

?>