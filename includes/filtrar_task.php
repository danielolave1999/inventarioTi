<?php 
   include('../inventarioti/vendor/autoload.php');
   include('consultaConFiltro.php');
   include('../inventarioti/conexiones/conexionRim.php');
   include('consultaConFiltro.php');
   include('./conexiones/conexionRim.php');
   use PhpOffice\PhpSpreadsheet\{Spreadsheet, IOFactory};

    // header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    // header("Content-Disposition: attachment;filename=$nombre");
    // header('Cache-Control: max-age=0');
if(isset($_POST['filtrar_busqueda']) && isset($_POST['filtrar_busqueda'])){
   
    try {
        
     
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
                    <span class="material-symbols-outlined"> edit</span></a>

                    <a href="../inventarioti/ordenCompra.php">
                    <span class="material-symbols-outlined"> open_in_new </span>
                </a>

                </td>
            </tr>
             <?php }}catch(PDOException $e){echo'error'.$e;}
             
 } else if(isset($_POST['exportar_excel'])){
    echo'Exportando...';
 
    $resultado = $conexion->query($consulta);
    $excel = new Spreadsheet();
    $hojaActiva = $excel->getActiveSheet();
    $hojaActiva->setTitle('Inventario');
    $hojaActiva->getColumnDimension('A')->setWidth(10);
    $hojaActiva->setCellValue('A1','id_equipo');
    $hojaActiva->getColumnDimension('B')->setWidth(10);
    $hojaActiva->setCellValue('B1','serie_equipo');
    $hojaActiva->getColumnDimension('C')->setWidth(15);
    $hojaActiva->setCellValue('C1','tipo_equipo');
    // $hojaActiva->getColumnDimension('D')->setWidth(10);
    // $hojaActiva->setCellValue('D1','oc');
    $hojaActiva->getColumnDimension('E')->setWidth(10);
    $hojaActiva->setCellValue('E1','id_recinto');
    // $hojaActiva->getColumnDimension('F')->setWidth(10);
    // $hojaActiva->setCellValue('F1','fecha_ingreso');
    $fila = 2;
    while($filas = $resultado->fetch_assoc()){
        $hojaActiva->setCellValue('A'.$fila, $filas['id_equipo']);
        $hojaActiva->setCellValue('B'.$fila, $filas['serie_equipo']);
        $hojaActiva->setCellValue('C'.$fila, $filas['tipo_equipo']);
        // $hojaActiva->setCellValue('D'.$fila, $filas['oc']);
        $hojaActiva->setCellValue('E'.$fila, $filas['id_recinto']);
        // $hojaActiva->setCellValue('F'.$fila, $filas['fecha_ingreso']);
        $fila++;
    }
    $nombre = "registros.inventario_".date('Ymd') . ".xlsx";

    $writer = IOFactory::createWriter($excel, 'Xlsx');
    $writer->save('php://output');
    exit;
}
 if (!isset($_POST['filtrar_busqueda'])) {
    
    include('consultaVacia.php');
    include('./conexiones/conexionRim.php');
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
        
                <a href="../inventarioti/edit_task.php?id=<?php echo $row['id_equipo'];?>">
                <span class="material-symbols-outlined"> edit </span></a>
                <a href="../inventarioti/ordenCompra.php">
                    <span class="material-symbols-outlined"> open_in_new </span>
                </a>
            </td>
        </tr>
        <?php }
 }
?> 