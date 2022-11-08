<?php 
    include('../conexiones/conexionRim.php');

    $consulta = "SELECT distinct id_serie_equipo, nombre_serie
    FROM m_rim.serie_equipo  where nombre_serie != '' ORDER BY nombre_serie ASC;";
    $result = mysqli_query( $conexion, $consulta );
    echo "<select class='form-control' name='serie_equipo' id='series'>";
    echo "<option value=''>Seleccione la serie: </option> ";
    while($row = mysqli_fetch_array($result)) {
        echo "<option value='".$row[ 'id_serie_equipo' ]."'>".$row[ 'nombre_serie' ]." "."</option>";
    }
    echo "</select>";
?>