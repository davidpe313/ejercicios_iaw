<?php

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: error.php?error=id');
    exit;
}

$id = (int) $_GET['id'];

$host     = 'mysql';
$db       = 'siga';
$user     = 'sigauser';
$password = 'sigapassword';
$charset  = 'utf8mb4';

// Definición del Data Source Name (DSN)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opciones de configuración de PDO para manejo de errores y seguridad
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// Si la ejecucion dentro del bloque falla, va al catch
try {
    $pdo = new PDO($dsn, $user, $password, $options);

    $sql = "SELECT * FROM mercadona WHERE id = :id";
    $sentencia_preparada = $pdo->prepare($sql);

    $datos = [
        'id' => $id
    ];
    $sentencia_preparada->execute($datos);

    // Obtener la fila (false si no existe)
    $fila = $sentencia_preparada->fetch();
} catch (\Throwable $error) {
    echo 'Se ha producido un error, aquí más información: ';
    echo '<pre>' . var_export($error, true) . '</pre>';
    exit;
}

if ($fila == null) { // si no hay fila, el id no es de nadie
    header('Location: error.php?error=mercadona');
    exit;
}

//echo('<pre>' . var_export($fila,true) . '</pre>');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Mercadona</title>
</head>

<body>
    <h1>Detalle del Mercadona</h1>
    <h2>
        <a href="index.php">Volver</a>
    </h2>
    <table border="1">
        <tr>
            <td>#</td>
            <td>Direccion</td>
            <td>Localidad</td>
            <td>Fecha Nacimiento</td>
            <td>Encargado</td>
            <td>Telefono</td>
            <td>ingreso Anual</td>
            <td colspan="2">Acciones</td>
        </tr>
        <tr>
            <td><?= $fila['id'] ?></td>
            <td><?= $fila['direccion'] ?></td>
            <td><?= $fila['localidad'] ?></td>
            <td><?= $fila['fecha_apertura'] ?></td>
            <td><?= $fila['encargado'] ?></td>
            <td><?= $fila['telefono']?></td>
            <td><?= $fila['ingreso_anual'] ?></td>
            <td><a href="edit.php?id=<?= $fila['id'] ?>">Editar</a></td>
            <td><a href="delete.php?id=<?= $fila['id'] ?>">Borrar</a></td>

        </tr>
    </table>
</body>

</html>