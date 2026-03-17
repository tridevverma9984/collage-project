<?php
session_start();

/* College Name */
define("COLLEGE_NAME","SMT. INDRAMANI MANDELIA SHIKSHA NIKETAN");

/* Demo session (remove if using login system) */
if(!isset($_SESSION['full_name'])){
    $_SESSION['full_name'] = "Teacher Name";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Teacher Dashboard - <?php echo COLLEGE_NAME; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

body{
background:#f5f6fa;
background-color: #6270a6;
}

.card{
border:none;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
transition:0.3s;
}

.card:hover{
transform:translateY(-5px);
}

</style>

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
<div class="container">

<a class="navbar-brand" href="#">
<img src="http://www.mandelia.edu.in/imsn/images/college_logo.jpg" height="30" class="me-2">
<?php echo COLLEGE_NAME; ?> - Teacher Portal
</a>

<div class="navbar-nav ms-auto">

<span class="nav-item nav-link text-white">
<i class="fas fa-user"></i>
<?php echo $_SESSION['full_name']; ?>
</span>

<a class="nav-link" href="../logout.php">
<i class="fas fa-sign-out-alt"></i>
Logout
</a>

</div>
</div>
</nav>

<!-- Dashboard -->
<div class="container mt-4">

<h2>Welcome, <?php echo $_SESSION['full_name']; ?>!</h2>
<p class="text-muted">Teacher Dashboard</p>

<div class="row mt-4">

<!-- Classes -->
<div class="col-md-4 mb-3">
<div class="card">
<div class="card-body text-center">

<i class="fas fa-users fa-3x text-success mb-3"></i>

<h5>My Classes</h5>

<p class="text-muted">5 Active Classes</p>

<a href="#" class="btn btn-outline-success btn-sm">
View Classes
</a>

</div>
</div>
</div>

<!-- Assignments -->
<div class="col-md-4 mb-3">
<div class="card">
<div class="card-body text-center">

<i class="fas fa-tasks fa-3x text-success mb-3"></i>

<h5>Assignments</h5>

<p class="text-muted">3 Pending Grading</p>

<a href="#" class="btn btn-outline-success btn-sm">
View Assignments
</a>

</div>
</div>
</div>

<!-- Timetable -->
<div class="col-md-4 mb-3">
<div class="card">
<div class="card-body text-center">

<i class="fas fa-calendar-check fa-3x text-success mb-3"></i>

<h5>Timetable</h5>

<p class="text-muted">View Schedule</p>

<a href="#" class="btn btn-outline-success btn-sm">
View Timetable
</a>

</div>
</div>
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>