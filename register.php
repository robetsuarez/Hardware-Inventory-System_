<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if username or email already exists
    $check = "SELECT * FROM users WHERE username='$username' OR email='$email'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        $error = "Username or Email already exists!";
    } else {
        $sql = "INSERT INTO users (fullname, username, email, password)
                VALUES ('$fullname','$username','$email','$password')";
        if ($conn->query($sql) === TRUE) {
            // Redirect to login page after successful registration
            header("Location: login.php");
            exit();
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Register | Hardware Inventory</title>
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

.register-card{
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

<div class="register-card">

<div class="logo">⚡</div>

<h3 class="title">Hardware Inventory</h3>
<p class="text-center text-muted">Create an Account</p>

<?php if(!empty($error)){ ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label>Full Name</label>
<input type="text" name="fullname" class="form-control" required>
</div>

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-green w-100">Register</button>

<div class="text-center mt-3">
Already have an account? <a href="login.php">Login</a>
</div>

</form>

</div>

</body>
</html>