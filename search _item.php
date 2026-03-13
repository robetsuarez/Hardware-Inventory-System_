<?php
session_start();
include "db.php";

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Get search query from GET request
$search = "";
if(isset($_GET['search'])){
    $search = trim($_GET['search']);
}

// Build SQL query
if(!empty($search)){
    $search_safe = $conn->real_escape_string($search);
    $sql = "SELECT * FROM items WHERE item_name LIKE '%$search_safe%' OR category LIKE '%$search_safe%' ORDER BY id ASC";
} else {
    $sql = "SELECT * FROM items ORDER BY id ASC";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Search Items | Hardware Inventory</title>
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

.btn-green{
    background:#00cc66;
    color:white;
    border:none;
}

.btn-green:hover{
    background:#00994d;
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
</style>
</head>

<body>
<nav class="navbar navbar-expand-lg">
<div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Hardware Inventory</a>
    <div class="d-flex">
        <span class="navbar-text me-3 text-white">
            Welcome, <?php echo htmlspecialchars($username); ?>
        </span>
        <a href="logout.php" class="btn btn-green">Logout</a>
    </div>
</div>
</nav>

<div class="container mt-5">
<h2 class="text-white mb-4">Search Items</h2>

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
        </tr>";
    }
} else {
    echo "<tr><td colspan='5' class='text-center'>No items found</td></tr>";
}
?>
</tbody>
</table>
</div>
</div>
</body>
</html>