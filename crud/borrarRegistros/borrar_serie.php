<?php
session_start();
?>
<script>
    // LLAMADA A LA FUNCION ALERTA 
    alerta();
    // FUNCION ALERTA 
    const alerta = () => {
        mensaje = confirm("¿Desea eliminar por completo este campo?");
    }
</script>
<?php
if (isset($_GET['id'])) {
    try {
        $id = $_GET['id'];
        var_dump($id);
        include('../../conexiones/conexionRim.php');
        $consul = "DELETE FROM orden_compra WHERE `orden_compra`.`id_guia_despacho` = $id";
        if ($conexion->connect_error) {
            die("Error al conectar a la base de datos" . $conexion->connect_error);
        }

        $resultado = mysqli_query($conexion, $consul);

        try {
            if ($resultado) {
                $consul2 = "DELETE FROM guia_despacho WHERE `guia_despacho`.`id_guia_despacho` = $id";
                if ($conexion->connect_error) {
                    die("Error al conectar a la base de datos" . $conexion->connect_error);
                }
                $resultado2 = mysqli_query($conexion, $consul2);
                if ($resultado2) {
                    header('location: /inventarioti/pantallas/ingresarSerie.php');
                    exit;
                }
            } else {
                echo
                "<script>
                    alert('Ha ocurrido un error. 
                    Verifique que la Serie no tenga registros asignados.');
                    window.location= '/inventarioti/home.php'
                 </script>";
            }
        } catch (\Throwable $th) {
            echo
            "<script>
                alert('Ha ocurrido un error. 
                Verifique que la Serie no tenga registros asignados.');
                window.location= '/inventarioti/home.php'
             </script>";
        }
    } catch (\Throwable $th) {
        echo $consul . "<br>" . $th->getMessage();
        $conexion = null;
    }
    $_SESSION['message'] = 'Elemento eliminado con exito';
    header('location: /inventarioti/pantallas/ingresarSerie.php');
    exit();
}
?>