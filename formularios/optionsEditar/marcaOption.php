<?php 
    include('../../conexiones/conexionRim.php');
    $consulta = "SELECT * FROM marcas";
    $result = mysqli_query( $conexion, $consulta );
    echo "<select class='form-control' name='marca' id='marcas'>'";
    echo "<option value='0'>Seleccione una Marca:</option>";
    while($row = mysqli_fetch_array($result)) {
        if($equipo["id_marca"] == $row[ 'id_marca' ]){
            echo "<option value='".$row[ 'id_marca' ]."' selected>".$row[ 'nombre_marca' ] ." "."</option>";    
        }else{
            echo "<option value='".$row[ 'id_marca' ]."'>".$row[ 'nombre_marca' ] ." "."</option>";
        }
    } 
    
    echo "</select>";
    
    ?>