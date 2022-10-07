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
</head>
<body>
<!-- Navegación  -->
    <?php include('./nav/navHome.php'); ?>
    <!-- CONTENEDOR  -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-body">
                    <!-- FORMULARIO PARA EDITAR  -->
                    <form class="d-grid gap-2" action="./ordenCompra_task.php" method="post">
                    <!-- CAMPO DEL ID  -->
                        <h4 class="d-flex justify-content-start mt-2"><strong>Registrar una Orden de compra</strong></h4>
                        <!-- CAMPO DE SERIE  -->
                        <div class="form-group mb-4"> 
                            <label for="serie_equipo" class="control-label"><strong>Serie de Equipo</strong></label>
                            <input type="text" class="form-control" id="serie_equipo" name="serie_equipo" value="" placeholder="Ingrese la serie del equipo" required>
                        </div>  
    
                        <!-- CAMPO DE ORDEN DE COMPRA  -->
                        <div class="form-group mb-4">
                            <label for="orden_compra" class="form-label"><strong>Orden de Compra</strong></label>
                            <input id="orden_compra" list="ordenes" name="orden_compra" rows="2" placeholder="Ingrese la orden de compra" class="form-control" value="" required></input>
                            <?php
                                include('./options/ocOptionForHome.php'); 
                                ?>
                        </div>                                                   
                        <!-- BOTON  -->
                        <span class="d-grid gap-2 d-md-flex"> 
                                <button type="submit" class="btn btn-primary d-flex align-items-center" name="oc_serie_btn" value="Guardar Cambios">
                                    Guardar Cambios <span class="material-symbols-outlined"> save</span>
                                </button>
                            <a class="btn btn-primary d-flex align-items-center float-sm-end" href="../inventarioti/home.php">
                                Regresar al inicio <span class="material-symbols-outlined">undo</span>

                            </a>
                        </span>     
                    </form>
                </div>
            </div>
    </body>
</html>