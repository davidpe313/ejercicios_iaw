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

    $mercadonas = [
        [
            'direccion'      => 'Calle Acera del Darro, 98',
            'localidad'      => 'Granada',
            'fecha_apertura' => '1999-01-01',
            'encargado'      => 'Example1',
            'telefono'       => null,
            'ingreso_anual'  => 30000,
        ],
        [
            'direccion'      => 'Camino de Ronda, 178',
            'localidad'      => 'Granada',
            'fecha_apertura' => '1999-01-01',
            'encargado'      => 'Example2',
            'telefono'       => null,
            'ingreso_anual'  => 30000,
        ],
        [
            'direccion'      => 'Avenida de América, 57',
            'localidad'      => 'Granada',
            'fecha_apertura' => '1999-01-01',
            'encargado'      => 'Example3',
            'telefono'       => null,
            'ingreso_anual'  => 30000,
        ],
    ];

    $sql = "INSERT INTO mercadona
            VALUES
                (NULL, :direccion, :localidad, :fecha_apertura, :encargado, :telefono, :ingreso_anual)";
    $sentencia_preparada = $pdo->prepare($sql);

    foreach ($mercadonas as $mercadona) {
        $sentencia_preparada->execute($mercadona);
    }

    echo 'Insert ok: ' . count($mercadonas) . ' registros insertados.';
} catch (\Throwable $error) {
    echo 'Se ha producido un error: ' . htmlspecialchars($error->getMessage());
}