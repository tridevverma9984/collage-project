
<a href="studentlogin.php" 
   style="display: block; width: 100%; padding: 10px; text-align: center; background-color: #002642; color: white; text-decoration: none; border-radius: 5px;">
   Login
</a>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Portal</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f4f7f9; }
.auth-container { max-width:1000px; margin:30px auto; }
.card { border-radius:15px; }
.section-title { border-bottom:2px solid green; margin-bottom:15px; font-weight:bold; color:green;}
</style>

</head>
<body>

<div class="container auth-container">

<?php if(!isset($_SESSION['teacher'])){ ?>

<div class="card shadow-lg">
<div class="card-body p-4">

<h3 class="text-center text-success mb-3">Teacher Portal</h3>



<ul class="nav nav-pills nav-justified mb-4">
<li class="nav-item">
<button class="nav-link active" data-bs-toggle="pill" data-bs-target="#login">Login</button>
</li>

<li class="nav-item">
<button class="nav-link" data-bs-toggle="pill" data-bs-target="#register">Register</button>
</li>
</ul>

<div class="tab-content">

<!-- LOGIN -->
<div class="tab-pane fade show active" id="login">
<div class="row justify-content-center">
<div class="col-md-5">
<form method="POST">
<input type="text" name="teacher_id" class="form-control mb-2" placeholder="Teacher ID">
<input type="password" name="password" class="form-control mb-3" placeholder="Password">

<a href="teacherdashboard.php" 
   style="display: block; width: 100%; padding: 10px; text-align: center; background-color: #002642; color: white; text-decoration: none; border-radius: 5px;">
   Login
</a>


<a href="index.php" class="btn btn-secondary w-100">Back To Home</a>
</form>
</div>
</div>
</div>

<!-- REGISTER -->
<div class="tab-pane fade" id="register">

<form method="POST" enctype="multipart/form-data">

<div class="section-title">1. Personal Details</div>
<div class="row g-3">
<div class="col-md-6">
<input type="text" name="name" class="form-control" placeholder="Full Name" required>
</div>
<div class="col-md-6">
<input type="email" name="email" class="form-control" placeholder="Father Name" required>
</div>
<div class="col-md-6">
<input type="email" name="email" class="form-control" placeholder="Email" required>
</div>

<div class="col-md-6">
<input type="text" class="form-control" placeholder="Mobile Number">
</div>

<div class="col-md-6">
<label>Profile Photo</label>
<input type="file" name="photo" class="form-control">
</div>
</div>

<div class="section-title mt-4">2. Academic Documents</div>
<div class="row g-3">

<div class="col-md-6">
<label>Academic Transcripts</label>
<input type="file" name="transcript" class="form-control">
</div>

<div class="col-md-6">
<label>Diploma / Degree Certificate</label>
<input type="file" name="degree" class="form-control">
</div>

<div class="col-md-6">
<label>ID Proof</label>
<input type="file" name="idproof" class="form-control">
</div>

<div class="col-md-6">
<label>Test Scores</label>
<input type="file" name="score" class="form-control">
</div>

<div class="col-md-6">
<label>Recommendation Letter</label>
<input type="file" name="recommend" class="form-control">
</div>

<div class="col-md-6">
<label>Essay</label>
<textarea name="essay" class="form-control"></textarea>
</div>

</div>

<div class="section-title mt-4">3. Required Documents</div>
<div class="row g-3">

<div class="col-md-6"><label>Aadhaar Card</label><input type="file" name="aadhaar" class="form-control"></div>
<div class="col-md-6"><label>Birth Certificate</label><input type="file" name="birth" class="form-control"></div>
<div class="col-md-6"><label>10th Marksheet</label><input type="file" name="marksheet10" class="form-control"></div>
<div class="col-md-6"><label>12th Marksheet</label><input type="file" name="marksheet12" class="form-control"></div>
<div class="col-md-6"><label>B.Ed / D.El.Ed</label><input type="file" name="bed" class="form-control"></div>
<div class="col-md-6"><label>CTET / TET</label><input type="file" name="tet" class="form-control"></div>
<div class="col-md-6"><label>Caste Certificate</label><input type="file" name="caste" class="form-control"></div>
<div class="col-md-6"><label>Domicile Certificate</label><input type="file" name="domicile" class="form-control"></div>
<div class="col-md-6"><label>Character Certificate</label><input type="file" name="character" class="form-control"></div>
<div class="col-md-6"><label>Experience Certificate</label><input type="file" name="experience" class="form-control"></div>
<div class="col-md-6"><label>Resume (CV)</label><input type="file" name="resume" class="form-control"></div>
<div class="col-md-6"><label>Signature</label><input type="file" name="signature" class="form-control"></div>

</div>

<button name="register" class="btn btn-primary w-100 mt-4">Register Teacher</button>

</form>

</div>

</div>
</div>
</div>

<?php } else { ?>

<!-- DASHBOARD -->
<div class="card shadow p-4 text-center">
<h2 class="text-success">Welcome <?= $_SESSION['name']; ?> 🎉</h2>
<p>Teacher ID: <?= $_SESSION['teacher']; ?></p>

<div class="mt-3">
<a href="class.php" class="btn btn-info m-1">Class</a>
<button class="btn btn-warning m-1">Assignment</button>
<button class="btn btn-success m-1">Fees</button>
</div>

<br>
<a href="?logout=true" class="btn btn-danger">Logout</a>
</div>

<?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
