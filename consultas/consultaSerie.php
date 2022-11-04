<?php 
    
$consulta = "SELECT 	 
guia_despacho.id_guia_despacho,
guia_despacho.serie_equipo,
orden_compra.orden_compra,
guia_despacho.guia_despacho
FROM orden_compra
right JOIN guia_despacho ON orden_compra.id_guia_despacho = guia_despacho.id_guia_despacho
	   				 ";


?>

