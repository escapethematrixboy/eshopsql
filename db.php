<?php
// db.php - připojení k DB přes mysqli
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db   = 'eshop';

$mysqli = mysqli_connect($host, $user, $pass, $db);
if (!$mysqli) {
    die('Chyba připojení: ' . mysqli_connect_error());
}
mysqli_set_charset($mysqli, 'utf8mb4');
?>