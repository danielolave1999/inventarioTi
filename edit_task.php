<?php 


    $resultado = [
        'error' => false,
        'mensaje' => ''
      ];

    if(isset($_POST['submit'])){
        try{
            
            $connect_sv = include 'includes/sv_local_connect.php';
            $dsn = 'mysql:host=' . $connect_sv['db']['host'] . ';dbname=' . $connect_sv['db']['name'];
            $conexion = new PDO($dsn, $connect_sv['db']['user'], $connect_sv['db']['pass'], $connect_sv['db']['options']);

            if($conexion){echo 'conectado al sistema';}

            $equipo = [
              "id_equipo"   => $_GET['id'],
              "serie_equipo" => $_POST['serie_equipo'],
              "id_recinto" => $_POST['n_recinto'],
              "tipo_equipo" => $_POST['tipo_equipo'],
              "id_orden_compra" => $_POST['orden_compra']
            ];

            $updateSQL = "UPDATE equipo SET
              serie_equipo = :serie_equipo,
              id_recinto = :id_recinto,
              tipo_equipo = :tipo_equipo,
              id_orden_compra = :id_orden_compra
              WHERE id_equipo = :id_equipo";
           
      $consulta = $conexion->prepare($updateSQL);
            // var_dump($consulta);
            // var_dump('ES ESTEEEEEEEEE');
      $consulta->execute($equipo);
        }catch(PDOException $error){
            echo '  error en submit';
        }
    }
    
    try {
      
        $connect_sv = include 'includes/sv_local_connect.php';
        $dsn = 'mysql:host=' . $connect_sv['db']['host'] . ';dbname=' . $connect_sv['db']['name'];
        $conexion = new PDO($dsn, $connect_sv['db']['user'], $connect_sv['db']['pass'], $connect_sv['db']['options']);
    
        $id = $_GET['id'];
        $updateSQL = "SELECT * FROM equipo  inner join recinto on recinto.id_recinto = equipo.id_recinto WHERE id_equipo = " . $id;
        $sentencia = $conexion->prepare($updateSQL);
        $sentencia->execute();
        $equipo = $sentencia->fetch(PDO::FETCH_ASSOC);
        
        if (!$equipo) {
          echo "Error";
          $resultado['error'] = true;
          $resultado['mensaje'] = 'No se ha encontrado el equipo';
        }
      
      } catch(PDOException $error) {
        $resultado['error'] = true;
        $resultado['mensaje'] = $error->getMessage();
      }


?>
<?php include('includes/headerEdit.php')?>