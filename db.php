<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "sql200.infinityfree.com";
$username = "if0_41241900";
$password = "Meter2026";
$dbname = "if0_41241900_energy";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>