<?php 

$consulta = "SELECT * FROM inventario";
//     $consulta = "with filter AS( SELECT  '' id_equipo, '' id_recinto, '' id_orden_serie )  
 
//  select inventario.* from inventario, filter
 
//  where 
//  (
//      ((filter.id_equipo <> '') and (inventario.id_equipo = filter.id_equipo)) or 
//      ((filter.id_equipo = '') and (inventario.id_equipo <> ''))
//      )
//      and 
//      (
//          ((filter.id_recinto = 0) and (inventario.id_recinto <> 0)) or
//          ((filter.id_recinto > 0) and (inventario.id_recinto = filter.id_recinto))
//          )
//          and 
//          (
//              ((filter.id_orden_serie <> '') and (inventario.id_orden_serie = filter.id_orden_serie)) or 
//              ((filter.id_orden_serie = '') and (inventario.id_orden_serie <> ''))
// );";

?>