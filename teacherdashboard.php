<?php
session_start();

/* Login without ID/password */
if(isset($_POST['login'])){
    $_SESSION['teacher'] = "tridev";
    $_SESSION['name'] = "TRIDEV VERMA";
}

/* Logout */
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Portal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body{
background: linear-gradient(135deg,#1d2b64,#f8cdda);
min-height:100vh;
font-family: 'Segoe UI', sans-serif;
}

/* Header */
.header{
padding:20px;
color:white;
font-weight:bold;
font-size:20px;
}

/* Top Image */
.top-img{
width:60px;
height:60px;
border-radius:10%;
object-fit:cover;
border:2px solid white;
}

/* Profile */
.profile{
text-align:center;
color:white;
margin-bottom:20px;
}

/* Cards */
.portal-card{
border:none;
border-radius:15px;
transition:0.3s;
background:rgba(255,255,255,0.9);
padding:15px;
text-align:center;
}

.portal-card:hover{
transform:translateY(-8px);
box-shadow:0px 10px 25px rgba(0,0,0,0.3);
}

/* Icons */
.portal-icon{
font-size:35px;
margin-bottom:10px;
color:#0d6efd;
}

/* Buttons */
.btn-custom{
border-radius:25px;
padding:8px 25px;
}
</style>

</head>

<body>

<?php if(!isset($_SESSION['teacher'])){ ?>

<!-- LOGIN (NO ID/PASSWORD) -->
<div class="container mt-5">
<div class="card p-4 shadow text-center" style="max-width:400px;margin:auto;">

<h3 class="mb-3">Teacher Login</h3>

<form method="POST">
    <button type="submit" name="login" class="btn btn-success w-100 btn-custom">
        <i class="bi bi-box-arrow-in-right"></i> Enter Dashboard
    </button>
</form>

</div>
</div>

<?php } else { ?>

<!-- DASHBOARD -->

<div class="header d-flex justify-content-between align-items-center">

<div>
<img src="http://localhost/image/imsn" height="200">
Smt. Indramani Mandelia Shiksha Niketan
</div>

<!-- TOP RIGHT IMAGE -->
<<img src="http://localhost/image/ppp" height="100">

</div>

<div class="profile">

<h4><?php echo $_SESSION['name']; ?></h4>
<p>Teacher ID: <?php echo $_SESSION['teacher']; ?></p>
<p>BCA Department</p>

</div>

<div class="container">
<div class="row">

<?php
$menus = [
["Class","bi-journal"],
["Assignment","bi-pencil-square"],
["Fees","bi-cash"],
["Attendance","bi-check2-square"],
["TimeTable","bi-calendar"],
["Students","bi-people"],
];

foreach($menus as $m){
    echo '
    <div class="col-6 col-md-3 mb-3">
        <div class="portal-card">
            <div class="portal-icon">
                <i class="bi '.$m[1].'"></i>
            </div>
            <div>'.$m[0].'</div>
        </div>
    </div>';
}
?>

</div>

<!-- LOGOUT -->
<div class="text-center mt-3">

<a href="?logout=true" class="btn btn-danger btn-custom">
    <i class="bi bi-box-arrow-right"></i> Logout
</a>

</div>

</div>

<?php } ?>

</body>
</html>
