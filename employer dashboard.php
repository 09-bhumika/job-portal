<?php
session_start();
include 'db.php';

if(isset($_POST['post'])){
$title=$_POST['title'];
$company=$_POST['company'];
$location=$_POST['location'];
$salary=$_POST['salary'];
$description=$_POST['description'];

mysqli_query($conn,"INSERT INTO jobs(company,title,location,salary,description)
VALUES('$company','$title','$location','$salary','$description')");
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Employer Dashboard</h2>

<form method="post">
<input type="text" name="company" placeholder="Company">
<input type="text" name="title" placeholder="Job Title">
<input type="text" name="location" placeholder="Location">
<input type="text" name="salary" placeholder="Salary">
<textarea name="description" placeholder="Description"></textarea>

<button name="post">Post Job</button>
</form>

<a href="logout.php"><button>Logout</button></a>

</div>