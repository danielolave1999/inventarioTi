<?php 
    include('../conexiones/conexionRim.php');
    include('../consultas/consultaSerie.php');
    $result = mysqli_query( $conexion, $consulta );
    while($row = mysqli_fetch_array($result)) { ?>
        <tr>
            <td style="background-color: #ffdfd4;"> <?php echo $row[ 'id_orden_serie' ]; ?> </td>
            <td> <?php echo $row[ 'serie_equipo' ]; ?> </td>
            <td style="background:#F4F4F4;"> <?php echo $row[ 'orden_compra' ]; ?> </td>
            <td> <?php echo $row[ 'guia_despacho' ]; ?> </td>
            <td style="background-color: #ffdfd4;"> 
                <a id='delete' onclick="borrar()" href="../crud/borrarRegistros/borrar_serie.php?id=<?php echo $row['id_orden_serie'];?>">
                <span class="material-symbols-outlined"> delete </span></a>
                <!-- <a href="../crud/editarRegistros/editar_serie.php?id=<?php echo $row['id_orden_serie'];?>">
                <span class="material-symbols-outlined"> edit </span></a> -->
            </td>
        </tr>
        <?php }
?> 