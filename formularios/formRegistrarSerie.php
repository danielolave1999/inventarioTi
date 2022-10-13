
<form id="frm_registro_oc" class="d-grid gap-2" action="../inventarioti/guardarRegistros/guardar_serie.php" method="post">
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
    <div class="form-group mb-4"> 
        <label for="guia_despacho" class="control-label"><strong>Guia de despacho</strong></label>
        <input type="text" class="form-control" id="guia_despacho" name="guia_despacho"  placeholder="Ingrese la guia de despacho" >
    </div>  

    <div class="form-group mb-4"> 
        <label for="serie_equipo" class="control-label"><strong>Serie de Equipo</strong></label>
        <input type="text" class="form-control" id="serie_equipo" name="serie_equipo"  placeholder="Ingrese la serie del equipo" required autofocus>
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