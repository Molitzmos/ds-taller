<?php 
    require_once 'modelo/auto.php';

    $p = new Auto();    
    $listAutos = $p->BuscarTodas();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de autos</title>
</head>
<body>
    <h1>Listado de autos</h1>
    <a href="agregar.php">Agregar nuevo auto</a>
    <br>
    <?php foreach ($listAutos as $a){ 
         echo 'Marca:' . $a->Marca . ' | Modelo: '.  $a->Modelo . ' | Versión: ' . $a->Version; ?>
         <a href="editar.php?id=<?php echo $a->Id; ?>">Editar</a> <hr>
     <?php    
     } ?>

</body>
</html>