<?php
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
    $sql ="select * from mercadona";
    $sentencia_preparada = $pdo -> prepare($sql);
    $sentencia_preparada->execute();
} catch (\Throwable $error) {
    echo ('Se ha producido un error, aquí más informacion: ');
    echo ('<pre>' . var_export($error, true) . '</pre>');
};
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Mercadona</title>
</head>

<body>
    <h1>Lista de Mercadona</h1>
    <h2>
        <a href="create.php">Crear</a>
    </h2>
    <table border=1px>
        <tr>
            <td>#</td>
            <td>Localidad</td>
            <td>Direccion</td>
            <td colspan=3>Acciones</td>
        </tr>
        <?php
        while($fila = $sentencia_preparada->fetch()) {
            ?>
            <tr>
                <td><?= $fila['id'] ?></td>
                <td><?= $fila['localidad']?></td>
                <td><?= $fila['direccion']?></td>

                <td><a href="show.php?id=<?= $fila['id'] ?>">Ver</a></td>
                <td><a href="edit.php?id=<?= $fila['id'] ?>">Editar</a></td>
                <td><a href="delete.php?id=<?= $fila['id'] ?>">Borrar</a></td>
            </tr>
    <?php
    }
    ?>
    </table>
</body>

</html>