<?php
session_start();

// Login without ID/password
if(isset($_POST['login'])){
    $_SESSION['student'] = "TRIDEV VERMA";
}

// Logout
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Portal</title>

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

/* Bottom Image */
.bottom-img{
width:100px;
height:100px;
border-radius:10%;
object-fit:cover;
border:3px solid white;
margin-top:10px;
box-shadow:0px 5px 15px rgba(0,0,0,0.3);
}
</style>

</head>

<body>

<?php if(!isset($_SESSION['student'])){ ?>

<!-- LOGIN -->
<div class="container mt-5">
<div class="card p-4 shadow text-center" style="max-width:400px;margin:auto;">

<h3 class="mb-3">Student Login</h3>

<form method="POST">
    <button type="submit" name="login" class="btn btn-success w-100 btn-custom">
        <i class="bi bi-box-arrow-in-right"></i> Login
    </button>
</form>

</div>
</div>

<?php } else { ?>

<!-- DASHBOARD -->

<div class="header d-flex justify-content-between align-items-center">

<div class="header">
    <img src="http://www.mandelia.edu.in/imsn/images/college_logo.jpg" class="logo">
    <h1>Welcome</h1>
    <h2 class="portal-title">Smt. Indramani Mandelia Shiksha Niketan</h2>
    <p>College Management Portal</p>
</div>


<!-- TOP RIGHT IMAGE -->
<<img src="http://localhost/image/pandit" height="120">

</div>

<div class="profile">

<h4><?php echo $_SESSION['student']; ?></h4>
<p>TRIDEV VERMA</p>
<p>VIJENDRA KUMAR</p>
<p>BCA</p>

</div>

<div class="container">
<div class="row">

<?php
$menus = [
["Attendance","bi-check2-square"],
["Notification","bi-bell"],
["Gallery","bi-images"],
["Faculty","bi-person-badge"],
["TimeTable","bi-calendar"],
["Fee","bi-cash"],
["Examination","bi-file-earmark-text"],
["Class Test","bi-pencil-square"],
["Transport","bi-bus-front"],
["Hostel","bi-building"],
["Library","bi-book"],
["Exam TimeTable","bi-clock"],
["Previous Paper","bi-file-earmark-richtext"],  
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

<!-- LOGOUT + IMAGE -->
<div class="text-center mt-3">

<a href="?logout=true" class="btn btn-danger btn-custom mb-3">
    <i class="bi bi-box-arrow-right"></i> Logout
</a>

<br>

</div>

</div>

<?php } ?>

</body>
</html>
