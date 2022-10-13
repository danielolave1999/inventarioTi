<?php 
   include('../inventarioti/conexiones/conexionRim.php');
    include('./consultas/consultaTablaHome.php');
    include('./conexiones/conexionRim.php');
    $result = mysqli_query( $conexion, $consulta );
    while($row = mysqli_fetch_array($result)) { ?>
        <tr>
            <td> <?php echo $row[ 'id_orden_serie' ]; ?> </td>
            <td> <?php echo $row[ 'nombre_tipo' ]; ?> </td>
            <td> <?php echo $row[ 'ubicacion' ]; ?> </td>
            <td> <?php echo $row[ 'nombre_marca' ]; ?> </td>
            <td> <?php echo $row[ 'nombre_modelo' ]; ?> </td>
            <td> <?php echo $row[ 'nombre_servicio' ]; ?> </td>
            <td> <?php echo $row[ 'recepciona' ]; ?> </td>
            <td> <?php echo $row[ 'entrega' ]; ?> </td>
            <td> 
                <a id='delete' onclick="borrar()" href="../inventarioti/delete_task.php?id=<?php echo $row['id_equipo'];?>">
                <span class="material-symbols-outlined"> delete </span></a>
                <a href="../inventarioti/edit_task.php?id=<?php echo $row['id_equipo'];?>">
                <span class="material-symbols-outlined"> edit </span></a>
            </td>
        </tr>
        <?php }
?> 