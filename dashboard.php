<?php
session_start();
include 'db.php';

if(!isset($_SESSION['meter_no'])){
    header("Location: login.php");
    exit();
}

$name = $_SESSION['name'];
$meter_no = $_SESSION['meter_no'];

/* Latest Reading */
$r = mysqli_query($conn,"SELECT * FROM meter_readings 
                         WHERE meter_no='$meter_no' 
                         ORDER BY id DESC LIMIT 1");
$reading = mysqli_fetch_assoc($r);

/* Latest Bill */
$b = mysqli_query($conn,"SELECT * FROM monthly_bill 
                         WHERE meter_no='$meter_no' 
                         ORDER BY id DESC LIMIT 1");
$bill = mysqli_fetch_assoc($b);

/* If no bill */
if(!$bill){
    $bill['total_units'] = 0;
    $bill['total_amount'] = 0;
    $bill['status'] = "No Bill";
}

/* UPI Setup */
$upi_id = "8262959583@fam";
$amount = $bill['total_amount'];
$formatted_amount = number_format($amount,2,'.','');

$upi_link = "upi://pay?pa=".$upi_id.
            "&pn=".urlencode($name).
            "&am=".$formatted_amount.
            "&cu=INR";

$qr = "https://quickchart.io/qr?size=250&text=".urlencode($upi_link);

/* Confirm Payment */
if(isset($_POST['confirm'])){
    mysqli_query($conn,"UPDATE monthly_bill 
                        SET status='Paid' 
                        WHERE meter_no='$meter_no' 
                        ORDER BY id DESC LIMIT 1");
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Energy Meter Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    margin:0;
    font-family:'Segoe UI';
    background:#f4f7fc;
}
.navbar{
    background:linear-gradient(to right,#1e88e5,#1565c0);
    color:white;
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
}
.main{
    display:flex;
    padding:30px;
}
.profile{
    width:250px;
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 0 15px #00000020;
    text-align:center;
}
.profile img{
    width:100px;
    border-radius:50%;
}
.content{
    flex:1;
    margin-left:30px;
}
.cards{
    display:flex;
    gap:20px;
}
.card{
    flex:1;
    padding:20px;
    border-radius:15px;
    color:white;
    font-size:20px;
}
.voltage{ background:linear-gradient(to right,#ff7043,#ff5722);}
.current{ background:linear-gradient(to right,#66bb6a,#43a047);}
.power{ background:linear-gradient(to right,#42a5f5,#1e88e5);}
.energy{ background:linear-gradient(to right,#ab47bc,#8e24aa);}
.bill{
    background:white;
    padding:20px;
    margin-top:30px;
    border-radius:15px;
    box-shadow:0 0 15px #00000020;
}
button{
    padding:10px 20px;
    border:none;
    background:#1e88e5;
    color:white;
    border-radius:8px;
    cursor:pointer;
}
.status{
    padding:6px 12px;
    border-radius:15px;
    color:white;
    font-weight:bold;
}
.paid{ background:green; }
.unpaid{ background:red; }
.modal{
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%;
    height:100%;
    background:#00000080;
    justify-content:center;
    align-items:center;
}
.modal-content{
    background:white;
    padding:30px;
    border-radius:15px;
    text-align:center;
}
canvas{
    background:white;
    padding:20px;
    border-radius:15px;
    margin-top:30px;
}
</style>
</head>
<body>

<div class="navbar">
    <h2>⚡ ENERGY METER SYSTEM</h2>
    <a href="logout.php" style="color:white;">Logout</a>
</div>

<div class="main">

<div class="profile">
    <img src="https://i.pravatar.cc/150" />
    <h3><?php echo $name; ?></h3>
    <p>Meter No: <?php echo $meter_no; ?></p>
</div>

<div class="content">

<h2>Live Readings</h2>
<div class="cards">
    <div class="card voltage">
        Voltage<br>
        <b><?php echo $reading['voltage'] ?? 0; ?> V</b>
    </div>
    <div class="card current">
        Current<br>
        <b><?php echo $reading['current'] ?? 0; ?> A</b>
    </div>
    <div class="card power">
        Power<br>
        <b><?php echo $reading['power'] ?? 0; ?> W</b>
    </div>
    <div class="card energy">
        Energy<br>
        <b><?php echo $reading['energy'] ?? 0; ?> kWh</b>
    </div>
</div>

<div class="bill">
    <h3>Monthly Bill Summary</h3>

    Total Units: <?php echo $bill['total_units']; ?><br><br>
    Total Amount: ₹ <?php echo $formatted_amount; ?><br><br>

    Status:
    <span class="status <?php echo ($bill['status']=="Paid")?'paid':'unpaid'; ?>">
        <?php echo $bill['status']; ?>
    </span>

    <br><br>

    <?php if($bill['status']!="Paid" && $bill['total_amount']>0){ ?>
        <button onclick="openQR()">Pay Now</button>
    <?php } ?>
</div>

<canvas id="myChart" height="100"></canvas>

</div>
</div>

<!-- QR MODAL -->
<div class="modal" id="qrModal">
    <div class="modal-content">
        <h2>Scan to Pay</h2>
        <img src="<?php echo $qr; ?>" />
        <p>Amount: ₹ <?php echo $formatted_amount; ?></p>

        <form method="post">
            <button name="confirm">Payment Done</button>
        </form>

        <br>
        <button onclick="closeQR()">Close</button>
    </div>
</div>

<script>
function openQR(){
    document.getElementById("qrModal").style.display="flex";
}
function closeQR(){
    document.getElementById("qrModal").style.display="none";
}

/* PROFESSIONAL GRAPH */
const ctx = document.getElementById("myChart").getContext("2d");

const gradient = ctx.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, "rgba(30,136,229,0.4)");
gradient.addColorStop(1, "rgba(30,136,229,0)");

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
        datasets: [{
            label: 'Energy Consumption (kWh)',
            data: [100,120,150,130,170,200,180],
            borderColor: '#1e88e5',
            backgroundColor: gradient,
            tension: 0.4,
            pointRadius: 5,
            pointBackgroundColor: '#1e88e5',
            pointHoverRadius: 7,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                labels: {
                    font: { size: 14 }
                }
            },
            tooltip: {
                backgroundColor: '#1e88e5',
                titleColor: '#fff',
                bodyColor: '#fff',
                padding: 10,
                displayColors: false
            }
        },
        scales: {
            x: { grid: { display: false } },
            y: { 
                grid: { color: '#eeeeee' },
                beginAtZero: true
            }
        }
    }
});
</script>

</body>
</html>