<?php
$mensaje = 'La acción no se ha ejecutado correctamente. En realidad no se que ha sido.';
if (isset($_GET['error'])) {
    $error = $_GET['error'];
    $mensajes = [
        'mercadona' => 'El mercadona no existe.',
        'id' => 'No ha llegado el id del mercadona',
        'destroy' => 'No se ha podido borrar el mercadona.',
        'datos' => 'Datos incompletos para dar de alta al mercadona.',
        'store' => 'No se ha podido guardar el mercadona.',
        'update' => 'Error a la hora de actualizar.'
    ];
    if (isset($mensajes[$error])) {
        $mensaje = $mensajes[$error];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error</title>
</head>
<body>
    <h1><?= $mensaje ?></h1>
    <br>
    <a href="index.php">Volver al listado</a>
</body>
</html>