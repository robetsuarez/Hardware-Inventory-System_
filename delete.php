<?php
session_start();
include "db.php";

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Check if an item ID is provided in the URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Convert to integer for security

    // Delete the item from the database
    $delete_query = "DELETE FROM items WHERE id = $id";
    if ($conn->query($delete_query) === TRUE) {
        // Optional: you can store a success message in session
        $_SESSION['message'] = "Item deleted successfully.";
    } else {
        $_SESSION['message'] = "Error deleting item: " . $conn->error;
    }

    // Redirect back to dashboard
    header("Location: dashboard.php");
    exit();
} else {
    // No ID provided, redirect to dashboard
    header("Location: dashboard.php");
    exit();
}
?>