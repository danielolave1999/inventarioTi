<?php 
    
    $consulta = "SELECT * FROM recinto";
    include('../conexiones/conexionRim.php');
    $result = mysqli_query( $conexion, $consulta );
    echo "<select name='recinto' id='recintos' style='margin-left:20px;'>";
    echo "<option value=''>Seleccione un recinto: </option> ";

    while($row = mysqli_fetch_array($result)) {
        echo "<option value='".$row[ 'id_recinto' ]."'>".$row[ 'ubicacion' ] ." (".$row['id_recinto'].")"."</option>";
    } 
    echo "</select>"
   
?>