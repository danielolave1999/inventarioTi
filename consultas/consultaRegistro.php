<?php 
    $consulta = "SELECT 	 
                    id,
                    serie_equipo.serie_equipo,
                    guia_despacho.guia_despacho,
                    guia_despacho.orden_compra,
                    tipo_equipo.nombre_tipo,
                    recinto.ubicacion,
                    servicios.nombre_servicio,
                    marcas.nombre_marca,
                    modelos.nombre_modelo,
                    equipo.fecha_registro,
                    recepciona,
                    entrega
                    FROM equipo
                    INNER JOIN serie_equipo ON equipo.id_serie_equipo = serie_equipo.id_serie_equipo
                    INNER JOIN guia_despacho ON equipo.id_guia_despacho = guia_despacho.id_guia_despacho
                    INNER JOIN tipo_equipo ON equipo.id_tipo_equipo= tipo_equipo.id_tipo_equipo
                    INNER JOIN recinto ON equipo.id_recinto = recinto.id_recinto
                    INNER JOIN servicios ON equipo.id_servicio = servicios.id_servicio
                    INNER JOIN marcas ON equipo.id_marca= marcas.id_marca
                    INNER JOIN modelos ON equipo.id_modelo = modelos.id_modelo
                ;
    ";


?>

