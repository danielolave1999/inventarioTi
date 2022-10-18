<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Sistema de inventario</title>
    <!-- <--Bootstrap--> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    <!-- <--Fonts Icon-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <script src="http://10.7.120.220/Recursos/Scripts/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function(){
            
            $("#serie_equipo").keypress(function(event){
                event.preventDefault;
                $serie_equipo = document.getElementById('serie_equipo');
            $orden_compra = document.getElementById('orden_compra');
            $guia_despacho = document.getElementById('guia_despacho');
                if(event.which == 13){
                    if($("#orden_compra").val()=='' && $("#guia_despacho").val()==''){
                        alert("Debe indicar la orden de compra o la guia de despacho")
                        return false;
                    }
                    
                    let valor =  $serie_equipo, $orden_compra, $guia_despacho;
                        
                    if($(this).val()!=''){
                        console.log("hola\n");
                        $.ajax({
                        type: 'POST', 
                        url:  'getDatos.php',
                        data: "valor=" + valor,
                        success: function(response){
                            console.log(response)
                        }
                        });
                        $(this).val(""); 
                    }else{
                        alert("Debe indicar un valor válido")
                    }
                    
                    $(this).focus();
                    return false;
                }
            })
            $(".oc_serie_btn").click(function(event){
                event.preventDefault;
                if(event.which == 13){
                    if($("#orden_compra").val()=='' && $("#guia_despacho").val()==''){
                        alert("Debe indicar la orden de compra o la guia de despacho")
                        return false;
                    }
                    
                    var valor ={
                        prueba : 'valor del objeto'
                    }
                    if($(this).val()!=''){
                        console.log("hola\n");
                        $.ajax({
                        type: 'POST', 
                        url:  'getDatos.php',
                        data: "valor=" + valor,
                        success: function(response){
                            console.log(response)
                        }
                        });
                        $(this).val(""); 
                    }else{
                        alert("Debe indicar un valor válido")
                    }
                    
                    $(this).focus();
                    return false;
                }
            })
        })
    </script>
</head>
<body>
<!-- Navegación  -->
    <?php include('../templates/nav/navHome.php'); ?>
    
    <!-- CONTENEDOR  -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <div class="card card-body border border-primary">
                    <!-- FORMULARIO PARA EDITAR  -->
                    <?php
                        include('../formularios/formRegistrarSerie.php');
                    ?>
                </div>
            </div>
        </div>
            <div class=" col-md-12 mt-5  ">
                <table  class="table table-striped table-hover" >
                    <thead >
                        <?php 
                            // include('../inventarioTi/includes/consultaCount.php');
                            ?>
                        <tr >
                            <th>#</th>
                            <th>Serie</th>
                            <th>Orden de Compra</th>
                            <th>Guia despacho</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="table-group-divider">
                        <?php
                            include('../crud/mostrarRegistros/mostrarSerie.php');
                        ?>       
                    </tbody>
                </table>
            </div>
    </body>
    <script type="text/javascript"> const borrar =()=>{ 
        if (!confirm("¿Desea borrar este campo?")) { event.preventDefault();}};
    </script>

</html>