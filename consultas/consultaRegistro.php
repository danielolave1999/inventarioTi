<?php

$consulta = "SELECT
    e.id,
    e.serie_equipo,
    oc.orden_compra,
    gd.guia_despacho,
    pr.nombre_proveedor,
    tp.nombre_tipo,
    re.ubicacion,
    sv.nombre_servicio,
    ma.nombre_marca,
    mo.nombre_modelo,
    e.fecha_registro,
    e.recepciona,
    e.entrega
    from
    equipo e
    inner join guia_despacho gd on gd.id_guia_despacho = e.id_guia_despacho
    inner join oc_gd og on og.id_guia_despacho = gd.id_guia_despacho
    inner join orden_compra oc on oc.id_orden_compra = og.id_orden_compra
    inner join tipo_equipo tp on tp.id_tipo_equipo = e.id_tipo_equipo
    inner join recinto re on re.id_recinto = e.id_recinto
    inner join servicios sv on sv.id_servicio = e.id_servicio
    inner join marcas ma on ma.id_marca = e.id_marca
    inner join modelos mo on mo.id_modelo = e.id_modelo
    inner join proveedores pr on pr.id_proveedor = gd.id_proveedor;";
