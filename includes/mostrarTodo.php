<?php 
   include('contadorFilas.php');
   include('../inventarioti/conexiones/conexionRim.php');
   include('./conexiones/conexionRim.php');

if(isset($_POST['filtrar_busqueda'])){
   
    try {
        
        $result = mysqli_query( $conexion, $consulta );
        while($row = mysqli_fetch_array($result)) { ?>
              <tr>
                <td> <?php echo $row[ 'id_equipo' ]; ?> </td>
                <td> <?php echo $row[ 'serie_equipo' ]; ?> </td>
                <td> <?php echo $row[ 'id_recinto' ]; ?> </td>
                <td> <?php echo $row[ 'tipo_equipo' ]; ?> </td>
                <td> 
                    <a id='delete' onclick="borrar()" href="../inventarioti/delete_task.php?id=<?php echo $row['id_equipo'];?>">
                    <span class="material-symbols-outlined"> delete </span></a>
        
                    <a href="../pantallas/editar_registro.php?id=<?php echo $row['id_equipo'];?>">
                    <span class="material-symbols-outlined"> edit</span></a>
                </td>
            </tr>
             <?php }}catch(PDOException $e){echo'error'.$e;}
 } 
 if (!isset($_POST['filtrar_busqueda'])) {
    
    include('./consultas/consultaVacia.php');
    include('./conexiones/conexionRim.php');
    $result = mysqli_query( $conexion, $consulta );
    while($row = mysqli_fetch_array($result)) { ?>
        <tr>
            <td> <?php echo $row[ 'id_equipo' ]; ?> </td>
            <td> <?php echo $row[ 'nombre_equipo' ]; ?> </td>
            <td> <?php echo $row[ 'id_serie_equipo' ]; ?> </td>
            <td> <?php echo $row[ 'id_tipo_equipo' ]; ?> </td>
            <td> <?php echo $row[ 'id_recinto' ]; ?> </td>
            <td> <?php echo $row[ 'id_marca' ]; ?> </td>
            <td> <?php echo $row[ 'id_modelo' ]; ?> </td>
            <td> <?php echo $row[ 'id_servicio' ]; ?> </td>
            <td> <?php echo $row[ 'recepciona' ]; ?> </td>
            <td> <?php echo $row[ 'entrega' ]; ?> </td>
            <td> 
                <a id='delete' onclick="borrar()" href="../inventarioti/delete_task.php?id=<?php echo $row['id_equipo'];?>">
                <span class="material-symbols-outlined"> delete </span></a>
        
                <a href="../pantallas/editar_registro.php?id=<?php echo $row['id_equipo'];?>">
                <span class="material-symbols-outlined"> edit </span></a>

            </td>
        </tr>
        <?php }
 }
?> 