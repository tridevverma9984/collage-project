<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Admission Portal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f4f7f9; font-family:'Segoe UI'; }

/* CONTAINER */
.auth-container { max-width:1200px; margin:30px auto; }

/* CARD */
.card { border:none; border-radius:15px; }
.card-body { padding:30px; }

/* 🔥 COMPACT INPUT STYLE */
.form-control {
    height:36px;
    font-size:14px;
    padding:5px 10px;
}

/* LABEL */
label {
    margin-bottom:4px;
    font-size:14px;
    font-weight:500;
}
</style>

</head>
<body>

<div class="container auth-container">
<div class="card shadow-lg">
<div class="card-body">

<h3 class="text-center mb-4">Student Admission Portal</h3>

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

<form>

<label>Enrollment ID</label>
<input type="text" class="form-control mb-3">

<label>Password</label>
<input type="password" class="form-control mb-3">

<button type="button" class="btn btn-warning w-100 mb-2">Forget Password</button>

<a href="studentdashboard.php" class="btn btn-dark w-100 mb-2">Login</a>

</form>

</div>
</div>
</div>

<!-- REGISTER -->
<div class="tab-pane fade" id="register">

<form>
<div class="row g-3">

<div class="col-md-6">
<label>Name of Student *</label>
<input type="text" class="form-control" name="sname">
</div>

<div class="col-md-6">
<label>Father Name *</label>
<input type="text" class="form-control">
</div>

<div class="col-md-4">
<label>Student Email *</label>
<input type="email" class="form-control">
</div>

<div class="col-md-4">
<label>Parents Email *</label>
<input type="email" class="form-control">
</div>

<div class="col-md-4">
<label>Student Mobile *</label>
<input type="text" class="form-control">
</div>

<div class="col-md-4">
<label>Parents Mobile *</label>
<input type="text" class="form-control">
</div>

<div class="col-md-4">
<label>Course *</label>
<select class="form-control">
<option>Select Course</option>
<option>BCA</option>
<option>B.Com</option>
<option>BA</option>
<option>B.SC</option>
<option>M.Sc</option>
</select>
</div>

<div class="col-md-4">
<label>City/Village *</label>
<input type="text" class="form-control">
</div>

<div class="col-12">
<label>Address</label>
<textarea class="form-control" style="height:60px;"></textarea>
</div>

<a href="payment.php" 
   style="display: block; width: 100%; padding: 10px; text-align: center; background-color: #002642; color: white; text-decoration: none; border-radius: 5px;">
   Submit
</a>

</div>
</form>

</div>

</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
