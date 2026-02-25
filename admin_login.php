<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $u=$_POST['username'];
    $p=$_POST['password'];

    $res=mysqli_query($conn,"SELECT * FROM admin 
                             WHERE username='$u' 
                             AND password='$p'");
    if(mysqli_num_rows($res)>0){
        $_SESSION['admin']=true;
        header("Location: admin_dashboard.php");
    } else {
        echo "Invalid Login";
    }
}
?>

<form method="post">
<h2>Admin Login</h2>
Username: <input type="text" name="username"><br><br>
Password: <input type="password" name="password"><br><br>
<button name="login">Login</button>
</form>