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
    $conexion;
    
    ?>

    <?php
    
    $consul = "DELETE FROM equipo WHERE `equipo`.`id_equipo` = $id";
    $result = mysqli_query( $conexion, $consul );

        if(!$result){
            die( 'Consulta fallida');
        }
        $_SESSION['message'] = 'Elemento eliminado con exito';
        header('location: ../inventarioTi/home.php');
    }

?>