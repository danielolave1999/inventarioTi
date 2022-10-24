<?php 
    
    $consulta = "SELECT * FROM marcas";
    $result = mysqli_query( $conexion, $consulta );
    echo "<select class='form-control' name='marca' id='marcas'>'";
    echo "<option value='".$equipo['id_marca']."'>Seleccione un recinto:</option>";
    while($row = mysqli_fetch_array($result)) {
        echo "<option value='".$row[ 'id_marca' ]."'>".$row[ 'nombre_marca' ] ." "."</option>";
    } 
    echo "</select>";
    print_r($result);
    var_dump($row);

    ?>
    ?>