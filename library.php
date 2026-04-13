<?php
session_start();

/* Demo Login */
$users = [
    "admin" => ["password" => "1234", "name" => "Library Admin"]
];

/* Initialize issued books */
if(!isset($_SESSION['issued_books'])){
    $_SESSION['issued_books'] = [];
}

$msg = "";

/* Login */
if(isset($_POST['login'])){
    $id = $_POST['username'];
    $pass = $_POST['password'];

    if(isset($users[$id]) && $users[$id]['password'] == $pass){
        $_SESSION['user'] = $id;
        $_SESSION['name'] = $users[$id]['name'];
    } else {
        $msg = "Invalid Username or Password!";
    }
}

/* Issue Book with Date & Time */
if(isset($_POST['issue'])){
    $book = $_POST['book'];

    if(!empty($book)){
        $_SESSION['issued_books'][] = [
            "name" => $book,
            "time" => date("d-m-Y h:i A")
        ];
    }
}

/* Logout */
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Library Portal</title>

<style>
body{
    font-family: Arial;
    background: linear-gradient(135deg,#2c3e50,#3498db);
    margin:0;
}

.login-box{
    width:300px;
    margin:100px auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
    text-align:center;
}

input{
    width:90%;
    padding:10px;
    margin:10px 0;
}

button{
    padding:10px 20px;
    background:#3498db;
    color:#fff;
    border:none;
    cursor:pointer;
}

button:hover{
    background:#2980b9;
}

.container{
    width:90%;
    margin:auto;
    margin-top:20px;
}

.card{
    background:#fff;
    padding:20px;
    border-radius:10px;
    margin-bottom:20px;
}

h2{
    text-align:center;
}

table{
    width:100%;
    border-collapse: collapse;
}

table, th, td{
    border:1px solid #ddd;
}

th, td{
    padding:10px;
    text-align:center;
}
</style>
</head>

<body>

<?php if(!isset($_SESSION['user'])){ ?>

<!-- LOGIN -->
<div class="login-box">
    <h2>📚 Library Login</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button name="login">Login</button>
    </form>
    <p style="color:red;"><?php echo $msg; ?></p>
    <p><b>Demo:</b> admin / 1234</p>
</div>

<?php } else { ?>

<!-- DASHBOARD -->
<div class="container">

<div class="card">
    <h2>Welcome, <?php echo $_SESSION['name']; ?> 📖</h2>
    <a href="?logout=true">Logout</a>
</div>

<div class="card">
    <h3>📚 Available Books</h3>
    <ul>
        <li>Computer Science Basics</li>
        <li>Database Management System</li>
        <li>Operating System</li>
        <li>Web Development</li>
        <li>Artificial Intelligence</li>
    </ul>
</div>

<div class="card">
    <h3>📖 Issue Book</h3>
    <form method="post">
        <input type="text" name="book" placeholder="Enter Book Name" required>
        <button name="issue">Issue</button>
    </form>
</div>

<div class="card">
    <h3>📊 Issued Books Details</h3>
    <table>
        <tr>
            <th>S.No</th>
            <th>Book Name</th>
            <th>Date & Time</th>
        </tr>

        
    </table>

    <p><b>Total Books Issued:</b> <?php echo count($_SESSION['issued_books']); ?></p>

    

</div>

</div>

<?php } ?>

</body>
</html>
