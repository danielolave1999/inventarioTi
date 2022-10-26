 
  <?php  
    // VARIABLES 
    //   include('../../conexiones/conexionRim.php');


    //   include('../../pantallas/editar_registro.php');



    //   if(isset($_POST['submit_registro'])){
       
       
    //     try{
            
    //         $id = $_GET['id'];

    //         $sql = "SELECT * FROM m_rim.equipo where id_equipo = '$id'";
    //         $resultado = mysqli_query($conexion,$sql);

    //         $equipo = [
    //           "id_equipo" => $_GET['id'],
    //           "id_tipo_equipo" => $_POST['tipo_equipo'],
    //           "id_recinto" => $_POST['recinto'],
    //           "id_marca" => $_POST['marca'],
    //           "id_modelo" => $_POST['modelo'],
    //           "id_servicio" => $_POST['servicio'],
    //           "recepciona" => $_POST['recepciona'],
    //           "entrega" => $_POST['entrega']
    //         ];
    //         $updateSQL = "UPDATE equipo SET
    //           id_tipo_equipo = id_tipo_equipo,
    //           id_marca = id_marca,
    //           id_modelo = id_modelo,
    //           id_recinto = id_recinto,
    //           id_servicio = id_servicio,
    //           recepciona = recepciona,
    //           entrega = entrega
    //           WHERE id_equipo = $id";

    //         $resultado = mysqli_query($conexion,$updateSQL);
    //        if ($resultado) {
    //         echo "<script>
    //         alert('Datos actualizados');
    //         </script>";
    //       } else {
    //         echo "<script>
    //         alert('Datos no actualizados');
    //         </script>";
    //        }
           

    //     }catch(PDOException $error){
    //             echo 'error';
    //     }
    // }
    ?>
    <?php 
    // VARIABLES 
      $connect_sv = include '../../conexiones/sv_local_connect.php';
      $dsn = 'mysql:host=' . $connect_sv['db']['host'] . ';dbname=' . $connect_sv['db']['name'];
      $conexion = new PDO($dsn, $connect_sv['db']['user'], $connect_sv['db']['pass'], $connect_sv['db']['options']);
  
      $id = $_GET['id'];
      $sql = "SELECT * FROM m_rim.equipo where id_equipo = '$id'";
      $sentencia = $conexion->prepare($sql);
      $sentencia->execute();
      $equipo = $sentencia->fetch(PDO::FETCH_ASSOC);
      include('../../pantallas/editar_registro.php');

    if(isset($_POST['submit_registro'])){
      try{
          $equipo = [
            "id_equipo" => $_GET['id'],
            // "id_serie_equipo" => $_GET['serie_equipo'],
            "id_tipo_equipo" => $_POST['tipo_equipo'],
            "id_recinto" => $_POST['recinto'],
            "id_marca" => $_POST['marca'],
            "id_modelo" => $_POST['modelo'],
            "id_servicio" => $_POST['servicio'],
            "recepciona" => $_POST['recepciona'],
            "entrega" => $_POST['entrega']
          ];
          $updateSQL = "UPDATE equipo SET
            id_equipo = id_equipo,
            id_tipo_equipo = id_tipo_equipo,
            id_marca = id_marca,
            id_modelo = id_modelo,
            id_recinto = id_recinto,
            id_servicio = id_servicio,
            recepciona = recepciona,
            entrega = entrega
            WHERE id_equipo = ?";
         
    $consulta = $conexion->prepare($updateSQL);
    var_dump($consulta);
    echo '<br>';
    $consulta->execute([$equipo['id_equipo']]);
    var_dump($consulta);
                   
    $consulta = $sentencia->fetch(PDO::FETCH_OBJ);
    if ($consulta) {
      echo "<script>alert('Registro modificado');</script>";
    }else {
      echo "<script>alert('Registro NO modificado');</script>";
    }
  }catch(PDOException $error){
    echo 'error';
  }
}


?>