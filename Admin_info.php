<?php
$page = $_GET['page'] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background: linear-gradient(135deg,#1d2b64,#f8cdda);
min-height:100vh;
font-family: 'Segoe UI', sans-serif;
}

.header{
padding:30px;
color:white;
}

.logo{
width:90px;
margin-bottom:10px;
}

.portal-title{
font-weight:bold;
letter-spacing:2px;
}

.portal-card{
border:none;
border-radius:15px;
transition:0.3s;
background:rgba(255,255,255,0.9);
}

.portal-card:hover{
transform:translateY(-10px);
box-shadow:0px 10px 25px rgba(0,0,0,0.3);
}

.portal-icon{
font-size:40px;
margin-bottom:10px;
}

.admin{color:#0d6efd;}
.teacher{color:#198754;}
.student{color:#fd7e14;}

.btn-custom{
border-radius:25px;
padding:8px 25px;
}
</style>
</head>

<body>

<!-- ☰ MENU -->
<span class="open-btn" onclick="openNav()">☰</span>

<!-- SIDEBAR -->
<div id="mySidebar" class="sidebar">
    <a href="javascript:void(0)" onclick="closeNav()">❌ Close</a>
    <a href="?page=state">Add State</a>
    <a href="?page=district">Add District</a>
    <a href="?page=city">Add City</a>
    <a href="?page=student">Add Student</a>
    
<a href="index.php" class="btn btn-secondary w-100">Back To Home</a>
</div>

<!-- CONTENT -->
<div class="content">

<h2 class="text-success text-center">Admin Dashboard 🎉</h2>
<p class="text-center">Welcome Admin</p>

<!-- STATE -->
<?php if($page == "state"){ ?>
<h4>Add State</h4>
<form method="post">
<input type="text" name="state" class="form-control mb-2" placeholder="Enter State Name" required>
<button name="add_state" class="btn btn-primary">Save</button>
</form>

<?php
if(isset($_POST['add_state'])){
echo "<div class='alert alert-success mt-2'>State Added: ".$_POST['state']."</div>";
}
?>
<?php } ?>

<!-- DISTRICT -->
<?php if($page == "district"){ ?>
<h4>Add District</h4>
<form method="post">
<input type="text" name="district" class="form-control mb-2" placeholder="Enter District Name" required>
<button name="add_district" class="btn btn-warning">Save</button>
</form>

<?php
if(isset($_POST['add_district'])){
echo "<div class='alert alert-success mt-2'>District Added: ".$_POST['district']."</div>";
}
?>
<?php } ?>

<!-- CITY -->
<?php if($page == "city"){ ?>
<h4>Add City</h4>
<form method="post">
<input type="text" name="city" class="form-control mb-2" placeholder="Enter City Name" required>
<button name="add_city" class="btn btn-info">Save</button>
</form>

<?php
if(isset($_POST['add_city'])){
echo "<div class='alert alert-success mt-2'>City Added: ".$_POST['city']."</div>";
}
?>
<?php } ?>

<!-- STUDENT -->
<?php if($page == "student"){ ?>
<h4>Add Student</h4>
<form method="post">
<input type="text" name="name" class="form-control mb-2" placeholder="Student Name" required>
<input type="text" name="state" class="form-control mb-2" placeholder="State" required>
<input type="text" name="district" class="form-control mb-2" placeholder="District" required>
<input type="text" name="city" class="form-control mb-2" placeholder="City" required>

<button name="add_student" class="btn btn-success">Save Student</button>
</form>

<?php
if(isset($_POST['add_student'])){
echo "<div class='alert alert-success mt-2'>
Student Added: ".$_POST['name']." (".$_POST['city'].")
</div>";
}
?>
<?php } ?>

</div>

<!-- JS -->
<script>
function openNav(){
    document.getElementById("mySidebar").style.width="250px";
}
function closeNav(){
    document.getElementById("mySidebar").style.width="0";
}
</script>

</body>
</html>
