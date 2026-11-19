<?php

// seeder: para poblar las tablas de mi aplicacion
// para disponer de datos iniciales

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

    if(!isset($_POST["id"])) {
        header('Location: error.php?=error=id');
        exit;
    }
    $id= $_POST["id"];
    $sql = "delete from mercadona where id = :id";
    $sentencia_preparada = $pdo->prepare($sql);
    $datos = [
        'id' => $id,
    ];
    $sentencia_preparada->execute($datos);

    // Redireccion si todo va bien
    header('Location: exito.php?ok=destroy');
    exit();
} catch (\Throwable $error) {
    header('Location: error.php?error=destroy');
}
?>