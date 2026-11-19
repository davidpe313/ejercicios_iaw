<?php
$mensaje = 'La acción se ha ejecutado correctamente. En realidad no se que ha sido.';
if(isset($_GET['ok'])) {
    $ok=$_GET['ok'];
    $mensajes=[
        'destroy' => 'Se ha eleminado correctamente.',
        'store' => 'Se ha insertado correctamente',
        'update' => 'Se ha editado correctamente',
    ];
    if(isset($mensajes[$ok])){
        $mensaje = $mensajes[$ok];
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><?= $mensaje ?></h1>
    <br>
    <a href="index.php">Volver al listado</a>
</body>
</html>