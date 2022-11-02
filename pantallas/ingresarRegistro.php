<?php include('../cerrarSesion/destruirSesion.php'); ?>
<!doctype html>
<html lang="es">
  <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title> Sistema de inventario</title>
        <!-- BOOTSTRAP 5 --> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.min.js" integrity="sha384-IDwe1+LCz02ROU9k972gdyvl+AESN10+x7tBKgc9I5HFtuNz0wWnPclzo6p9vxnk" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
        <!-- GOOGLE ICONS -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
        <!-- CDN DataTable CSS -->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.css">
        <!-- FONTS AWESOME  -->
        <script src="https://kit.fontawesome.com/d59f14aa6e.js" crossorigin="anonymous"></script>
    <!-- JQUERY   -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
        <link rel="stylesheet" href="../css/styleNavHome.css">
        <link rel="stylesheet" href="../css/styleTabla.css">
        <script src="//code.jquery.com/jquery-1.12.4.js"></script>
        <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> -->
        <!-- <script src="https://cdn.datatables.net/1.10.15/js/jquery.dataTables.min.js"></script> -->
        <!-- <link href="https://cdn.datatables.net/1.10.15/css/jquery.dataTables.min.css" rel="stylesheet"> -->
        <!-- CDN SELECCIONAR DATA TABLES  -->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/select/1.4.0/css/select.dataTables.min.css"/>
        <script type="text/javascript" src="https://cdn.datatables.net/select/1.4.0/js/dataTables.select.min.js"></script>
        <!-- BUTTONS PDF HTML EXCEL  -->
        <script src="../DataTables/Buttons-2.2.3/js/dataTables.buttons.min.js"></script>
        <script src="../DataTables/JSZip-2.5.0/jszip.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
        <script src="../DataTables/Buttons-2.2.3/js/buttons.html5.min.js"></script>
        <!-- DATA TABLE  -->
        <script src="../DataTables/DataTables-1.12.1/js/dataTables.bootstrap5.min.js"></script>
        <script src="../js/dataTable.js"></script>
        <script type="text/javascript" charset="utf8" src="../DataTables/datatables.js"></script>
        <!-- <script src="../js/dataSelect.js" ></script> -->

    
    </head>
<body>
        <div>
            <?php 
            include('../templates/nav/navHome.php');
            ?>
        </div>
    <!-- CONTENEDOR  NUEVO REGISTRO-->
        <div class="container-sm  mt-5">
            <div class="row">
                <div class="card card-body ">
                        <!-- FORMULARIO DE REGISTRO  -->
                        <?php include('../formularios/formRegistro.php') ?>
                </div>
            </div>
        </div>
            <!-- COLUMNA TABLA  -->
        <div class="container col-md-12 mt-5  ">
            <?php 
                include('../includes/contadorFilas.php');
            ?>
        </div>
        <div class="container col-md-8 mt-5 mb-5 border " style="border: 1px solid black; border-radius:5px;">
            <h4 class="text-center mt-3 h4"><strong>Filtrar</strong>  </h4>
            <table class="table  table-responsive" id="search">
                <span>
                    <div >
                        <td>Tipo</td>
                        <td id="search4"></td>
                    </div>
                    <div>
                        <td>Unidad</td>
                        <td id="search5"></td>

                    </div>
                </span>
                <td>Recinto</td>
                <td id="search6"></td>
                <td>Marca</td>
                <td id="search7"></td>
                <td>Modelo</td>
                <td id="search8"></td>
            </table>
        </div>
        <div class="container col-md-12 mt-5  ">
       
            <table id="dataTable" class="table  table-responsive mt-5" >
                <thead >
                    <tr  >
                        <th style="background-color: crimson;">#</th>
                        <th>Serie Equipo</th>
                        <th>Orden Compra</th>
                        <th>Guia Despacho</th>
                        <th>Tipo</th>
                        <th>Unidad</th>
                        <th>Recinto</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Fecha registro</th>
                        <th>Recepciona</th>
                        <th>Entrega</th>
                        <th style="background-color: crimson;">Acciones</th>
                    </tr>
                </thead>
                <tbody class="display">
                    <?php include('../crud/mostrarRegistros/mostrarRegistro.php');?>       
                </tbody>
            </table>
        </div>
    </body>
</html>

    <!-- <script type="text/javascript"> 
         document.getElementById("btn_editar").addEventListener("click", (e)=>{
            e.preventDefault()
            $.ajax({
                type: "GET",
                url:"../consultas/consultaPorId.php?idEquipo="+183,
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
    </script> -->
