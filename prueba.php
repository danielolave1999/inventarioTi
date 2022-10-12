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

//         $(document).ready(function(){
//         $("serie_equipo").keypress(function(e){
//             e.preventDefault();
//             console.log('Hola');
//             var formulario = $("orden_compra").serializeArray();
//             var pb ={
//                 resultado : 'prueba 1',
//             }
//             $.ajax({
//             type: "POST",
//             dataType: 'json',
//             url: "getDatos.php",
//             data: JSON.stringify(pb),
//             })
//             });
// });

        $(document).ready(function(){
            $("serie_equipo").keypress(function(e){
            e.preventDefault();
            console.log('hola');
            $.ajax({
                url:"cargar.php",
                type:"POST",
                data:variable,
                success: function(){},
                error: function(){}
            });
        });
    });

    </script>
</head>
<body>
<!-- Navegación  -->
    <?php include('./nav/navHome.php'); ?>
    <!-- CONTENEDOR  -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-body border border-primary">
                    <!-- FORMULARIO PARA EDITAR  -->
                    
                    <form id="frm_registro_oc" class="d-grid gap-2" action="./ordenCompra_task.php" method="post">
                    <!-- CAMPO DEL ID  -->
                        <h4 class="d-flex justify-content-start mt-2"><strong>Registrar una Orden de compra</strong></h4>
                        <hr class="border  border-1 opacity-50">

                        <!-- CAMPO DE SERIE  -->
                        <div class="form-group mb-4">
                            <label for="orden_compra" class="form-label"><strong>Orden de Compra</strong></label>
                            <input id="orden_compra" list="ordenes" name="orden_compra" rows="2" placeholder="Ingrese la orden de compra" class="form-control" value="" required></input>
                            <?php
                                include('./options/ocOptionForHome.php'); 
                                ?>
                        </div>
                    
                        <!-- CAMPO DE ORDEN DE COMPRA  -->
                        <div class="form-group mb-4"> 
                            <label for="serie_equipo" class="control-label"><strong>Serie de Equipo</strong></label>
                            <input type="text" class="form-control" id="serie_equipo" name="serie_equipo" value="" placeholder="Ingrese la serie del equipo" required autofocus>
                        </div>                                             
                        <!-- BOTON  -->
                        <span class="d-grid gap-2 d-md-flex"> 
                                <button id="btn_guardar" type="submit" class="btn btn-primary d-flex align-items-center" name="oc_serie_btn" value="Guardar Cambios">
                                    Guardar Cambios <span class="material-symbols-outlined"> save</span>
                                </button>
                            <a class="btn btn-primary d-flex align-items-center float-sm-end" href="../inventarioti/home.php">
                                Regresar al inicio <span class="material-symbols-outlined">undo</span>
                            </a>
                        </span>     
                    </form>
                </div>
            </div>
            <div class="col-md-12 mt-5">
                <!-- <div class="card card-body border border-secondary ">
                     FORMULARIO PARA EDITAR  -->
                    <?php
                        // include('./formularios/formFiltrarOc.php');
                    ?>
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
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="table-group-divider">
                        <?php
                            include('./includes/filtrar_oc.php');
                        ?>       
                    </tbody>
                </table>
            </div>
    </body>
    <script type="text/javascript"> const borrar =()=>{ 
        if (!confirm("¿Desea borrar este campo?")) { event.preventDefault();}};
    </script>

</html>