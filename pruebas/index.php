<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- <--Bootstrap--> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    <!-- <--Fonts Icon-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>
<body>
<div class="container mt-5">
    <div class="col-md-5 mt-5">
    </div>
    <div class=" col-md-12 mt-5  ">
        <table  class="table table-striped table-hover" >
            <thead >
                <?php include('./consultaInventario.php') ?>
                <tr >
                    <th>#</th>     
                    <th>Serie</th>
                    <th>Recinto</th>
                    <th>Tipo equipo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
                <?php include('./mostrar.php'); ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>