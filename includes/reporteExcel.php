<?php 
        
    include('../vendor/autoload.php');
    include('../consultas/consultaConFiltro.php');
    include('../conexiones/conexionRim.php');
    use PhpOffice\PhpSpreadsheet\{Spreadsheet, IOFactory};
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
    $hojaActiva->getColumnDimension('D')->setWidth(10);
    $hojaActiva->setCellValue('D1','id_recinto');
    $fila = 2;
    while($filas = $resultado->fetch_assoc()){
        $hojaActiva->setCellValue('A'.$fila, $filas['id_equipo']);
        $hojaActiva->setCellValue('B'.$fila, $filas['serie_equipo']);
        $hojaActiva->setCellValue('C'.$fila, $filas['tipo_equipo']);
        $hojaActiva->setCellValue('D'.$fila, $filas['id_recinto']);
        $fila++;
    }
    $nombre = "registros.inventario_".date('Ymd') . ".xls";
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment;filename=$nombre");
    header('Cache-Control: max-age=0');

    $writer = IOFactory::createWriter($excel, 'Xls');
    $writer->save('php://output');
    exit;

    
?>