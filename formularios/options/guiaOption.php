<?php 
    include('../conexiones/conexionRim.php');

    $consulta = "SELECT id_guia_despacho, guia_despacho FROM guia_despacho where guia_despacho != '';";

    $result = mysqli_query( $conexion, $consulta );
    echo "<select class='form-control' name='guia_despacho' id='guia_despacho'>";
    echo "<option value=''>Seleccione la guía: </option> ";
    while($row = mysqli_fetch_array($result)) {
        echo "<option value='".$row[ 'id_guia_despacho' ]."'>".$row[ 'guia_despacho' ]." ".'('.$row['id_guia_despacho'].')'."</option>";
    }
    echo "</select>";
