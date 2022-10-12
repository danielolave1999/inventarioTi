<?php 

    $consulta = " SELECT distinct serie_equipo
    FROM m_rim.orden_serie where serie_equipo != 'null';";
    include('./conexiones/conexionRim.php');
    $result = mysqli_query( $conexion, $consulta );
    //echo "<select class='form-select' name='ubicacion' id='ubicacion'>";
    echo "<datalist class='form' name='serie_equipo' id='serie_equipo'>";
    while($row = mysqli_fetch_array($result)) {
        echo "<option value='".$row[ 'id_' ]."'>".$row[ 'oc' ]." (".$row['oc_proveedor'].")"."</option>";
    }
    echo "</datalist>";
?>