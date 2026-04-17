<?php
session_start();
include 'db.php';

$id=$_GET['id'];

if(isset($_POST['apply'])){
$email=$_SESSION['email'];
$resume=$_POST['resume'];

mysqli_query($conn,"INSERT INTO applications(user_email,job_id,resume)
VALUES('$email','$id','$resume')");

echo "Applied Successfully";
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Apply Job</h2>

<form method="post">
<input type="text" name="resume" placeholder="Paste Resume Link">
<button name="apply">Apply Now</button>
</form>
</div>