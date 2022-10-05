<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar un Registro</title>
    
    <!-- <--Bootstrap--> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    <!-- <--Fonts Icon-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>

<body>
    <!-- Navegación  -->
    <?php include('./nav/navHome.php'); ?>
    <!-- CONTENEDOR  -->
    <div class="container p-4">
        <div class="row">
            <div class="col-md-4">
                <div class="card card-body">
                    <!-- FORMULARIO PARA EDITAR  -->
                    <form class="d-grid gap-2" method="post">
                    <!-- CAMPO DEL ID  -->
                        <h4 class="d-flex justify-content-start mt-2"><strong>Editar un registro</strong></h4>
                        
                        <div class="form-group mb-4"> 
                            <label for="id_equipo" class="control-label"><strong>#</strong></label>
                            <input type="text" class="form-control" id="id_equipo" name="id_equipo" value="<?php echo $_GET['id'] ?>" disabled="true" >
                        </div>    
                        <!-- CAMPO DE SERIE  -->
                        <div class="form-group mb-4"> 
                            <label for="serie_equipo" class="control-label"><strong>Serie de Equipo</strong></label>
                            <input type="text" class="form-control" id="serie_equipo" name="serie_equipo" value="<?php echo $equipo['serie_equipo'] ?>" placeholder="Edite la serie del equipo">
                        </div>  
                        <!-- CAMPO DE RECINTO  -->
                        <div class="form-group mb-4"> 
                            <label for="n_recinto" class="control-label"><strong>Recinto</strong></label>
                            <!-- <input type="text" class="form-control" id="n_recinto" name="n_recinto"  value="<?php echo $equipo['id_recinto']?>" placeholder="Edite el recinto"> -->
                            <?php include('./options/recintosOptionForHome.php');?>  
                        </div>                    
                        <!-- CAMPO DE TIPO DEL EQUIPO  -->                              
                        <div class="form-group mb-4"> 
                            <label for="tipo_equipo" class="control-label"><strong>Tipo del equipo</strong></label>
                            <input type="text" class="form-control" id="tipo_equipo" name="tipo_equipo" value="<?php echo $equipo['tipo_equipo'] ?>" placeholder="Edite el tipo del producto">
                        </div>    
                        <!-- CAMPO DE ORDEN DE COMPRA  -->
                        <div class="form-group mb-4">
                            <label for="orden_compra" class="form-label"><strong>Orden de Compra</strong></label>
                            <input id="orden_compra" list="ordenes" name="orden_compra" rows="2" placeholder="Ingrese la orden de compra" class="form-control" value="<?php echo $equipo['oc'] ?>"></input>
                            <?php
                                include('./options/ocOptionForHome.php'); 
                                ?>
                        </div>                                                   
                        <!-- BOTON  -->
                        <span class="d-grid gap-2 d-md-flex"> 
                                <button type="submit" class="btn btn-primary d-flex align-items-center" name="submit" value="Guardar Cambios">
                                    Guardar Cambios <span class="material-symbols-outlined"> save</span>
                                </button>
                            <a class="btn btn-primary d-flex align-items-center float-sm-end" href="../inventarioti/home.php">
                                Regresar al inicio <span class="material-symbols-outlined">undo</span>

                            </a>
                        </span>     
                    </form>
                </div>
            </div>
            <div class="col-md-8">
            <h4 class="d-flex justify-content-start mt-2"><strong>  </strong></h4>
            <input type="button" value="refrescar" onclick="javascript:window.location.reload();"/>

            <table  class="table table-striped table-hover" >
                <thead >
                    <tr >
                        <th>#</th>     
                        <th>Serie</th>
                        <th>Recinto</th>
                        <th>Tipo equipo</th>
                        <th>Orden de compra</th>
                        <th>Fecha ingreso</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    <?php include('../inventarioTi/includes/filtrar.php'); ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.min.js" integrity="sha384-7VPbUDkoPSGFnVtYi0QogXtr74QeVeeIs99Qfg5YCF+TidwNdjvaKZX19NZ/e6oz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>

</html>
<script type="text/javascript">
    function reFresh(){
    location.reload(true)
    }
    /* Establece el tiempo 1 minuto = 60000 milliseconds. */
    window.setInterval("reFresh()",300000);
    // -->
</script>