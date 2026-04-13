<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
<p>Smt. Indramani Mandelia Shiksha Niket, (College of Science, Home Science & Arts) is a pioneering
    endeavor in propagating knowledge for the benefit of girls who are desirous of acquiring higher
     education based on modern technology, science and creative art 
<a href="student.php">LOGIN</a> </p><br>

<p>Smt. Indramani Mandelia Shiksha Niket, (College of Science, Home Science & Arts) is a pioneering endeavor in propagating knowledge for the benefit of girls who are desirous of acquiring higher education based on modern technology, science and creative art 
<a href="teacher.php">LOGIN</a> </p>






</body>
</html>
