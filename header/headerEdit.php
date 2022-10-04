<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar un Registro</title>
    
    <!-- <--Bootstrap--> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
</head>

<body>
    <!-- Navegación  -->
    <?php include('./nav/navHome.php'); ?>
    <!-- CONTENEDOR  -->
    <div class="container p-4">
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
                <input id="orden_compra" list="ordenes" name="orden_compra" rows="2" placeholder="Ingrese la orden de compra" class="form-control"></input>
                <?php
                    include('./options/ocOptionForHome.php'); 
                ?>
            </div>                                                   
            <!-- BOTON  -->
            <div class="form-group mb-4"> 
                <input type="submit" class="btn btn-primary" name="submit" value="Guardar Cambios">
                <a class="btn btn-primary" href="../inventarioti/home.php">Regresar al inicio</a>
            </div>     
        </form>
    </div>
</body>
</html>