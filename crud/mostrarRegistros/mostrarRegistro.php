<?php 
    include('../../inventarioti/conexiones/conexionRim.php');
    include('../consultas/consultaRegistro.php');
    $result = mysqli_query( $conexion, $consulta);
    while($row = mysqli_fetch_array($result)) { ?>
        <tr>
            <td style="background-color: #e5e8e8;" > <?php echo $row[ 'id_equipo' ]; ?> </td>
            <td> <?php echo $row[ 'serie_equipo' ]; ?> </td>
            <td> <?php echo $row[ 'orden_compra' ]; ?> </td>
            <td> <?php echo $row[ 'guia_despacho' ]; ?> </td>
            <td> <?php echo $row[ 'nombre_tipo' ]; ?> </td>
            <td> <?php echo $row[ 'ubicacion' ]; ?> </td>
            <td> <?php echo $row[ 'nombre_servicio' ]; ?> </td>
            <td> <?php echo $row[ 'nombre_marca' ]; ?> </td>
            <td> <?php echo $row[ 'nombre_modelo' ]; ?> </td>
            <td> <?php echo $row[ 'recepciona' ]; ?> </td>
            <td> <?php echo $row[ 'entrega' ]; ?> </td>
            <td > 
                <!-- <a id='delete' onclick="borrar()" href="../crud/borrarRegistros/borrar_registro.php?id=<?php 
                // echo $row['id_equipo']
                ;?>">
                <span class="material-symbols-outlined"> delete </span></a> -->
                <button class="btn_editar"><a class="editbtn" id="btn_editar"  data-bs-toggle="modal" data-bs-target="#staticBackdrop" href="../crud/editarRegistros/editar_registro.php?id=<?php echo $row['id_equipo'];?>">
                <span id="editar_icono" class="material-symbols-outlined"> edit </span></a></button>
                <button class="btn_editar"><a class="editbtn" id="btn_editar"  href="../crud/editarRegistros/editar_registro.php?id=<?php echo $row['id_equipo'];?>">
                <span id="editar_icono" class="material-symbols-outlined"> edit </span>E</a></button>
            </td>
        </tr>
        <?php }

?> 
