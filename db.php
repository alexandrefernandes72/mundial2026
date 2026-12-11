<?php

$host = "127.0.0.1";
$user = "lei";
$password = "lssweb#26";
$database = "mundial2026_2304363";
$port = 3306;

$conn = new mysqli($host, $user, $password, $database, $port);

if ($conn->connect_error) {
    die("Erro na ligação: " . $conn->connect_error);
}

?>