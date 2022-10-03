<?


try {
    $nombre = "registros.inventario_".date('Ymd') . ".xls";
    header("Content-type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename='$nombre'");
    header("Pragma: no-cache");
    header("Expires: 0");
    ?>
    <table  class="table table-striped table-hover" >
        <thead >
            <tr >
                <th>#</th>     
                <th><strong></strong>Serie</th>
                <th>Recinto</th>
                <th>Tipo equipo</th>
                <th>Orden de compra</th>
                <th>Fecha ingreso</th>
            </tr> 
        </thead>
        <tbody class="table-group-divider">
    <?php 
    try {
        include('consultaConFiltro.php');
        $consulta;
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
             <?php }

    }catch(PDOException $e){echo'error'.$e;}
} catch (\Throwable $th) {
    echo 'error export excel';
}
?>
  <a href="includes/exportExcel.php" type="submit"  name="exportar_excel" class="btn bg-success pl-1 btn-success"value="exportar_excel">
                                    Exportar a Excel <span class="material-symbols-outlined" style="vertical-align: middle"> download </span>
                                </a>