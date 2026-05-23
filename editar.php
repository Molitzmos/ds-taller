<?php

require_once __DIR__ . '/modelo/auto.php';

$Id = $_GET['id'];

if ($_POST) {
    $Auto = new Auto();
    $Auto->Id = $Id;
    $Auto->Marca = $_POST['Marca'];
    $Auto->Modelo = $_POST['Modelo'];
    $Auto->Version = $_POST['Version'];
    $Auto->Modificar();

    header('Location: index.php');
    exit;
}

$a=new Auto();
$AutoActual = $a->BuscarPorId($Id);

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Editar Auto</title>
</head>
<body>
<h1>Editar Auto</h1>

<form method="post">
    <input type="hidden" name="Id" value="<?php echo $AutoActual->Id; ?>">
    <label>Marca
        <input type="text" name="Marca" value="<?= $AutoActual->Marca ?>">
    </label>
    <label>Modelo
        <input type="text" name="Modelo" value="<?= $AutoActual->Modelo ?>">
    </label>
    <label>Versión
        <input type="text" name="Version" value="<?= $AutoActual->Version ?>">
    </label>
    <button type="submit">Actualizar</button>
</form>

<p><a href="index.php">Volver al listado</a></p>
</body>
</html>
