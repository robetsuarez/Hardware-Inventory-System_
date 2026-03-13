<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Logout | Hardware Inventory</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#001a00,#003300,#00ff88);
    font-family: Arial, Helvetica, sans-serif;
}

.logout-card{
    width:400px;
    padding:30px;
    border-radius:15px;
    background:white;
    box-shadow:0 10px 40px rgba(0,0,0,0.5);
    text-align:center;
}

.logo{
    font-size:40px;
    color:#00cc66;
}

.title{
    color:#00aa55;
    font-weight:700;
    margin-bottom:20px;
}

.btn-green{
    background:#00cc66;
    border:none;
    font-weight:600;
    color:white;
}

.btn-green:hover{
    background:#00994d;
}
</style>
</head>

<body>

<div class="logout-card">
<div class="logo">⚡</div>
<h3 class="title">You have been logged out</h3>
<p>Redirecting to login page...</p>
<a href="login.php" class="btn btn-green mt-3">Go to Login</a>
</div>

<script>
// Auto redirect after 2 seconds
setTimeout(function(){
    window.location.href = "login.php";
}, 2000);
</script>

</body>
</html>