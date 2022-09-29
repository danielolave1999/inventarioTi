<?php 
    // try{
    //     include('validar.php');
    //     $connect_sv = include('includes/sv_local_connect.php');
    //     $dsn = 'mysql:host=' . $connect_sv['db']['host'] . ';dbname=' . $connect_sv['db']['name'];
    //     $conexion = new PDO($dsn, $connect_sv['db']['user'], $connect_sv['db']['pass'], $connect_sv['db']['options']);
    //     $conexion ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //     // $contrasenia = $_SESSION['password'];
        
    //     $usuario = $_SESSION['usuario'];
        
    //         if(!isset($usuario)){
    //             header('index.php');
    //         }
    //     }catch(PDOException $error){
    //      echo '  error en login';
    // }

    // echo 'user: '.$usuario.'</br>';
    // echo  'password: '.$contrasenia;
    include('includes/headerHome.php');
?>