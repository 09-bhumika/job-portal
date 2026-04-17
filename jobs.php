<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
$email=$_POST['email'];
$password=$_POST['password'];

$q=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$password'");
$row=mysqli_fetch_assoc($q);

if($row){
$_SESSION['email']=$row['email'];
$_SESSION['role']=$row['role'];

if($row['role']=="candidate"){
header("location:candidate_dashboard.php");
}else{
header("location:employer_dashboard.php");
}
}
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Login</h2>

<form method="post">
<input type="email" name="email" placeholder="Email">
<input type="password" name="password" placeholder="Password">
<button name="login">Login</button>
</form>
</div>