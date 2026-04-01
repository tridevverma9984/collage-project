<?php
session_start();

// Login without ID/password
if(isset($_POST['login'])){
    $_SESSION['student'] = "Student Name";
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
text-align:center;
padding:20px;
color:white;
font-weight:bold;
font-size:20px;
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
backdrop-filter:blur(10px);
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

<div class="header">
Smt. Indramani Mandelia Shiksha Niketan
</div>

<div class="profile">
<h4>TRIDEV VERMA</h4>
<p>VIJENDRA KUMAR</p>
<p>BCA</p>
</div>

<div class="container">
<div class="row">

<?php
$menus = [
["Diary","bi-journal"],

["Notification","bi-bell"],
["Chat/Doubt","bi-chat-dots"],
["Gallery","bi-images"],
["Faculty","bi-person-badge"],
["TimeTable","bi-calendar"],
["Fee","bi-cash"],
["Examination","bi-file-earmark-text"],
["Class Test","bi-pencil-square"],
["Transport","bi-bus-front"],
["Hostel","bi-building"],
["Library","bi-book"],
["Attendance","bi-check2-square"],
["Exam TimeTable","bi-clock"],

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

<div class="text-center mt-3">
<a href="?logout=true" class="btn btn-danger btn-custom">
    <i class="bi bi-box-arrow-right"></i> Logout
</a>
</div>

</div>

<?php } ?>

</body>
</html>