<?php 
    $consulta = "SELECT 

    equipo.id,
    gd_serie.serie_equipo,
    orden_compra.orden_compra,
    gd.guia_despacho,
    tipo.nombre_tipo,
    rec.ubicacion,
    serv.nombre_servicio,
    marcas.nombre_marca,
    modelos.nombre_modelo,
    equipo.fecha_registro,
    equipo.recepciona,
    equipo.entrega
    
    from gd_serie
    
    left join guia_despacho gd on gd.id_guia_despacho = gd_serie.id_guia_despacho
    left join oc_gd on oc_gd.id_guia_despacho = gd.id_guia_despacho
    left join orden_compra on oc_gd.id_orden_compra = orden_compra.id_orden_compra
    left join equipo on equipo.serie_equipo = gd_serie.serie_equipo
    inner join tipo_equipo tipo on tipo.id_tipo_equipo = equipo.id_tipo_equipo
    inner join recinto rec on rec.id_recinto = equipo.id_recinto
    inner join servicios serv on serv.id_servicio = equipo.id_servicio
    inner join marcas on marcas.id_marca = equipo.id_marca
    inner join modelos on modelos.id_modelo = equipo.id_modelo
    
    
    
    ";


?>

