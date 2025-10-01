<?php

$host = 'localhost';
$db   = 'to_do_list';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // erros em forma de exceção
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // resultados como array associativo
    PDO::ATTR_EMULATE_PREPARES   => false,                  // usar prepares nativos do MySQL
];

try {
	$pdo = new PDO($dsn, $user, $pass, $options);
} catch(PDOException $e) {
	echo "Erro: " . $e->getMessage();
}