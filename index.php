<?php
session_start();

$page = isset($_GET['page']) ? $_GET['page'] : "home";
$msg = "";  

/* Simple Registration */
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $msg = "<div class='alert alert-success'>Registration Successful for $name</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>College Portal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body{
background: linear-gradient(135deg,#1d2b64,#f8cdda);
min-height:100vh;
font-family: 'Segoe UI', sans-serif;
}

/* HEADER */
.header{
    text-align:center;
    padding:50px 20px;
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

/* CARDS */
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

/* LOGIN BUTTON */
.login-btn{
    display:inline-block;
    margin-top:10px;
    padding:10px 25px;
    background:#002642;
    color:#fff;
    border-radius:25px;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

.login-btn:hover{
    background:#fd7e14;
    color:#fff;
}
</style>

</head>

<body>

<div class="header">
    <img src="http://www.mandelia.edu.in/imsn/images/college_logo.jpg" class="logo">
    <h1>Welcome</h1>
    <h2 class="portal-title">Smt. Indramani Mandelia Shiksha Niketan</h2>
    <p>College Management Portal</p>
</div>

<div class="container">

<?php if($page=="home"){ ?>

<!-- HOME -->
<div class="row text-center g-4 mt-4">

<div class="col-md-4">
<div class="card portal-card p-4 shadow">
<div class="portal-icon admin">
<i class="bi bi-person-gear"></i>
</div>
<h4>Admin Panel</h4>
<a href="admin.php" class="login-btn">
<i class="bi bi-box-arrow-in-right"></i> Login
</a>
</div>
</div>

<div class="col-md-4">
<div class="card portal-card p-4 shadow">
<div class="portal-icon teacher">
<i class="bi bi-person-workspace"></i>
</div>
<h4>Teacher Panel</h4>
<a href="teacher.php" class="login-btn">
<i class="bi bi-box-arrow-in-right"></i> Login
</a>
</div>
</div>

<div class="col-md-4">
<div class="card portal-card p-4 shadow">
<div class="portal-icon" style="color:#6f42c1;">
<i class="bi bi-book"></i>
</div>
<h4>Library Portal</h4>
<a href="library.php" class="login-btn">
<i class="bi bi-box-arrow-in-right"></i> Login
</a>
</div>
</div>

<div class="col-md-4">
<div class="card portal-card p-4 shadow">
<div class="portal-icon student">
<i class="bi bi-mortarboard"></i>
</div>
<h4>Student Portal</h4>
<a href="student.php" class="login-btn">
<i class="bi bi-box-arrow-in-right"></i> Login
</a>
</div>
</div>

</div>

<?php } ?>

<?php if($page=="register"){ ?>
<!-- REGISTER PAGE -->
<?php } ?>

</div>

</body>
</html>
