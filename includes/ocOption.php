<?php 
    $consulta = "SELECT * FROM orden_compra";
    $conexion = mysqli_connect ( "localhost", "root", "", 'inventario2_db');
    $result = mysqli_query( $conexion, $consulta );
    //echo "<select class='form-select' name='ubicacion' id='ubicacion'>";
    echo "<datalist class='form' name='orden_compra' id='ordenes'>";
    while($row = mysqli_fetch_array($result)) {
        echo "<option value='".$row[ 'id_orden_compra' ]."'>".$row[ 'numero_orden' ]." (".$row['id_orden_compra'].")"."</option>";
    }
    echo "</datalist>"
?>