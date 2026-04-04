<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Admission Portal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f4f7f9; font-family:'Segoe UI'; }
.auth-container { max-width:900px; margin:30px auto; }
.card { border:none; border-radius:15px; }
.section-title { border-bottom:2px solid #0d6efd; margin-bottom:15px; font-weight:bold; color:#0d6efd;}
</style>

</head>
<body>

<div class="container auth-container">
<div class="card shadow-lg">
<div class="card-body p-4">

<h3 class="text-center mb-3">Student Admission Portal</h3>

<!-- Tabs -->
<ul class="nav nav-pills nav-justified mb-4">
<li class="nav-item">
<button class="nav-link active" data-bs-toggle="pill" data-bs-target="#login">Old Student Login</button>
</li>
<li class="nav-item">
<button class="nav-link" data-bs-toggle="pill" data-bs-target="#register">Student Registration</button>
</li>
</ul>

<div class="tab-content">

<!-- LOGIN -->
<div class="tab-pane fade show active" id="login">
<div class="row justify-content-center">
<div class="col-md-5">

<form method="POST">

<label>Enrollment ID</label>
<input type="text" name="enroll" class="form-control mb-2">

<label>Password</label>
<input type="password" name="password" class="form-control mb-3">

<button type="button" class="btn btn-warning w-100 mb-2">Forget Password</button>

<a href="studentlogin.php" class="btn btn-dark w-100 mb-2">Login</a>

<a href="index.php" class="btn btn-secondary w-100">Back To Home</a>

</form>

</div>
</div>
</div>

<!-- REGISTER -->
<div class="tab-pane fade" id="register">

<div class="card p-4 shadow form-card">

<form method="post">

<div class="mb-3">
<label>Name *</label>
<input type="text" name="name" class="form-control">
</div>

<div class="mb-3">
<label>Email *</label>
<input type="email" name="email" class="form-control">
</div>

<div class="mb-3">
<label>Mobile *</label>
<input type="text" name="mobile" class="form-control">
</div>

<div class="mb-3">
<label>Course *</label>
<select name="course" class="form-control">
<option value="">Select Course</option>
<option>BCA</option>
<option>B.Com</option>
<option>BA</option>
<option>B.SC</option>
<option>M.Sc (Chemistry)</option>
<option>M.Sc (Physics)</option>
<option>M.Sc (Mathematics)</option>
<option>M.Sc (Botany)</option>
<option>M.A (Geography)</option>
</select>
</div>

<div class="mb-3">
<label>Address</label>
<textarea name="address" class="form-control"></textarea>
</div>

<a href="payment.php" 
   style="display: block; width: 100%; padding: 10px; text-align: center; background-color: #002642; color: white; text-decoration: none; border-radius: 5px;">
   Submit
</a>


</form>

</div>

</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function openRegister(){
    let registerTab = document.querySelector('[data-bs-target="#register"]');
    let tab = new bootstrap.Tab(registerTab);
    tab.show();
}
</script>

</body>
</html>
