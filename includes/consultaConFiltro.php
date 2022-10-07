<?php 
if(isset($_POST['filtrar_busqueda'])){
    
    $serie_equipo = $_POST['serie_equipo'];
    $id_recinto = $_POST['n_recinto'];
    $tipo_equipo = $_POST['tipo_equipo'];
    $oc = $_POST['orden_compra'];

    $consulta = "with filter AS( SELECT  '$serie_equipo' serie_equipo, '$id_recinto' id_recinto, '$tipo_equipo' tipo_equipo, '$oc' oc )  
 
 select equipo.* from equipo, filter
 
 where 
 (
     ((filter.serie_equipo <> '') and (equipo.serie_equipo = filter.serie_equipo)) or 
     ((filter.serie_equipo = '') and (equipo.serie_equipo <> ''))
     )
     and 
     (
         ((filter.id_recinto = 0) and (equipo.id_recinto <> 0)) or
         ((filter.id_recinto > 0) and (equipo.id_recinto = filter.id_recinto))
         )
         and 
         (
             ((filter.tipo_equipo <> '') and (equipo.tipo_equipo = filter.tipo_equipo)) or 
             ((filter.tipo_equipo = '') and (equipo.tipo_equipo <> ''))
             )
             and 
             (
                 ((filter.oc <> '') and (equipo.oc = filter.oc)) or 
                 ((filter.oc = '') and (equipo.oc <> ''))
                );";
            }
    

            else if(isset($_POST['exportar_excel'])){
                $serie_equipo = $_POST['serie_equipo'];
                $id_recinto = $_POST['n_recinto'];
                $tipo_equipo = $_POST['tipo_equipo'];
                $oc = $_POST['orden_compra'];
            
                $consulta = "with filter AS( SELECT  '$serie_equipo' serie_equipo, '$id_recinto' id_recinto, '$tipo_equipo' tipo_equipo, '$oc' oc )  
             
             select equipo.* from equipo, filter
             
             where 
             (
                 ((filter.serie_equipo <> '') and (equipo.serie_equipo = filter.serie_equipo)) or 
                 ((filter.serie_equipo = '') and (equipo.serie_equipo <> ''))
                 )
                 and 
                 (
                     ((filter.id_recinto = 0) and (equipo.id_recinto <> 0)) or
                     ((filter.id_recinto > 0) and (equipo.id_recinto = filter.id_recinto))
                     )
                     and 
                     (
                         ((filter.tipo_equipo <> '') and (equipo.tipo_equipo = filter.tipo_equipo)) or 
                         ((filter.tipo_equipo = '') and (equipo.tipo_equipo <> ''))
                         )
                         and 
                         (
                             ((filter.oc <> '') and (equipo.oc = filter.oc)) or 
                             ((filter.oc = '') and (equipo.oc <> ''))
                            );";
            }
?>