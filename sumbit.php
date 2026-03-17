<?php
session_start();

// Demo login data
$users = [
    "2024/RJ/101" => "1234"
];

$msg = "";
$showRegister = false;

// Login
if(isset($_POST['login'])){
    $id = $_POST['enroll'];
    $pass = $_POST['password'];

    if(isset($users[$id]) && $users[$id] == $pass){
        $msg = "<div class='alert alert-success text-center'>Login Successful</div>";
    } else {
        $msg = "<div class='alert alert-danger text-center'>Invalid Login</div>";
    }
}

// Registration
if(isset($_POST['register'])){
    $msg = "<div class='alert alert-success text-center'>
                ✅ Admission Form Submitted Successfully!
            </div>";
    $showRegister = true;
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
.village-box { border:1px solid #ccc; height:120px; overflow-y:auto; padding:10px; background:#fff; }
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

<button type="submit" name="login" class="btn btn-primary w-100">Login</button>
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
</div>

<div class="section-title mt-4">2. Contact & Location</div>

<textarea class="form-control mb-2" placeholder="Address"></textarea>

<div class="row g-2">
<div class="col-md-4">
<select id="stateSelect" class="form-select" onchange="loadDistricts()">
<option>Select State</option>
<option value="Rajasthan">Rajasthan</option>
</select>
</div>

<div class="col-md-4">
<select id="districtSelect" class="form-select" onchange="loadVillages()">
<option>Select District</option>
</select>
</div>

<div class="col-md-4">
<div id="villageList" class="village-box">
Select District First
</div>
</div>
</div>

<input type="tel" class="form-control mt-2 mb-3" placeholder="Mobile Number">

<button type="submit" name="register" class="btn btn-success w-100">Submit Form</button>

</form>

</div>

</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>

// Districts
const districts = [
"Ajmer","Alwar","Banswara","Baran","Barmer","Bharatpur","Bhilwara","Bikaner",
"Bundi","Chittorgarh","Churu","Dausa","Dholpur","Dungarpur",
"Sri Ganganagar","Hanumangarh","Jaipur","Jaisalmer","Jalore",
"Jhalawar","Jhunjhunu","Jodhpur","Karauli","Kota","Nagaur",
"Pali","Pratapgarh","Rajsamand","Sawai Madhopur","Sikar",
"Sirohi","Tonk","Udaipur"
];

// Load districts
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

// Jhunjhunu villages
const jhunjhunuVillages = [
"Jhunjhunu City","Chirawa","Pilani","Nawalgarh","Mandawa","Buhana",
"Khetri","Surajgarh","Udaipurwati","Bagar","Dundlod","Malsisar",
"Alsisar","Singhana","Gudha","Pacheri Bari","Baragaon","Islampur",
"Basawa","Chanana","Kajra","Kalakhari","Khudana","Badbar"
];

// Load village list
function loadVillages(){
    let district = document.getElementById("districtSelect").value;
    let box = document.getElementById("villageList");

    if(district === "Jhunjhunu"){
        let html = "<ul>";
        jhunjhunuVillages.forEach(v => {
            html += "<li>" + v + "</li>";
        });
        html += "</ul>";
        box.innerHTML = html;
    } else {
        box.innerHTML = "No village data available";
    }
}

// Auto open register tab + clear form after submit
document.addEventListener("DOMContentLoaded", function(){

    <?php if($showRegister){ ?>
        var tab = new bootstrap.Tab(document.querySelector('[data-bs-target="#register"]'));
        tab.show();

        document.querySelectorAll("#register input, #register textarea").forEach(el => el.value = "");
    <?php } ?>

});

</script>

</body>
</html>