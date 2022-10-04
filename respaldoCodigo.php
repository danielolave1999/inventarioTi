<?php 
include('consultaVacia.php');
include('./conexiones/conexionRim.php');
$consulta;
$conexion;
$result = mysqli_query( $conexion, $consulta );
while($row = mysqli_fetch_array($result)) { ?>
      <tr>
        <td> <?php echo $row[ 'id_equipo' ]; ?> </td>
        <td> <?php echo $row[ 'serie_equipo' ]; ?> </td>
        <td> <?php echo $row[ 'id_recinto' ]; ?> </td>
        <td> <?php echo $row[ 'tipo_equipo' ]; ?> </td>
        <td> <?php echo $row[ 'oc' ]; ?> </td>
        <td> <?php echo $row[ 'fecha_ingreso' ]; ?> </td>
        <td> 
             <a id='delete' onclick="borrar()" href="../inventarioti/delete_task.php?id=<?php echo $row['id_equipo'];?>">
             <span class="material-symbols-outlined"> delete </span></a>
    
             <a href="../inventarioti/edit_task.php?id=<?php echo $row['id_equipo'];?>">
             <span class="material-symbols-outlined"> edit </span></a>
    
        </td>
    </tr>
    
     <?php }