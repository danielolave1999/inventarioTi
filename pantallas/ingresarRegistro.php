<?php 
    session_start();
    include('../conexiones/conexionRim.php');
    $usuario = $_SESSION['usuario'];
    if(!isset($usuario)){
        header('location: index.php');
    }
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Sistema de inventario</title>
    <!-- BOOTSTRAP 5 --> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <!-- GOOGLE ICONS -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <!-- CDN DataTable CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.css">
    <script src="https://kit.fontawesome.com/d59f14aa6e.js" crossorigin="anonymous"></script>
   <!-- JQUERY   -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <link rel="stylesheet" href="../css/styleNavHome.css">
    <link rel="stylesheet" href="../css/styleTabla.css">

  </head>
  <body>
    <div>
        <?php 
    
        include('../templates/nav/navHome.php');
    ?>
    </div>
    <!-- CONTENEDOR  NUEVO REGISTRO-->
    <div class="container-fluid col-md-6 mt-5">
        <div class="row">
            <div class="card card-body ">
                    <!-- FORMULARIO DE REGISTRO  -->
                    <?php include('../formularios/formRegistro.php') ?>
            </div>
        </div>
            <!-- COLUMNA TABLA  -->
        <div class="container col-md-12 mt-5  ">
            <?php 
                include('../includes/contadorFilas.php');
            ?>
             <?php 
                $where='';
                // $serie_equipo = $_POST['serie_equipof'];
                // $tipo_equipo = $_POST['tipo_equipo'];
                // $recinto = $_POST['recinto'];
                $consulta = "SELECT serie_equipo, nombre_tipo, ubicacion FROM tipo_equipo, orden_serie, recinto;";
                
                if(isset($_POST['buscar'])){
                    if(empty($_POST['serie_equipof']))
                    {
                        $where = "where serie_equipo like '".$serie_equipo."%'";

                    }elseif (empty($_POST['nombre_tipo'])) {
                        $where = "where nombre_tipo = '".$tipo_equipo."'";
                    }else {
                        $where = "where serie_equipo like '".$serie_equipo."%' and nombre_tipo = '".$tipo_equipo."'";
                    }
                }
            ?>
            <!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
  Launch static backdrop modal
</button> -->

<!-- Modal -->
<div class="modal fade modal-xl" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Editar una registro</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php include('../formularios/form_editar_registro.php') ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Understood</button>
      </div>
    </div>
  </div>
</div>
<script>
    $('editbtn').on('click', function (){
        $tr=$(this).closest('tr');
        let datos= $tr.children("td").map(function(){
            return ($this).text();
        });
        $('#serie_equipo').val(datos[0]);
        $('#marcas').val(datos[1]);
        $('#serie_equipo').val(datos[0]);
        $('#serie_equipo').val(datos[0]);
    });
    
</script>
       
<!-- <form id="form" name="form" method="POST"  action="index.php">
    marca
    <select name="buscar_marca" id="buscar_marca">
        <?php 
    //        $consulta = "SELECT * FROM marcas";
    //        include('../conexiones/conexionRim.php');
    //        $result = mysqli_query( $conexion, $consulta );

    //        if (!isset($_POST['buscar_marca'])){$_POST['buscar_marca'] = '';}
           
    //     if($_POST['buscar_marca'] != ''){ ?>
            
    //     <option value="<?php 
    // echo $_POST['buscar_marca']; ?>"> <?php
    //  echo $_POST['buscar_marca'] ?> </option>
    //     <?php
    //  } 
    //     echo "<option value=''>Elija una marca: </option> ";
    //     while($row = mysqli_fetch_array($result)) {
    //     echo "<option value='".$row[ 'id_marca' ]."'>".$row[ 'nombre_marca' ] ." (".$row['id_marca'].")"."</option>";
    // } 
    ?>
    </select>
</form> -->
            <table id="dataTable" class=" table-responsive" >
                
                <thead >
                    <tr >
                        <th>Serie Equipo</th>
                        <th>Orden Compra</th>
                        <th>Guia Despacho</th>
                        <th>Tipo</th>
                        <th>Recinto</th>
                        <th>Servicio</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Recepciona</th>
                        <th>Entrega</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody class="display">
                    <?php include('../crud/mostrarRegistros/mostrarRegistro.php');?>       
                </tbody>
            </table>
        </div>
    </div>
    <!-- JS EVENTO BORRAR  -->

    <script type="text/javascript"> 
         document.getElementById("btnEditar").addEventListener("click", (e)=>{
            e.preventDefault()
            $.ajax({
                type: "GET",
                url:"../consultas/consultaPorId.php?idEquipo="+197,
                data:"",
                success: function(response){
                    let data = $.parseJSON(response) 
                    document.getElementById("serie_equipo").value = data[0].id_equipo 
                    let marcaChange = document.getElementById("marcas").options.item(2).selected = data[0].nombre_marca;
                    let modeloChange = document.getElementById("modelos").options.item(2).selected = data[0].nombre_modelo;
                    
                    let tipo_equipo = document.querySelector("#tipo_equipo");
                    
                    tipo_equipo.addEventListener('change', () => {
                        let valorOption = tipo_equipo.value;
                        let optionSelect = tipo_equipo.options[tipo_equipo.selectedIndex];
                        
                    })
                    // let lenguaje = tipoChange.value;
                    // document.getSelection("tipo_equipo") = lenguaje; 

                    let recintoChange = document.getElementById("recintos").options.item(2).selected = data[0].ubicacion;
                    let ubicacionChange = document.getElementById("servicios").options.item(2).selected = data[0].nombre_servicio;
                    // let marcaChange = document.getElementById("marcas").value;
                    // let combo = document.getElementById("marcas") ;
                    // let selected = combo.options[combo.selectedIndex].value;
                    //  = data[0].nombre_marca 
                    // let recintoChange = document.getElementById("marcas").options.item(2).selected = data[0].nombre_marca;
                    // let marcaChange = document.getElementById("marcas").options.item(2).selected = data[0].nombre_marca;

                    document.getElementById("entrega").value = data[0].entrega 
                    document.getElementById("recepciona").value = data[0].recepciona 
                    // console.log(data.ID_EQUIPO);
                },
                error:function(error){
                    console.log(error);
                }
            })
         })   
    </script>
        <script src="../DataTables/Buttons-2.2.3/js/dataTables.buttons.min.js"></script>
        <script src="../DataTables/JSZip-2.5.0/jszip.min.js"></script>
        <script src="../DataTables/pdfmake-0.1.36/pdfmake.min.js"></script>
        <script src="../DataTables/Buttons-2.2.3/js/buttons.html5.min.js"></script>
        <!-- JQUERY -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>     .
        <!-- DATA TABLE  -->
        <script src="../DataTables/datatables.min.js"></script>
        <script src="../DataTables/DataTables-1.12.1/js/dataTables.bootstrap5.min.js"></script>
        <script src="../js/dataTable.js"></script>
    </body>
    <script type="text/javascript" charset="utf8" src="../DataTables/datatables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.min.js" integrity="sha384-IDwe1+LCz02ROU9k972gdyvl+AESN10+x7tBKgc9I5HFtuNz0wWnPclzo6p9vxnk" crossorigin="anonymous"></script>
</html>