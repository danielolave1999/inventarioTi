<?php 
    session_start();
    $conexion = mysqli_connect("localhost","root","","inventario2_db");
    $usuario = $_SESSION['usuario'];
    if(!isset($usuario)){
        header('location: index.php');
    }
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de inventario</title>
    
    <!-- <--Bootstrap--> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    
    <!-- <--Fonts Icon-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
  </head>

  <body>

    <!-- Navegación  -->
    <?php include('includes/navHome.php'); 

    ?>
    <!-- CONTENEDOR  NUEVO REGISTRO-->
    <div class="container mt-5">

        <div class="row">

            <div class="col-md-8">      

                <div class="card card-body ">

                    <!-- FORMULARIO DE REGISTRO  -->

                    <h4 class="mb-3"><strong>Ingrese un nuevo registro</strong></h4>
                        
                    <form class="d-grid gap-2" action="save_task.php"  method="POST" enctype="multipart/form-data">
                        <!-- REGISTRO DE SERIE  -->
                        <div class="form-group mb-4">
                            <label for="serie_equipo" class="form-label"><strong>Serie de equipo</strong></label>
                            <input id="serie_equipo" type="text" name="serie_equipo" class="form-control" placeholder="Ingrese la serie del equipo" autofocus>
                        </div>
                        <!-- REGISTRO DE RECINTO  -->
                        <div class="form-group mb-4">
                            <label for="ubicacion" list="ubicaciones" class="form-label"><strong>Recinto</strong></label><br>
                            <?php include('RecintosOption.php');?>  
                        </div>
                        <!-- REGISTRO DE EQUIPO  -->
                        <div class="form-group mb-4">
                            <label for="tipo_equipo" class="form-label"><strong>Tipo de equipo</strong></label>
                            <input id="tipo_equipo" list="ubicaciones" type="text" name="tipo_equipo" class="form-control" placeholder="Ingrese el tipo de equipo" >
                        </div>
                        <!-- REGISTRO DE OC  -->
                        <div class="form-group mb-4">
                            <label for="orden_compra" class="form-label"><strong>Orden de Compra</strong></label>
                            <input id="orden_compra" list="ordenes" name="orden_compra" rows="2" placeholder="Ingrese la orden de compra" class="form-control"></input>
                            <?php
                             include('ocOption.php'); 
                            ?>
                        </div>
                        
                        <!-- BOTON DE REGISTRO  -->
                        <input type="submit" class="btn btn-primary" name="save_task" value="Guardar registros">
                        
                    </form>

                </div>

            </div>
            <!-- COLUMNA FILTRAR  -->
            <div class="col-md-4 ">
           
                <div class="card card-body ">


                    <form method="post"  class="d-grid gap-2 form-group  ">

                        <h4 class="mb-3"><strong>Filtre un registro</strong></h4>

                        <!-- FITLTRADO DE SERIE  -->
                        <div class="mb-4">
                            <label for="serie_equipo" class="form-label"><strong>Serie de equipo</strong></label>
                            <input id="serie_equipo" type="text" name="serie_equipo" class="form-control" placeholder="Ingrese la serie del equipo" autofocus>                
                        </div>
                        <!-- FITLTRADO DE RECINTO  -->
                        <div class="form-group mb-4">
                            <label for="ubicacion" class="form-label"><strong>Recinto</strong></label><br>
                            <!-- <input id="ubicacion" list="ubicaciones" type="text" name="ubicacion" placeholder="Ingrese el recinto" class="form-control"> -->
                            <?php 
                            include('RecintosOption.php');?>  

                        </div>
                        <!-- FITLTRADO DE TIPO   -->
                        <div class="form-group mb-4">
                            <label for="tipo_equipo" class="form-label"><strong>Tipo de equipo</strong></label>
                            <input id="tipo_equipo" type="text" name="tipo_equipo" class="form-control" placeholder="Ingrese el tipo de equipo" >
                        </div>
                        <!-- FITLTRADO DE orden compra  -->
                        <div class="form-group mb-4">
                            <label for="orden_compra" class="form-label"><strong>Orden de Compra</strong></label>
                            <input id="orden_compra" list="ordenes" name="orden_compra" rows="2" placeholder="Ingrese la orden de compra" class="form-control"></input>
                            <?php
                             include('ocOption.php'); 
                            ?>

                        </div>
                        <!-- BOTON DE FILTRAR  -->
                        <input type="submit" name="filtrar_busqueda" class="btn btn-primary "value="Filtrar registros"></input>
                        <a href="includes/exportExcel.php" type="submit"  name="exportar_excel" class="btn bg-success btn-success"value="exportar_excel">Exportar a Excel</a>
                    </form>
                </div>
            </div>

            <!-- COLUMNA TABLA  -->
        <div class=" col-md-12 mt-5 ">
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
                    <?php include('filtrar.php');?>       
                </tbody>
            </table>
        </div>
            
    </div>
    <!-- JS EVENTO BORRAR  -->
    <script type="text/javascript"> const borrar =()=>{ 
        if (!confirm("¿Desea borrar este campo?")) { event.preventDefault();}};
    </script>

    

    </body>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.min.js" integrity="sha384-7VPbUDkoPSGFnVtYi0QogXtr74QeVeeIs99Qfg5YCF+TidwNdjvaKZX19NZ/e6oz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>

</html>