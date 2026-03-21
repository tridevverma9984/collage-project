<?php
session_start();

// Demo login data
$users = [
    "2024/RJ/101" => "1234"
];

$msg = "";

// Login
if(isset($_POST['login'])){
    $id = $_POST['enroll'];
    $pass = $_POST['password'];

    if(isset($users[$id]) && $users[$id] == $pass){
        $msg = "<div class='alert alert-success'>Login Successful</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Invalid Login</div>";
    }
}

// Registration
if(isset($_POST['register'])){
    $msg = "<div class='alert alert-success'>Form Submitted Successfully</div>";
}
?>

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
.signature-box { border:1px dashed #ccc; height:80px; display:flex; align-items:center; justify-content:center; }
</style>

</head>
<body>

<div class="container auth-container">
<div class="card shadow-lg">
<div class="card-body p-4">

<h3 class="text-center mb-3">Student Admission Portal</h3>

<?= $msg ?>

<ul class="nav nav-pills nav-justified mb-4">
<li class="nav-item">
<button class="nav-link active" data-bs-toggle="pill" data-bs-target="#login">Old Student Login</button>
</li>
<li class="nav-item">
<button class="nav-link" data-bs-toggle="pill" data-bs-target="#register">New Registration</button>
</li>
</ul>

<div class="tab-content">

<!-- LOGIN -->
<div class="tab-pane fade show active" id="login">
<div class="row justify-content-center">
<div class="col-md-5">

<form method="POST">

<label>Enrollment ID</label>
<input type="text" name="enroll" class="form-control mb-2" required>

<label>Password</label>
<input type="password" name="password" class="form-control mb-3" required>

<button type="button" class="btn btn-warning w-100 mb-2">Forget Password</button>

<button type="submit" name="login" class="btn btn-primary w-100 mb-2">Login</button>


<a href="index.php" class="btn btn-secondary w-100">Back To Home</a>

</form>

</div>
</div>
</div>

<!-- REGISTER -->
<div class="tab-pane fade" id="register">

<form method="POST">

<div class="section-title">1. Personal Information</div>
<div class="row g-3">
<div class="col-md-6">
<input type="text" class="form-control" placeholder="Student Name" required>
</div>
<div class="col-md-3">
<input type="date" class="form-control" required>
</div>
<div class="col-md-3">
<select class="form-select">
<option>BCA</option><option>B.COM</option><option>B.SC</option><option>B.A</option>
</select>
</div>

<div class="col-md-6">
<input type="text" class="form-control" placeholder="Father Name">
</div>
<div class="col-md-6">
<input type="text" class="form-control" placeholder="Mother Name">
</div>
</div>

<textarea class="form-control mb-2" placeholder="Address"></textarea>

<div class="row g-2">
<div class="col-md-4">
<select id="stateSelect" class="form-select" onchange="loadDistricts()">
<option>Select State</option>
<option value="Rajasthan">Rajasthan</option>
</select>
</div>

<div class="col-md-4">
<select id="districtSelect" class="form-select">
<option>Select District</option>
</select>
</div>
<div class="col-md-6">
    <input type="text" 
           name="pincode" 
           class="form-control" 
           placeholder="Pincode (6 Digits)" 
           maxlength="6" 
           oninput="this.value = this.value.replace(/[^0-9]/g, '');"
           inputmode="numeric">
</div>
<label for="tehsil">Select Tehsil:</label>
<select id="tehsil" name="tehsil">
  <option value="amer">Bissau</option>
  <option value="sanganer">Buhana</option>
  <option value="sanganer">Chirawa</option>
  <option value="phulera">Gudhagorji</option>
 <option value="amer">Jhunjhunu</option>
  <option value="sanganer">Khetri</option>
  <option value="sanganer">Malsisar</option>
  <option value="sanganer">Mandawa</option>
  <option value="phulera">Nawalgarh</option>
  <option value="phulera">Pilani</option>
  <option value="phulera">Surajgarh</option>
   <option value="phulera">Udaipurwati</option>
</select>

<div class="col-md-4">
<input type="text" class="form-control" placeholder="Village Name">
</div>
</div>

<input type="tel" class="form-control mt-2 mb-3" placeholder="Mobile Number">


<input type="text" class="form-control mb-3" placeholder="Last School Name">

<!-- Academic -->
<div class="section-title">2. Academic Details</div>

<h6 class="text-primary">Class 10th</h6>
<div class="row g-2 mb-3">
<div class="col-md-4">
<input type="text" class="form-control" placeholder="Board">
</div>
<div class="col-md-4">
<input type="text" class="form-control" placeholder="School Name">
</div>
<div class="col-md-4">
<input type="text" class="form-control" placeholder="Percentage">
</div>
</div>
<input type="text" class="form-control mb-3" placeholder=" School Name">
<h6 class="text-success">Class 12th</h6>
<div class="row g-2 mb-3">
<div class="col-md-4">
<input type="text" class="form-control" placeholder="Board">
</div>
<div class="col-md-4">
<select class="form-select">
<option>Science</option>
<option>Commerce</option>
<option>Arts</option>
</select>
</div>
<div class="col-md-4">
<input type="text" class="form-control" placeholder="Percentage">
</div>
</div>
<input type="text" class="form-control mb-3" placeholder="Last School Name">



<div class="section-title">3. Declaration</div>
<input type="date" class="form-control mb-3">



<button type="submit" name="register" class="btn btn-success w-100">Submit Form</button>


</form>

</div>

</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function showRegister(){
    var tab = new bootstrap.Tab(document.querySelector('[data-bs-target="#register"]'));
    tab.show();
}


const districts = [
"Ajmer","Alwar","Anupgarh (New)","Balotra (New)","Banswara","Baran","Barmer",
"Beawar (New)","Bharatpur","Bhilwara","Bikaner","Bundi","Chittorgarh","Churu",
"Dausa","Deeg (New)","Dholpur","Didwana-Kuchaman (New)","Dudu (New)","Dungarpur",
"Sri Ganganagar","Gangapur City (New)","Hanumangarh","Jaipur","Jaipur Rural (New)",
"Jaisalmer","Jalore","Jhalawar","Jhunjhunu","Jodhpur","Jodhpur Rural (New)",
"Karauli","Kekri (New)","Khairthal-Tijara (New)","Kotputli-Behror (New)","Kota",
"Nagaur","Neem-Ka-Thana (New)","Pali","Phalodi (New)","Pratapgarh","Rajsamand",
"Salumbar (New)","Sanchore (New)","Sawai Madhopur","Shahpura (New)","Sikar",
"Sirohi","Tonk","Udaipur"
];

function loadDistricts(){
    let d = document.getElementById("districtSelect");
    d.innerHTML = "<option>Select District</option>";

    districts.forEach(x=>{
        let opt = document.createElement("option");
        opt.value = x;
        opt.text = x;
        d.add(opt);
    });
}
function loadDistricts(){
    let d = document.getElementById("districtSelect");
    d.innerHTML = "<option>Select District</option>";

    districts.forEach(x=>{
        let opt = document.createElement("option");
        opt.value = x;
        opt.text = x;
        d.add(opt);
    });
}


const jhunjhunuVillages = [
"Jhunjhunu City",
"Chirawa",
"Pilani",
"Nawalgarh",
"Mandawa",
"Buhana",
"Khetri",
"Surajgarh",
"Udaipurwati",
"Bagar",
"Dundlod",
"Malsisar",
"Alsisar",
"Singhana",
"Gudha",
"Pacheri Bari",
"Baragaon",
"Islampur",
"Basawa",
"Chanana",
"Kajra",
"Kalakhari",
"Khudana",
"Badbar"
];

function loadVillages(){
    let district = document.getElementById("districtSelect").value;
    let v = document.getElementById("villageSelect");

    v.innerHTML = "<option>Select City/Village</option>";

    if(district === "Jhunjhunu"){
        jhunjhunuVillages.forEach(x=>{
            let opt = document.createElement("option");
            opt.value = x;
            opt.text = x;
            v.add(opt);
        });
    }
}
</script>

</body>
</html>
