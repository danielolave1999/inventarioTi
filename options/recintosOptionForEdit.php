<?php 
    
    $consulta = "SELECT * FROM recinto";
    include('./conexiones/conexionMysqli.php');
    $conexion;
    $result = mysqli_query( $conexion, $consulta );
    echo "<select class='form-control' name='n_recinto' id='ubicaciones'>";
    echo "<option value=''>Seleccione un recinto: </option> ";
    while($row = mysqli_fetch_array($result)) {
        echo "<option value='".$row[ 'id_recinto' ]."'>".$row[ 'ubicacion' ] ." (".$row['id_recinto'].")"."</option>";
    } 
    echo "</select>"
   
?>