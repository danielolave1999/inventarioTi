<?php 
    include('./consultaInventario.php');
    include('../conexiones/conexionRim.php');

    $result = mysqli_query( $conexion, $consulta );
    while($row = mysqli_fetch_array($result)) { ?>
        <tr>
            <td> <?php echo $row[ 'id_equipo' ]; ?> </td>
            <td> <?php echo $row[ 'id_orden_serie' ]; ?> </td>
            <td> <?php echo $row[ 'id_recinto' ]; ?> </td>
            <td> 
                <a id='delete' onclick="borrar()" href="../inventarioti/delete_task.php?id=<?php echo $row['id_equipo'];?>">
                <span class="material-symbols-outlined"> delete </span></a>
        
                <a href="../inventarioti/edit_task.php?id=<?php echo $row['id_equipo'];?>">
                <span class="material-symbols-outlined"> edit </span></a>
                <a href="../inventarioti/ordenCompra.php">
                    <span class="material-symbols-outlined"> open_in_new </span>
                </a>
            </td>
        </tr>
    <?php }?>