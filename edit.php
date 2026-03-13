<?php
session_start();
include "db.php";

// Check login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Get item ID from URL
if(!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];
$error = "";

// Fetch item data
$itemResult = $conn->query("SELECT * FROM items WHERE id='$id'");
if($itemResult->num_rows == 0){
    header("Location: dashboard.php");
    exit();
}
$item = $itemResult->fetch_assoc();

// Handle form submission
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $item_name = $_POST['item_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    $update = "UPDATE items SET item_name='$item_name', category='$category', quantity='$quantity' WHERE id='$id'";
    if($conn->query($update) === TRUE){
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Error updating item: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Item | Hardware Inventory</title>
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

.edit-card{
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

.alert{
    margin-bottom:15px;
}
</style>
</head>

<body>

<div class="edit-card">
<div class="logo">⚡</div>
<h3 class="title">Edit Item</h3>

<?php if($error!=""){ ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">
<div class="mb-3">
<label>Item Name</label>
<input type="text" name="item_name" class="form-control" required value="<?php echo htmlspecialchars($item['item_name']); ?>">
</div>

<div class="mb-3">
<label>Category</label>
<input type="text" name="category" class="form-control" required value="<?php echo htmlspecialchars($item['category']); ?>">
</div>

<div class="mb-3">
<label>Quantity</label>
<input type="number" name="quantity" class="form-control" required value="<?php echo $item['quantity']; ?>">
</div>

<button class="btn btn-green w-100">Update Item</button>
<div class="text-center mt-3">
<a href="dashboard.php">Back to Dashboard</a>
</div>
</form>
</div>

</body>
</html>