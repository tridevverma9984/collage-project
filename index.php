<!DOCTYPE html>
<html>
<head>
<title>College Portal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>

body{
background: linear-gradient(135deg,#1d2b64,#f8cdda);
min-height:100vh;
font-family: 'Segoe UI', sans-serif;
}

.header{
text-align:center;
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

.card-box{
margin-top:60px;
}

.portal-card{
border:none;
border-radius:15px;
transition:0.3s;
background:rgba(255,255,255,0.9);
backdrop-filter:blur(10px);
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

<div class="header">

<img src="http://www.mandelia.edu.in/imsn/images/college_logo.jpg" class="logo">
<H1>Welcome</H1>

<h2 class="portal-title">Smt. Indramani Mandelia Shiksha Niketan</h2>
<p>College Management Portal</p>

</div>

<div class="container card-box">

<div class="row text-center g-4">

<div class="col-md-4">

<div class="card portal-card p-4 shadow">

<div class="portal-icon admin">
<i class="bi bi-person-gear"></i>
</div>

<h4>Admin Panel</h4>

<p>Manage college system and users</p>

<a href="admin.php" class="btn btn-primary btn-custom">Login</a>

</div>

</div> 


<div class="col-md-4">

<div class="card portal-card p-4 shadow">

<div class="portal-icon teacher">
<i class="bi bi-person-workspace"></i>
</div>

<h4>Teacher Panel</h4>

<p>Access teacher dashboard</p>

<a href="teacher.php" class="btn btn-success btn-custom">Login</a>

</div>

</div>


<div class="col-md-4">

<div class="card portal-card p-4 shadow">

<div class="portal-icon student">
<i class="bi bi-mortarboard"></i>
</div>

<h4>Student Portal</h4>

<p>Login to view student details</p>

<a href="student.php" class="btn btn-warning btn-custom">Login</a>

</div>

</div>

</div>

</div>

</body>
</html>