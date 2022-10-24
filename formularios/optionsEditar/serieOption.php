<?php 
    include('../../conexiones/conexionRim.php');

    $consulta = "SELECT distinct id_orden_serie, serie_equipo
    FROM m_rim.orden_serie where serie_equipo != '';";
    $result = mysqli_query( $conexion, $consulta );
    echo "<datalist class='form' name='serie_equipo' id='series'>";
    echo "<option value='".$equipo['id_orden_serie']."'></option> ";
    while($row = mysqli_fetch_array($result)) {
        echo "<option value='".$row[ 'id_orden_serie' ]."'>".$row[ 'serie_equipo' ]." (".$row['id_orden_serie'].")"."</option>";
    }
    echo "</datalist>";
    print_r($result);
?>