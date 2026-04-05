<!DOCTYPE html>
<html>
<head>
<title>Student Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body{
background: linear-gradient(135deg,#1d2b64,#f8cdda);
min-height:100vh;
font-family: 'Segoe UI', sans-serif;
display:flex;
justify-content:center;
align-items:center;
}

.form-card{
width:400px;
border-radius:15px;
}
</style>

</head>

<body>

<div class="card p-4 shadow form-card">

<h3 class="text-center text-primary">Student Registration</h3>

<form method="post">

<div class="mb-3">
<label>Name *</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Email *</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Mobile *</label>
<input type="text" name="mobile" class="form-control" required>
</div>

<div class="mb-3">
<label>Course *</label>
<select name="course" class="form-control" required>
<option value="">Select Course</option>
<option>BCA</option>
<option>B.Com</option>
<option>BA</option>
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

<a href="studentlogin.php" class="btn btn-success w-100 mt-2">
    Register
</a>

</form>

</div>

</body>
</html>
