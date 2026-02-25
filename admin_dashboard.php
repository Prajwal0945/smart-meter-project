<?php
session_start();
include 'db.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$users=mysqli_query($conn,"SELECT * FROM users");
$bills=mysqli_query($conn,"SELECT * FROM monthly_bill");
?>

<h2>Admin Dashboard</h2>

<h3>All Users</h3>
<table border="1">
<tr><th>Name</th><th>Meter No</th></tr>
<?php while($u=mysqli_fetch_assoc($users)){ ?>
<tr>
<td><?php echo $u['name']; ?></td>
<td><?php echo $u['meter_no']; ?></td>
</tr>
<?php } ?>
</table>

<h3>All Bills</h3>
<table border="1">
<tr>
<th>Meter</th>
<th>Month</th>
<th>Amount</th>
<th>Status</th>
</tr>
<?php while($b=mysqli_fetch_assoc($bills)){ ?>
<tr>
<td><?php echo $b['meter_no']; ?></td>
<td><?php echo $b['month']; ?></td>
<td>₹ <?php echo $b['total_amount']; ?></td>
<td><?php echo $b['status']; ?></td>
</tr>
<?php } ?>
</table>