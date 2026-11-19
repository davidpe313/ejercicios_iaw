<?php

$host     = 'mysql';
$db       = 'siga';
$user     = 'sigauser';
$password = 'sigapassword';
$charset  = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $password, $options);

    $sql = "CREATE TABLE IF NOT EXISTS mercadona (
                id BIGINT AUTO_INCREMENT PRIMARY KEY,
                direccion VARCHAR(150) NOT NULL,
                localidad VARCHAR(100) NOT NULL,
                fecha_apertura DATE NOT NULL,
                encargado VARCHAR(150) NOT NULL UNIQUE,
                telefono VARCHAR(15) NULL,
                ingreso_anual DECIMAL(12,2) DEFAULT 0,
                CONSTRAINT uq_direccion_localidad UNIQUE (direccion, localidad)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    $pdo->exec($sql);
    echo "Conexión exitosa. La tabla 'mercadona' se ha verificado o creado correctamente.";
} catch (\Throwable $error) {
    echo 'Se ha producido un error: ' . htmlspecialchars($error->getMessage());
}

?>