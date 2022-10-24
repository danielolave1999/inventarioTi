<?php 
    
    $consulta = "SELECT * FROM recinto";
    include('../../conexiones/conexionRim.php');
    $result = mysqli_query( $conexion, $consulta );
    echo "<select class='form-control' name='recinto' id='recintos'>";
    echo "<option value='".$equipo['id_recinto']."'>Seleccione un recinto: </option> ";
    while($row = mysqli_fetch_array($result)) {
        echo "<option value='".$row[ 'id_recinto' ]."'>".$row[ 'ubicacion' ] ." "."</option>";
    } 
    echo "</select>"
   
?>