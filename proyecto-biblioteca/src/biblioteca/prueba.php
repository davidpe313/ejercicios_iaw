<?php
    require __DIR__ . '/config/conexion.php';
    echo 'Conectado a MySQL ' . conectar()->query('SELECT VERSION()')->fetchColumn();
?>