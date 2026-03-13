<?php
session_start();
include "db.php";

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Handle Add Item form submission
$add_error = "";
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_item'])){
    $item_name = trim($_POST['item_name']);
    $category = trim($_POST['category']);
    $quantity = trim($_POST['quantity']);

    if(!empty($item_name) && !empty($category) && is_numeric($quantity)){
        $insert = "INSERT INTO items (item_name, category, quantity) VALUES ('$item_name','$category','$quantity')";
        if($conn->query($insert) !== TRUE){
            $add_error = "Error adding item: ".$conn->error;
        }
    } else {
        $add_error = "Please fill in all fields correctly.";
    }
}

// Handle search
$search = "";
if (isset($_GET['search']) && strlen(trim($_GET['search'])) > 0) {
    $search = trim($_GET['search']);
    $search_safe = $conn->real_escape_string($search);
    // Case-insensitive search
    $sql = "SELECT * FROM items 
            WHERE LOWER(item_name) LIKE LOWER('%$search_safe%') 
            OR LOWER(category) LIKE LOWER('%$search_safe%') 
            ORDER BY id ASC";
} else {
    // If search is empty or removed, show all items
    $search = "";
    $sql = "SELECT * FROM items ORDER BY id ASC";
}

$result = $conn->query($sql);
?>

// Build SQL query safely
if(!empty($search)){
    $search_safe = $conn->real_escape_string($search);
    // Case-insensitive search
    $sql = "SELECT * FROM items 
            WHERE LOWER(item_name) LIKE LOWER('%$search_safe%') 
            OR LOWER(category) LIKE LOWER('%$search_safe%') 
            ORDER BY id ASC";
} else {
    $sql = "SELECT * FROM items ORDER BY id ASC";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Hardware Inventory</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#001a00,#003300,#00ff88);
    min-height: 100vh;
}

.navbar{
    background:#00cc66;
}

.navbar-brand{
    color:white !important;
    font-weight:700;
}

.dashboard-container{
    padding:30px;
}

.card{
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.3);
    margin-bottom:20px;
}

.card-title{
    color:#00aa55;
    font-weight:700;
}

.logout-btn{
    background:#00994d;
    color:white;
    border:none;
}

.logout-btn:hover{
    background:#007733;
}

.btn-green{
    background:#00cc66;
    color:white;
    border:none;
}

.btn-green:hover{
    background:#00994d;
}

.btn-danger{
    background:#ff4d4d;
    border:none;
    color:white;
}

.btn-danger:hover{
    background:#cc0000;
}

.table thead{
    background:#00cc66;
    color:white;
}

.table tbody tr:nth-child(even){
    background:#f1fff5;
}

.table tbody tr:nth-child(odd){
    background:#e6ffe8;
}

.input-group>.form-control:focus{
    border-color:#00cc66;
    box-shadow:0 0 5px #00cc66;
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
<div class="container-fluid">
    <a class="navbar-brand" href="#">Hardware Inventory</a>
    <div class="d-flex">
        <span class="navbar-text me-3 text-white">
            Welcome, <?php echo htmlspecialchars($username); ?>
        </span>
        <a href="logout.php" class="btn logout-btn">Logout</a>
    </div>
</div>
</nav>

<div class="dashboard-container container">

<h2 class="text-white mb-4">Admin Dashboard</h2>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card p-4 text-center">
            <h5 class="card-title">Total Users</h5>
            <p class="card-text fs-4"><?php echo $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total']; ?></p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 text-center">
            <h5 class="card-title">Total Login Logs</h5>
            <p class="card-text fs-4"><?php echo $conn->query("SELECT COUNT(*) AS total FROM login_logs")->fetch_assoc()['total']; ?></p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 text-center">
            <h5 class="card-title">Inventory Items</h5>
            <p class="card-text fs-4"><?php echo $conn->query("SELECT COUNT(*) AS total FROM items")->fetch_assoc()['total'] ?? 0; ?></p>
        </div>
    </div>
</div>

<!-- Add Item Form -->
<div class="mb-3">
<h4 class="text-white">Add New Item</h4>
<?php if($add_error!=""){ ?>
<div class="alert alert-danger"><?php echo $add_error; ?></div>
<?php } ?>
<form method="POST" class="row g-2">
    <input type="hidden" name="add_item" value="1">
    <div class="col-md-4">
        <input type="text" name="item_name" class="form-control" placeholder="Item Name" required>
    </div>
    <div class="col-md-3">
        <input type="text" name="category" class="form-control" placeholder="Category" required>
    </div>
    <div class="col-md-2">
        <input type="number" name="quantity" class="form-control" placeholder="Quantity" required>
    </div>
    <div class="col-md-3">
        <button class="btn btn-green w-100">Add Item</button>
    </div>
</form>
</div>

<!-- Search Form -->
<form method="GET" class="mb-3">
<div class="input-group">
    <input type="text" name="search" class="form-control" placeholder="Search by Item Name or Category" value="<?php echo htmlspecialchars($search); ?>">
    <button class="btn btn-green" type="submit">Search</button>
</div>
</form>

<!-- Items Table -->
<div class="table-responsive">
<table class="table table-bordered">
<thead>
<tr>
    <th>ID</th>
    <th>Item Name</th>
    <th>Category</th>
    <th>Quantity</th>
    <th>Added At</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>".$row['id']."</td>
            <td>".htmlspecialchars($row['item_name'])."</td>
            <td>".htmlspecialchars($row['category'])."</td>
            <td>".$row['quantity']."</td>
            <td>".$row['added_at']."</td>
            <td>
                <a href='edit.php?id=".$row['id']."' class='btn btn-sm btn-success'>Edit</a>
                <a href='delete.php?id=".$row['id']."' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='6' class='text-center'>No items found</td></tr>";
}
?>
</tbody>
</table>
</div>

</div>
</body>
</html>