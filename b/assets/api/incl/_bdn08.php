<?php
$host = 'localhost';
$db   = 'dx_dbz01';
$user = 'jnw';
$pass = 'New_p4ss';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
	$pdo = new PDO($dsn, $user, $pass, $options); 
	//echo 'Connected ...';
} catch (PDOException $e) {
    die("DB Err..");
}


?>
