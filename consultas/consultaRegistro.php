<?php 
    $consulta = "  SELECT 	 
    id,
    guia_despacho.serie_equipo,
    orden_compra.orden_compra,
    guia_despacho.guia_despacho,
    tipo_equipo.nombre_tipo,
    recinto.ubicacion,
    servicios.nombre_servicio,
    marcas.nombre_marca,
    modelos.nombre_modelo,
    fecha_registro,
    recepciona,
    entrega
    FROM equipo
    left JOIN guia_despacho ON equipo.id_serie_equipo = guia_despacho.id_guia_despacho
    INNER JOIN orden_compra ON equipo.id_serie_equipo = orden_compra.id_guia_despacho
    INNER JOIN tipo_equipo ON equipo.id_tipo_equipo= tipo_equipo.id_tipo_equipo
    INNER JOIN recinto ON equipo.id_recinto = recinto.id_recinto
    INNER JOIN servicios ON equipo.id_servicio = servicios.id_servicio
    INNER JOIN marcas ON equipo.id_marca= marcas.id_marca
    inner JOIN modelos ON equipo.id_modelo = modelos.id_modelo;
    ";


?>

