<?php 

    $consulta = " SELECT distinct oc, oc_proveedor
    FROM m_rim.rim where oc != 'null' AND oc_proveedor != 'null';";
    include('../conexiones/conexionRim.php');
    $result = mysqli_query( $conexion, $consulta );
    //echo "<select class='form-select' name='ubicacion' id='ubicacion'>";
    echo "<datalist class='form' name='orden_compra' id='ordenes'>";
    while($row = mysqli_fetch_array($result)) {
        echo "<option value='".$row[ 'oc' ]."'>".$row[ 'oc' ]." (".$row['oc_proveedor'].")"."</option>";
    }
    echo "</datalist>";
?>