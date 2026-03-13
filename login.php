<?php
session_start();
include "db.php";

$error = ""; // To store error messages

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if username exists
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $row['password'])) {

            // Start session
            $_SESSION['username'] = $row['username'];

            // Store login activity
            $conn->query("INSERT INTO login_logs (username) VALUES ('$username')");

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Invalid password!";
        }

    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login | Hardware Inventory</title>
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

.login-card{
    width:400px;
    padding:30px;
    border-radius:15px;
    background:white;
    box-shadow:0 10px 40px rgba(0,0,0,0.5);
}

.logo{
    font-size:40px;
    text-align:center;
    color:#00cc66;
}

.title{
    text-align:center;
    color:#00aa55;
    font-weight:700;
}

.btn-green{
    background:#00cc66;
    border:none;
    font-weight:600;
}

.btn-green:hover{
    background:#00994d;
}

.form-control:focus{
    border-color:#00cc66;
    box-shadow:0 0 5px #00cc66;
}

.alert a{
    text-decoration:underline;
    color:#007bff;
}
</style>
</head>

<body>

<div class="login-card">

<div class="logo">⚡</div>

<h3 class="title">Hardware Inventory</h3>
<p class="text-center text-muted">Login to your account</p>

<?php if(!empty($error)){ ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-green w-100">Login</button>

<div class="text-center mt-3">
Don't have an account? <a href="register.php">Register</a>
</div>

</form>

</div>

</body>
</html>