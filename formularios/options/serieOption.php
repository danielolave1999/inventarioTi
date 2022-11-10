<?php 
    include('../conexiones/conexionRim.php');

    $consulta = "SELECT distinct id_guia_despacho, serie_equipo
    FROM m_rim.gd_serie  where serie_equipo != '' ORDER BY serie_equipo ASC;";
    $result = mysqli_query( $conexion, $consulta );
    echo "<select class='form-control' name='serie_equipo' id='series'>";
    echo "<option value=''>Seleccione la serie: </option> ";
    while($row = mysqli_fetch_array($result)) {
        echo "<option value='".$row[ 'id_guia_despacho' ]."'>".$row[ 'serie_equipo' ]." "."</option>";
    }
    echo "</select>";
?>