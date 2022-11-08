<?php 
    
$consulta = "SELECT 	 
guia_despacho.id_guia_despacho,
guia_despacho.serie_equipo,
orden_compra.orden_compra,
guia_despacho.guia_despacho,
proveedores.nombre_proveedor

FROM orden_compra
inner  JOIN proveedores ON orden_compra.id_proveedor = proveedores.id_proveedor

right JOIN guia_despacho ON orden_compra.id_guia_despacho = guia_despacho.id_guia_despacho

	   				 ";
	// SELECT 	 
	// guia_despacho.id_guia_despacho,
	// guia_despacho.id_serie_equipo,
	// serie_equipo.nombre_serie,
	// orden_compra.orden_compra,
	// guia_despacho.guia_despacho
	// FROM orden_compra

	// inner JOIN guia_despacho ON orden_compra.id_guia_despacho = guia_despacho.id_guia_despacho
	// right JOIN serie_equipo ON orden_compra.id_guia_despacho = guia_despacho.id_serie_equipo

?>

