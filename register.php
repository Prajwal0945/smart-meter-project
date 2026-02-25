<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $meter_no = $_POST['meter_no'];

    $sql = "INSERT INTO users (name,email,password,meter_no)
            VALUES ('$name','$email','$password','$meter_no')";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Registration Successful');</script>";
    }else{
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Register</title>
</head>
<body>
<h2>User Registration</h2>
<form method="post">
    Name:<br>
    <input type="text" name="name" required><br><br>

    Email:<br>
    <input type="email" name="email" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    Meter No:<br>
    <input type="text" name="meter_no" required><br><br>

    <button type="submit" name="register">Register</button>
</form>
</body>
</html>