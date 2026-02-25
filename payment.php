<?php
session_start();
include 'db.php';

if(!isset($_SESSION['meter_no'])){
    header("Location: login.php");
    exit();
}

$meter_no = $_SESSION['meter_no'];
$name = $_SESSION['name'];

/* Get Latest Bill */
$result = mysqli_query($conn,"SELECT * FROM monthly_bill 
                              WHERE meter_no='$meter_no' 
                              ORDER BY id DESC LIMIT 1");

$bill = mysqli_fetch_assoc($result);

if(!$bill){
    echo "No bill found.";
    exit();
}

$amount = $bill['total_amount'];

/* UPI ID */
$upi_id = "8262959583@fam";

/* Proper Decimal Format (Very Important) */
$formatted_amount = number_format($amount,2,'.','');

/* Correct UPI Payment Link */
$upi_link = "upi://pay?pa=".$upi_id.
            "&pn=".urlencode($name).
            "&am=".$formatted_amount.
            "&cu=INR";

/* Working QR Generator */
$qr = "https://quickchart.io/qr?size=300&text=".urlencode($upi_link);

/* Confirm Payment */
if(isset($_POST['confirm'])){
    mysqli_query($conn,"UPDATE monthly_bill 
                        SET status='Paid' 
                        WHERE id='".$bill['id']."'");
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pay Bill</title>
<style>
body{
    text-align:center;
    font-family:Arial;
    background: linear-gradient(to right, #141e30, #243b55);
    padding-top:50px;
}
.card{
    background:white;
    padding:30px;
    width:360px;
    margin:auto;
    border-radius:12px;
    box-shadow:0 0 20px #00000050;
}
img{
    margin:20px 0;
}
button{
    padding:12px 25px;
    background:green;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}
button:hover{
    background:darkgreen;
}
.amount{
    font-size:26px;
    color:#e53935;
    font-weight:bold;
}
</style>
</head>
<body>

<div class="card">
<h2>⚡ Scan & Pay Electricity Bill</h2>

<p class="amount">₹ <?php echo $formatted_amount; ?></p>

<img src="<?php echo $qr; ?>" alt="QR Code">

<form method="post">
<button name="confirm">Payment Done</button>
</form>

</div>

</body>
</html>