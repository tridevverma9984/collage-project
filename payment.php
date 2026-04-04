<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment Page</title>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment Page</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Inter',sans-serif;
    background: linear-gradient(135deg,#1d2b64,#f8cdda);
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    margin:0;
}

.card{
    background:#fff;
    width:100%;
    max-width:420px;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    color:#002642;
}

.payment-option{
    margin:10px 0;
}

.qr{
    width:200px;
    height:200px;
    display:block;
    margin:15px auto;
    border-radius:10px;
    border:1px solid #ccc;
}

input{
    width:100%;
    padding:10px;
    margin:5px 0;
    border-radius:8px;
    border:1px solid #ccc;
}

label{
    font-weight:600;
    margin-top:10px;
}

.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
    margin-top:10px;
}

.btn-pay{
    background:#002642;
    color:#ffd966;
}

.success{
    text-align:center;
    color:green;
    font-weight:bold;
    margin-top:15px;
}
</style>

<script>
function showOption(type){
    document.getElementById("upiBox").style.display="none";
    document.getElementById("cardBox").style.display="none";

    if(type==="upi"){
        document.getElementById("upiBox").style.display="block";
    }else{
        document.getElementById("cardBox").style.display="block";
    }

}
</script>

</head>

<body>

<div class="card">

<h2>Payment</h2>
<p><strong>Amount: ₹200</strong></p>

<!-- OPTIONS -->

<p><strong>UPI ID:</strong> 9257969984.wallet@phonepe</p>

<!-- UPI BOX -->
<div id="upiBox">
    <p><b>Scan & Pay</b></p>
    <img src="C:\Users\INDIA\Downloads\fdrtv.jpeg" class="qr">
</div>

<!-- CARD BOX -->
<div id="cardBox" style="display:none;">

    <label>Card Number</label>
    <input type="text" placeholder="1234 5678 9012 3456">

    <label>Card Holder Name</label>
    <input type="text" placeholder="Enter Name on Card">

    <label>Expiry Date</label>
    <input type="text" placeholder="MM/YY">

    <label>CVV</label>
    <input type="password" placeholder="***">

</div>

<button class="btn btn-pay" onclick="payNow()">Pay Now</button>

<div id="msg" class="success"></div>

</div>

</body>
</html>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Inter',sans-serif;
    background: linear-gradient(135deg,#1d2b64,#f8cdda);
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    margin:0;
}

.card{
    background:#fff;
    width:100%;
    max-width:420px;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    color:#002642;
}

.payment-option{
    margin:10px 0;
}

.qr{
    width:200px;
    display:block;
    margin:15px auto;
    border-radius:10px;
    border:1px solid #ccc;
}

input{
    width:100%;
    padding:10px;
    margin:5px 0;
    border-radius:8px;
    border:1px solid #ccc;
}

label{
    font-weight:600;
    margin-top:10px;
}

.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
    margin-top:10px;
}

.btn-pay{
    background:#002642;
    color:#ffd966;
}

.success{
    text-align:center;
    color:green;
    font-weight:bold;
    margin-top:15px;
}
</style>
<script>
function showOption(type){
    document.getElementById("upiBox").style.display="none";
    document.getElementById("cardBox").style.display="none";

    if(type==="upi"){
        document.getElementById("upiBox").style.display="block";
    }else{
        document.getElementById("cardBox").style.display="block";
    }
}

function payNow(){

    let isUPI = document.querySelector('input[name="pay"]:checked').value === "upi";

    let upiInput = document.getElementById("upiInput") ? document.getElementById("upiInput").value : "";

    }

    document.getElementById("msg").innerHTML = "✅ Payment Successful!";

</script>

</head>

<body>

<div class="card">

<h2>Payment</h2>
<p><strong>Amount: ₹200</strong></p>

<!-- OPTIONS -->
<div class="payment-option">
<input type="radio" name="pay" value="upi" onclick="showOption('upi')" checked> UPI
</div>
<p><strong>UPI ID:</strong> 9257969984.wallet@phonepe</p>



<div id="upiBox">
    <p><b>Scan & Pay </b></p>

    <img src="images/fdrtv.jpeg" class="qr">
   


<div id="cardBox" style="display:none;">

    <label>Card Number</label>
    <input type="text" id="cardNumber" placeholder="1234 5678 9012 3456">

    <label>Card Holder Name</label>
    <input type="text" id="cardName" placeholder="Enter Name on Card">

    <label>Expiry Date</label>
    <input type="text" id="expiry" placeholder="MM/YY">

    <label>CVV</label>
    <input type="password" id="cvv" placeholder="***">

</div>

<button class="btn btn-pay" onclick="payNow()">Pay Now</button>

<div id="msg" class="success"></div>

</div>

</body>
</html>
