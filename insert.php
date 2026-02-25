<?php

$conn = new mysqli("localhost", "root", "", "energy_meter_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$meter_no = $_GET['meter_no'];
$voltage = $_GET['voltage'];
$current = $_GET['current'];
$power   = $_GET['power'];
$energy  = $_GET['energy'];

$sql = "INSERT INTO meter_readings 
(meter_no, voltage, current, power, energy)
VALUES 
('$meter_no', '$voltage', '$current', '$power', '$energy')";

if ($conn->query($sql) === TRUE) {
    echo "Data Inserted Successfully";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>