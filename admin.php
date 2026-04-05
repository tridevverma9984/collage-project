<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#1d2b64,#f8cdda);
min-height:100vh;
display:flex;
align-items:center;
justify-content:center;
font-family:'Segoe UI',sans-serif;
}

.login-card{
width:400px;
border-radius:15px;
background:rgba(255,255,255,0.9);
backdrop-filter:blur(10px);
padding:30px;
}

</style>
</head>

<body>

<div class="card login-card shadow">

<h3 class="text-center mb-4 text-primary">Admin Login</h3>

<form action="admin_dashboard.php" method="post">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="text-center">

<a href="admin_info.php" 
   style="display: block; width: 100%; padding: 10px; text-align: center; background-color: #002642; color: white; text-decoration: none; border-radius: 5px;">
   Login
</a>

<a href="index.php" class="btn btn-secondary w-100">Back To Home</a>
</div>

</form>

</div>

</body>
</html>
