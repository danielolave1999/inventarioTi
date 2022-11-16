<?php 
    include('../conexiones/conexionRim.php');

    $consulta = "SELECT distinct id_guia_despacho, MAX(serie_equipo) as serie_equipo
    FROM m_rim.gd_serie  where serie_equipo != '' group by serie_equipo;";
    $result = mysqli_query( $conexion, $consulta );
    echo "<select class='form-control' name='serie_equipo' id='series'>";
    echo "<option value=''>Seleccione la serie: </option> ";
    while($row = mysqli_fetch_array($result)) {
        echo "<option value='".$row[ 'serie_equipo' ]."'>".$row[ 'serie_equipo' ]."" .' - ( '.$row['id_guia_despacho'].' ) '." </option>";
    }
    echo "</select>";
?>