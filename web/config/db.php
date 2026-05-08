<?php
$host = '173.249.58.29';
$db   = 'asix';
$user = 'dpm_admin';
$pass = 'BukovelUA';
$charset = 'utf8mb4';

// Crear objecte PDO per a la connexió a la base de dades

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$op = [
	PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
	PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
	$pdo = new PDO($dsn, $user, $pass, $op);
	echo "Conexión establecida correctamente!<br><br>";
} catch (\PDOException $e) {
	echo "Error en la conexión: " . $e->getMessage() . ".";
}
