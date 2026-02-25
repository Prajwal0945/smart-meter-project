<?php
session_start();
include 'db.php';

$meter_no = $_SESSION['meter_no'];

$units = rand(100,300);
$rate = 6;
$total_amount = $units * $rate;
$month = date("F Y");

mysqli_query($conn,"INSERT INTO monthly_bill
(meter_no, month, total_units, total_amount, status)
VALUES
('$meter_no','$month','$units','$total_amount','Unpaid')");

header("Location: dashboard.php");
?>