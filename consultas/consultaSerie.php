<?php

$consulta = "SELECT 	 
guia_despacho.id_guia_despacho,
guia_despacho.guia_despacho,
serie_equipo.serie_equipo,
orden_compra.orden_compra
FROM gd_serie
inner JOIN guia_despacho ON gd_serie.id_guia_despacho = guia_despacho.id_guia_despacho
inner JOIN serie_equipo ON gd_serie.serie_equipo = serie_equipo.serie_equipo 
left JOIN orden_compra ON guia_despacho.id_proveedor = orden_compra.id_proveedor



	   				 ";

