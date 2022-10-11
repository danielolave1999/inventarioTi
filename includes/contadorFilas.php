<?php 

if(!isset($_POST['filtrar_busqueda'])){

    try {
        include('./conexiones/conexionRim.php');
        $result_count = $conexion->query("SELECT COUNT(*) FROM `equipo`");
        $filas_count = $result_count->fetch_row();
        include('./consultas/consultaConFiltro.php');
        $result = mysqli_query($conexion,$consulta);
        $filas = mysqli_num_rows($result);
        echo "
                <style>
                    p{
                        font-size:1.2em;
                    }
                    code{ font-size:1.1em;

                </style>

                <hr>
                <div class='grid text-center' >
                    <div class='row'>
                        <div class='col-sm text-start'>
                            <p class='mb-0 ' > 
                                <strong>El número de filas actual es ( <code>$filas_count[0]</code> )</strong> 
                            </p>
                        </div>
                        <div id='div_hpm'class='col-sm text-center'>
                            <img src='../inventarioTi/img/logo_hpm_icon.png' alt='icono hpm' width='100px height='50px'>
                        </div>

                        <div class='col-sm text-end'>
                            <p class='mb-0'>
                                <strong>( <code>$filas_count[0]</code> ) Número total de registros </strong>
                            </p>
                        </div>            
                    </div>
                </div> 
                <hr>
            ";
        mysqli_free_result($result);
             }catch(PDOException $e){echo'error'.$e;}
            }
if(isset($_POST['filtrar_busqueda'])){
    include('./conexiones/conexionRim.php');
        $result_count = $conexion->query("SELECT COUNT(*) FROM `equipo`");
        $filas_count = $result_count->fetch_row();
        include('./consultas/consultaConFiltro.php');
        $result = mysqli_query($conexion,$consulta);
        $filas = mysqli_num_rows($result);
        echo "
                <style>
                    p{
                        font-size:1.2em;
                    }
                    code{ font-size:1.1em;

                </style>

                <hr>
                <div class='grid text-center' >
                    <div class='row'>
                        <div class='col-sm text-start'>
                            <p class='mb-0 ' > 
                                <strong>El número de filas actual es ( <code>$filas</code> )</strong> 
                            </p>
                        </div>
                        <div id='div_hpm'class='col-sm text-center'>
                            <img src='../inventarioTi/img/logo_hpm_icon.png' alt='icono hpm' width='100px height='50px'>
                        </div>

                        <div class='col-sm text-end'>
                            <p class='mb-0'>
                                <strong>( <code>$filas_count[0]</code> ) Número total de registros </strong>
                            </p>
                        </div>            
                    </div>
                </div> 
                <hr>
            ";
        mysqli_free_result($result);
}
?>