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

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edicion de Mercadona</title>
</head>
<body>
    <h1>Edicion de Mercadona</h1>
    <form action="update.php" method="post">
        <input type="hidden" name="id" value=<?= $id ?>>
        <label for="direccion">Direccion:</label>
        <input type="text"
               name="direccion"
               id="direccion"
               value="<?= $fila['direccion'] ?>"
               placeholder="Ej. Calle Acera del Darro, 98"
               required
               maxlength="150">
        <br>

        <label for="localidad">Localidad:</label>
        <input type="text"
               name="localidad"
               id="localidad"
               value="<?= $fila['localidad'] ?>"
               placeholder="Ej. Granada"
               required
               maxlength="100">
        <br>

        <label for="fecha_apertura">Fecha de apertura:</label>
        <input type="date"
               name="fecha_apertura"
               id="fecha_apertura"
               value="<?= $fila['fecha_apertura'] ?>"
               required>
        <br>

        <label for="encargado">Encargado:</label>
        <input type="text"
               name="encargado"
               id="encargado"
               value="<?= $fila['encargado'] ?>"
               placeholder="Ej. Pepe Gonzalez Ortiz"
               required
               maxlength="150">
        <br>


        <label for="telefono">Telefono:</label>
        <input type="text"
               name="telefono"
               id="telefono"
               value="<?= $fila['telefono'] ?>"
               maxlength="15">
        <br>

        <label for="ingreso_anual">Ingreso Anual:</label>
        <input type="number"
               name="ingreso_anual"
               id="ingreso_anual"
               value="<?= $fila['ingreso_anual'] ?>"
               step="0.01"
               min="0"
               max="999999999.99"
               required>
        <br>


        <button type="submit">Editar</button>
        <br>
        <a href="index.php">Volver al listado</a>

    </form>
</body>
</html>