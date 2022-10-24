<form class="d-grid gap-2" method="post">

<!-- CAMPO DEL ID  -->
<h4 class="d-flex justify-content-start mt-2"><strong>Editar una registro</strong></h4>

    <hr class="border  border-1 opacity-50">

    <div class="col ">
        <div class="form-group mb-4"> 
            <?php 
                include('../../consultas/consultaRegistro.php');
            ?>
            <label for="serie_equipo" class="control-label"><strong>Serie de Equipo</strong></label>
            <input type="text" id="serie" class="form-control" id="serie_equipo" name="serie_equipo" value="" placeholder="Edite la serie del equipo" disabled>
            <?php include('optionsEditar/serieOption.php');?>  

        </div> 
        <div class="form-group mb-4"> 
            <label for="marca" class="control-label"><strong>Marca</strong></label>
            <?php include('optionsEditar/marcaOption.php');?>  
        </div>    
        <div class="form-group mb-4"> 
            <label for="modelo" class="control-label"><strong>Modelo</strong></label>
            <?php include('optionsEditar/modeloOption.php');?>  
        </div>
        <div class="form-group mb-4"> 
            <label for="tipo_equipo" class="control-label"><strong>Tipo de equipo</strong></label>
            <?php include('optionsEditar/tipoEquipoOption.php');?>  
        </div>
        <div class="form-group mb-4"> 
            <label for="recinto" class="control-label"><strong>Recinto</strong></label>
            <?php include('optionsEditar/recintoOption.php');?>  
        </div>
        <div class="form-group mb-4"> 
            <label for="servicio" class="control-label"><strong>Servicio</strong></label>
            <?php include('optionsEditar/servicioOption.php');?>  
        </div>                
        <!-- CAMPO DE TIPO DEL EQUIPO  -->                              
        <div class="form-group mb-4"> 
            <label for="recepciona" class="control-label"><strong>Recepciona</strong></label>
            <input type="text" class="form-control" id="recepciona" name="recepciona" value="<?php echo $equipo['recepciona'] ?>" placeholder="Edite el tipo del producto">
        </div>    
        <div class="form-group mb-4"> 
            <label for="entrega" class="control-label"><strong>Entrega</strong></label>
            <input type="text" class="form-control" id="entrega" name="entrega" value="<?php echo $equipo['entrega'] ?>" placeholder="Edite el tipo del producto">
        </div>    
        <!-- BOTON  -->

        <span class="d-grid gap-2 d-md-flex"> 
                <button type="submit" class="btn btn-primary d-flex align-items-center" name="submit_registro" value="Guardar Cambios">
                    Guardar Cambios <span class="material-symbols-outlined"> save</span>
                </button>

            <a class="btn btn-primary d-flex align-items-center float-sm-end" href="../../pantallas/home.php">
                Ir al inicio <span class="material-symbols-outlined">home</span>
            </a>
        </span> 
    </div>    
</form>
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Editar una registro</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        ASDASDASD
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Understood</button>
      </div>
    </div>
  </div>
</div>