<?php 

       try {
        $filename = "registros.inventario_".date('Ymd') . ".xls";
        header("Content-Type: application/xls");
        header("Content-Disposition: attachment; filename='$filename'");
        ?>
        <table  class="table table-striped table-hover" >
            <thead >
                <tr >
                    <th>#</th>     
                    <th>Serie</th>
                    <th>Recinto</th>
                    <th>Tipo equipo</th>
                    <th>Orden de compra</th>
                    <th>Fecha ingreso</th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
        <?php 

    try {
        $serie_equipo = $_POST['serie_equipo'];
        $id_recinto = $_POST['n_recinto'];
        $tipo_equipo = $_POST['tipo_equipo'];
        $id_orden_compra = $_POST['orden_compra'];
        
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
            </tr>
            
             <?php }}catch(PDOException $e){echo'error'.$e;}



       } catch (\Throwable $th) {
            echo 'error export excel';
       }
       ?>