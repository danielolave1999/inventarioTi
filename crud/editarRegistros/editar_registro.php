<?php 
    
// if(
//     !isset($_POST["tipo_equipo"]) ||
//     !isset($_POST["recinto"]) ||
//     !isset($_POST["marca"]) ||
//     !isset($_POST["modelo"]) ||
//     !isset($_POST["servicio"]) ||
//     !isset($_POST["recepciona"]) ||
//     !isset($_POST["entrega"]) ||
//     !isset($_POST["id"]) 
// )exit();

// $connect_sv = include '../../conexiones/sv_local_connect.php';
// $dsn = 'mysql:host=' . $connect_sv['db']['host'] . ';dbname=' . $connect_sv['db']['name'];
// $conexion = new PDO($dsn, $connect_sv['db']['user'], $connect_sv['db']['pass'], $connect_sv['db']['options']);

// $equipo = array(
//     $id => $_POST["id"],
//     $tipo_equipo => $_POST["tipo_equipo"],
//     $recinto => $_POST["recinto"],
//     $marca => $_POST["marca"],
//     $modelo => $_POST["modelo"],
//     $servicio => $_POST["servicio"],
//     $recepciona => $_POST["recepciona"],
//     $entrega => $_POST["entrega"]
// );
// // include('../../pantallas/editar_registro.php');

// // $sentencia = $conexion->prepare("SELECT * FROM equipo where id_equipo = ?");
// // $sentencia->execute([$id]);
// // $equipo = $sentencia->fetch(PDO::FETCH_OBJ);

// $sentencia = $conexion->prepare("UPDATE equipo SET 
//                             id_tipo_equipo  = ?, 
//                             id_marca = ?, 
//                             id_modelo = ?, 
//                             id_recinto  = ?, 
//                             id_servicio  = ?, 
//                             recepciona  = ?, 
//                             entrega  = ? WHERE id_equipo  = ?;");

// $resultado = $sentencia->execute([$id_tipo_equipo, 
//                                 $id_marca, 
//                                 $id_modelo, 
//                                 $id_recinto, 
//                                 $id_servicio, 
//                                 $recepciona, 
//                                 $entrega,
//                                 $id]); 

// if($resultado === TRUE) echo "Cambios guardados";
// else echo "No se pudo actualizar. ";         
?>
<!doctype html>
<html>
<head>
  <title>Modificación de registro.</title>
</head>  
<body>
 
  <?php
    include('../../conexiones/conexionRim.php');
    // $id = $_REQUEST['id'];
    // var_dump($equipo->id);
    mysqli_query($conexion,"UPDATE equipo SET
                            id_marca=$_REQUEST[marca],
                            id_modelo=$_REQUEST[modelo],
                            id_tipo_equipo =$_REQUEST[tipo_equipo],
                            id_recinto=$_REQUEST[recinto],
                            id_servicio=$_REQUEST[servicio],
                            recepciona='$_REQUEST[recepciona]',
                            entrega='$_REQUEST[entrega]'
                            where id=$_REQUEST[id]") or
      die(mysqli_error($conexion));
 
    if($conexion){
      header('location: ../../pantallas/home.php');
      echo '
        <button type="button" class="btn btn-primary"   >
        Launch static backdrop modal
      </button>
      
      <!-- Modal -->
      <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              ...
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary">Understood</button>
            </div>
          </div>
        </div>
      </div>
      
        ';
        mysqli_close($conexion);
    }
    else{
        echo 'No se modificó los datos del registro';
    } 
 
  ?>  
</body>
</html>