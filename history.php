<?php
session_start();
include 'db.php';

if(!isset($_SESSION['meter_no'])){
    header("Location: login.php");
    exit();
}

$meter_no = $_SESSION['meter_no'];

$result = mysqli_query($conn,"SELECT * FROM monthly_bill 
                              WHERE meter_no='$meter_no' 
                              ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment History</title>
<style>
body{font-family:Arial;background:#f4f7fc;padding:30px;}
table{
    width:100%;
    border-collapse:collapse;
    background:white;
}
th,td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}
th{background:#1e88e5;color:white;}
.paid{color:green;font-weight:bold;}
.unpaid{color:red;font-weight:bold;}
</style>
</head>
<body>

<h2>Payment History</h2>
<table>
<tr>
<th>Month</th>
<th>Total Units</th>
<th>Total Amount</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['month']; ?></td>
<td><?php echo $row['total_units']; ?></td>
<td>₹ <?php echo $row['total_amount']; ?></td>
<td class="<?php echo strtolower($row['status']); ?>">
    <?php echo $row['status']; ?>
</td>
</tr>
<?php } ?>

</table>
</body>
</html>