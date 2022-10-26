<?php 
include('../consultas/consultaRegistro.php');
$connect_sv = include '../conexiones/sv_local_connect.php';
$dsn = 'mysql:host=' . $connect_sv['db']['host'] . ';dbname=' . $connect_sv['db']['name'];
$conexion = new PDO($dsn, $connect_sv['db']['user'], $connect_sv['db']['pass'], $connect_sv['db']['options']);

$sentencia = $conexion->query($consulta);
$equipos = $sentencia->fetchAll(PDO::FETCH_OBJ);

        foreach($equipos as $equipo){ ?>
        <tr>
            <td style="background-color: #e5e8e8;" > <?php echo $equipo->id ?> </td>
            <td> <?php echo $equipo->serie_equipo ?> </td>
            <td> <?php echo $equipo->orden_compra ?> </td>
            <td> <?php echo $equipo->guia_despacho ?> </td>
            <td> <?php echo $equipo->nombre_tipo ?> </td>
            <td> <?php echo $equipo->ubicacion ?> </td>
            <td> <?php echo $equipo->nombre_servicio ?> </td>
            <td> <?php echo $equipo->nombre_marca ?> </td>
            <td> <?php echo $equipo->nombre_modelo ?> </td>
            <td> <?php echo $equipo->recepciona ?> </td>
            <td> <?php echo $equipo->entrega?> </td>
            <td> 
                <!-- <a id='delete' onclick="borrar()" href="../crud/borrarRegistros/borrar_registro.php?id=<?php 
                // echo $row['id_equipo']
                ;?>">
                <span class="material-symbols-outlined"> delete </span></a> -->
                <button class="btn_editar"><a class="editbtn" id="btn_editar"  data-bs-toggle="modal" data-bs-target="#staticBackdrop" href="../crud/editarRegistros/editar_registro.php?id=<?php echo $row['id_equipo'];?>">
                <span id="editar_icono" class="material-symbols-outlined"> edit </span></a></button>
                <button class="btn_editar"><a class="editbtn" id="btn_editar"  href="../pantallas/editar_registro.php?id=<?php echo $equipo->id ?>">
                <span id="editar_icono" class="material-symbols-outlined"> edit </span>E</a></button>
            </td>
        </tr>
        <?php }

?> 
