<?php
$server = "localhost";
$database = "USERS_APPLICATIONS";
$username = "root";
$password = "";

$dsn = "mysql:host=$server;dbname=$database;charset=utf8mb4";

try {
    $conn = new PDO($dsn, $username, $password);
    //echo "Connected successfully";
} catch (PDOException $error) {
    echo $error;
}
