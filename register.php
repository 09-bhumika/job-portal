<?php include 'db.php';

if(isset($_POST['submit'])){
$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$role=$_POST['role'];

mysqli_query($conn,"INSERT INTO users(name,email,password,role)
VALUES('$name','$email','$password','$role')");
header("location:login.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Register</h2>

<form method="post">
<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<select name="role">
<option value="candidate">Candidate</option>
<option value="employer">Employer</option>
</select>

<button name="submit">Register</button>
</form>
</div>