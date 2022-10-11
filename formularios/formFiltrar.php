<form method="post"  class="d-grid gap-2 form-group  ">

    <h4 class="d-flex justify-content-start mt-2"><strong>Filtrar un registro</strong></h4>
    <hr class="border  border-1 opacity-50">
    <!-- FITLTRADO DE SERIE  -->
    <div class="mb-4">
        <label for="serie_equipo" class="form-label"><strong>Serie de equipo</strong></label>
        <input id="serie_equipo" type="text" name="serie_equipo" class="form-control" placeholder="Ingrese la serie del equipo" autofocus>                
    </div>
    <!-- FITLTRADO DE RECINTO  -->
    <div class="form-group mb-4">
        <label for="ubicacion" class="form-label"><strong>Recinto</strong></label><br>
        <?php 
        include('./options/RecintosOptionForHome.php');?>  

    </div>
    <!-- FITLTRADO DE TIPO   -->
    <div class="form-group mb-4">
        <label for="tipo_equipo" class="form-label"><strong>Tipo de equipo</strong></label>
        <input id="tipo_equipo" type="text" name="tipo_equipo" class="form-control" placeholder="Ingrese el tipo de equipo" >
    </div>
    <!-- FITLTRADO DE orden compra  -->
    <!-- <div class="form-group mb-4">
        <label for="orden_compra" class="form-label"><strong>Orden de Compra</strong></label>
        <input id="orden_compra" list="ordenes" name="orden_compra" rows="2" placeholder="Ingrese la orden de compra" class="form-control"></input>
        <?php
            // include('./options/ocOptionForHome.php'); 
        ?>

    </div> -->
    <!-- BOTON DE FILTRAR  -->
    <span style="display: flex; justify-content: center">
        <span>
            <button type="submit" name="filtrar_busqueda" class="btn btn-primary "value="Filtrar registros">Filtrar busqueda <span class="material-symbols-outlined" style="vertical-align: middle"> search </span></button>
        </span>
        
    </span>
</form>