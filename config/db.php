<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "revo_couture";
$port = 3306;

$conn = new mysqli($host,$user,$password,$dbname,$port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>