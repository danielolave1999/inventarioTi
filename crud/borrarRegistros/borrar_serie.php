|<?php
    session_start();
    ?>
<?php
if (isset($_GET['id']) && $_GET['serie']) {
    try {
        $id = $_GET['id'];
        $serie_equipo = $_GET['serie'];
        $id_orden_compra = $_GET['oc'];
        $proveedor = $_GET['prov'];

        include('../../conexiones/conexionRim.php');

        $consul = "DELETE FROM gd_serie WHERE serie_equipo = '$serie_equipo' and `id_guia_despacho` = $id;";
        if ($conexion->connect_error) {
            die("Error al conectar a la base de datos" . $conexion->connect_error);
        }
        $resultado = mysqli_query($conexion, $consul);

        if ($resultado) {
            $consul2 = "DELETE FROM guia_despacho WHERE `guia_despacho`.`id_guia_despacho` = $id";
            if ($conexion->connect_error) {
                die("Error al conectar a la base de datos" . $conexion->connect_error);
            }
            $resultado2 = mysqli_query($conexion, $consul2);
        }
        $consul4 = "SELECT id_orden_compra from orden_compra where orden_compra = $id_orden_compra";

        $resultado4 = mysqli_query($conexion, $consul4);

        if ($id_oc = mysqli_fetch_row($resultado4)) {

            // echo 'ECHO ID: ' . $id_oc[0];
            if ($resultado4) {

                $consul5 = "DELETE FROM oc_gd WHERE id_orden_compra = $id_oc[0] and = id_guia_despacho = " . $id;
                $resultado5 = mysqli_query($conexion, $consul3);
                var_dump($resultado3);
                echo '</br>';
                if ($resultado3) {

                    $consul3 = "DELETE FROM orden_compra WHERE `orden_compra`.`id_orden_compra` = $id_oc and = id_proveedor = " . $proveedor;

                    if ($conexion->connect_error) {
                        die("Error al conectar a la base de datos" . $conexion->connect_error);
                    }
                    $resultado3 = mysqli_query($conexion, $consul3);
                    header('location: /inventarioti/pantallas/ingresarSerie.php');
                    exit;
        echo $consul3;
                    
                }
                var_dump($resultado5);
            }
        }
        echo $consul;
        echo $consul2;
        echo $consul4;

    } catch (\Throwable $th) {
        echo $consul . "<br>" . $th->getMessage();
        $conexion = null;
    }
    
    // header('location: /inventarioti/pantallas/ingresarSerie.php');
    exit();
}
?>