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
    try {
        $id = $_GET['id'];
        include('../../conexiones/conexionRim.php');
        $consul = "DELETE FROM equipo WHERE `equipo`.`id_equipo` = $id";
        if($conexion->connect_error){die("Error al conectar a la base de datos" .$conexion->connect_error );}
        
        $resultado = mysqli_query( $conexion, $consul );
        try {
            if($resultado){
                header('location: ../../pantallas/home.php');
            exit;
            }else {
                echo 
                "<script>
                    alert('Ha ocurrido un error. 
                    Verifique que el equipo no tenga registros asignados.');
                    window.location= '../../pantallas/home.php'
                 </script>";
                }
            }catch (\Throwable $th) {
                echo 
            "<script>
                alert('Ha ocurrido un error. 
                Verifique que el equipo no tenga registros asignados.');
                window.location= '../../pantallas/home.php'
             </script>";
            }
        // header('location: /inventarioti/pantallas/ingresarequipo.php');
    }catch (\Throwable $th) {
        echo $consul . "<br>" . $th->getMessage();
        $conexion = null;
    }
    $_SESSION['message'] = 'Elemento eliminado con exito';
    header('location: ../../pantallas/home.php');
    exit();
}
?>