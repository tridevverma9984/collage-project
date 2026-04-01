<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>




<!-- DASHBOARD -->
<!-- <div class="container mt-5">
<div class="card p-4 shadow"> -->

<h2 class="text-success text-center">Admin Dashboard 🎉</h2>
<p class="text-center">Welcome [Admin Name];</p>

<!-- MENU -->
<div class="text-left mb-4">
    <a href="?page=state" class="btn btn-primary m-2">Add State</a><br>
    <a href="?page=district" class="btn btn-warning m-2">Add District</a><br>
    <a href="?page=student" class="btn btn-success m-2">Add Student</a><br>
    <a href="?logout=true" class="btn btn-danger m-2">Logout</a>
</div>

<?php
$page = $_GET['page'] ?? "";
?>

<!-- ADD STATE -->
<?php if($page == "state"){ ?>

<h4>Add State</h4>
<form method="post">
    <input type="text" name="state" class="form-control mb-2" placeholder="Enter State Name" required>
    <button name="add_state" class="btn btn-primary">Save State</button>
</form>

<?php
if(isset($_POST['add_state'])){
    echo "<div class='alert alert-success mt-2'>State Added: ".$_POST['state']."</div>";
}
?>

<?php } ?>

<!-- ADD DISTRICT -->
<?php if($page == "district"){ ?>

<h4>Add District</h4>
<form method="post">
    <input type="text" name="district" class="form-control mb-2" placeholder="Enter District Name" required>
    <button name="add_district" class="btn btn-warning">Save District</button>
</form>

<?php
if(isset($_POST['add_district'])){
    echo "<div class='alert alert-success mt-2'>District Added: ".$_POST['district']."</div>";
}
?>

<?php } ?>

<!-- ADD STUDENT -->
<?php if($page == "student"){ ?>

<h4>Add Student</h4>
<form method="post">

<input type="text" name="name" class="form-control mb-2" placeholder="Student Name" required>

<input type="text" name="state" class="form-control mb-2" placeholder="State" required>

<input type="text" name="district" class="form-control mb-2" placeholder="District" required>

<input type="text" name="village" class="form-control mb-2" placeholder="Village" required>

<button name="add_student" class="btn btn-success">Save Student</button>

</form>

<?php
if(isset($_POST['add_student'])){
    echo "<div class='alert alert-success mt-2'>
    Student Added: ".$_POST['name']." (".$_POST['district'].")
    </div>";
}
?>

<?php } ?>

</div>
</div>


</body>
</html>