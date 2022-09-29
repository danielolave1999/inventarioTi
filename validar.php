<?php
    session_start();
    if (isset($_POST['submit_index'])) {
        try{
        $usuario = $_POST[ 'usuario' ];
        $usuario=md5( $_POST [ 'usuario' ] );
        $password=$_POST[ 'password' ];
        $password = md5 ( $_POST [ 'password' ] );
        
        $_SESSION['usuario'] = $usuario;
        $_SESSION['password'] = $password;
        
        
        // include( 'SistemaNancy/Db.php' );
        
        $conexion = mysqli_connect ( "10.7.120.72", "rim", "rim_7222", "m_rim" );
        if($conexion->connect_error){
            die("Error al conectar a la base de datos" .$conexion->connect_error );
        }
        //usuario: naguilar, contraseña: 1234
        
        $consulta = " SELECT * FROM usuarios where login='$usuario' and password ='$password'"; 

        $resultado = mysqli_query ( $conexion, $consulta );
        $datos = mysqli_num_rows($resultado);
            if ($datos) {
                header ( 'location:home.php' );
            } else {
                header ( 'location:index.php' );
                echo 'error en index validar';
                exit;
            }            
            // mysqli_free_result($resultado);
            // mysqli_close($conexion);
        }catch(PDOException $e )
        {echo 'error en index validar';}
    }
?>
