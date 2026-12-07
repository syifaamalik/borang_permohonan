<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "borang_permohonan";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Sambungan database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>