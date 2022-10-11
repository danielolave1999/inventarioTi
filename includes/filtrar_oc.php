<?php 
include('./conexiones/conexionRim.php');

if(isset($_POST['filtrar_busqueda_oc'])){
   
    try {
        include('./consultas/consultaOcConFiltro.php');
        $result = mysqli_query( $conexion, $consulta );
        while($row = mysqli_fetch_array($result)) { ?>
              <tr>
                <td> <?php echo $row[ 'id_orden_serie' ]; ?> </td>
                <td> <?php echo $row[ 'serie_equipo' ]; ?> </td>
                <td> <?php echo $row[ 'orden_compra' ]; ?> </td>
                <td> 
                    <a id='delete' onclick="borrar()" href="../inventarioti/delete_task.php?id=<?php echo $row['id_orden_serie'];?>">
                    <span class="material-symbols-outlined"> delete </span></a>
        
                    <a href="../inventarioti/edit_task.php?id=<?php echo $row['id_orden_serie'];?>">
                    <span class="material-symbols-outlined"> edit</span></a>

                    <a href="../inventarioti/ordenCompra.php">
                    <span class="material-symbols-outlined"> open_in_new </span>
                </a>

                </td>
            </tr>
             <?php }}catch(PDOException $e){echo'error'.$e;}
             
 } 
 if (!isset($_POST['filtrar_busqueda_oc'])) {
    
    include('./consultas/consultaOcVacia.php');
    $result = mysqli_query( $conexion, $consulta );
    while($row = mysqli_fetch_array($result)) { ?>
        <tr>
                <td> <?php echo $row[ 'id_orden_serie' ]; ?> </td>
                <td> <?php echo $row[ 'serie_equipo' ]; ?> </td>
                <td> <?php echo $row[ 'orden_compra' ]; ?> </td>
            <td> 
                <a id='delete' onclick="borrar()" href="../inventarioti/delete_task.php?id=<?php echo $row['id_orden_serie'];?>">
                <span class="material-symbols-outlined"> delete </span></a>
        
                <a href="../inventarioti/edit_task.php?id=<?php echo $row['id_orden_serie'];?>">
                <span class="material-symbols-outlined"> edit </span></a>
                <a href="../inventarioti/ordenCompra.php">
                    <span class="material-symbols-outlined"> open_in_new </span>
                </a>
            </td>
        </tr>
        <?php }
 }
?> 