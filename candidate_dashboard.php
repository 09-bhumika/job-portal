<?php session_start(); ?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Candidate Dashboard</h2>

<div class="card">
<p>Welcome <?php echo $_SESSION['email']; ?></p>
<a href="jobs.php"><button>Browse Jobs</button></a>
<a href="logout.php"><button>Logout</button></a>
</div>

<div class="card">
<h3>Unique Feature</h3>
<p>Resume Score Checker: 85%</p>
<p>AI Suggested Role: Data Analyst</p>
</div>

</div>