<?php 



if(isset($_POST['filtrar_busqueda'])){
    try{
        // $connect_sv = include ('sv_local_connect.php');
        // $dsn = 'mysql:host=' . $connect_sv['db']['host'] . ';dbname=' . $connect_sv['db']['name'];
        // $conexion = new PDO($dsn, $connect_sv['db']['user'], $connect_sv['db']['pass'], $connect_sv['db']['options']);
        // $conexion ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $serie_equipo = $_POST['serie_equipo'];
        $id_recinto = $_POST['n_recinto'];
        $tipo_equipo = $_POST['tipo_equipo'];
        $id_orden_compra = $_POST['orden_compra'];

    }catch(PDOException $e){echo'error'.$e;}

    try {
        
        $consulta = "with filter AS( SELECT  '$serie_equipo' serie_equipo, '$id_recinto' id_recinto, '$tipo_equipo' tipo_equipo, '$id_orden_compra' id_orden_compra )  

        select equipo.* from equipo, filter
        
        where 
        (
            ((filter.serie_equipo <> '') and (equipo.serie_equipo = filter.serie_equipo)) or 
            ((filter.serie_equipo = '') and (equipo.serie_equipo <> ''))
        )
        and 
        (
            ((filter.id_recinto = 0) and (equipo.id_recinto <> 0)) or
            ((filter.id_recinto > 0) and (equipo.id_recinto = filter.id_recinto))
        )
        and 
        (
            ((filter.tipo_equipo <> '') and (equipo.tipo_equipo = filter.tipo_equipo)) or 
            ((filter.tipo_equipo = '') and (equipo.tipo_equipo <> ''))
        )
        and 
        (
            ((filter.id_orden_compra <> '') and (equipo.id_orden_compra = filter.id_orden_compra)) or 
            ((filter.id_orden_compra = '') and (equipo.id_orden_compra <> ''))
        );";
        $conexion = mysqli_connect ( "localhost", "root", "", 'inventario2_db');
        $result = mysqli_query( $conexion, $consulta );
        while($row = mysqli_fetch_array($result)) { ?>
              <tr>
                <td> <?php echo $row[ 'id_equipo' ]; ?> </td>
                <td> <?php echo $row[ 'serie_equipo' ]; ?> </td>
                <td> <?php echo $row[ 'id_recinto' ]; ?> </td>
                <td> <?php echo $row[ 'tipo_equipo' ]; ?> </td>
                <td> <?php echo $row[ 'id_orden_compra' ]; ?> </td>
                <td> <?php echo $row[ 'fecha_ingreso' ]; ?> </td>
                <td> 
                     <a id='delete' onclick="borrar()" href="/inventarioTi/delete_task.php?id=<?php echo $row['id_equipo'];?>">
                     <span class="material-symbols-outlined"> delete </span></a>
            
                     <a href="/inventarioTi/edit_task.php?id=<?php echo $row['id_equipo'];?>">
                     <span class="material-symbols-outlined"> edit </span></a>
            
                </td>
                
            </tr>
            
             <?php }}catch(PDOException $e){echo'error'.$e;}
 } 
?> 