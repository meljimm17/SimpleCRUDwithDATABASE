<?php
// Include database connection
include 'pdo.php';

// Check if we're deleting ALL users
if (isset($_GET["delete_all"]) && $_GET["delete_all"] == 1) {
    
    // SQL to delete ALL rows from the users table
    $sql = "DELETE FROM users";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    // Redirect back to view page with success message
    header("Location: view.php?deleted_all=1");
    exit();
    
} 
// Check if we're deleting a SINGLE user by ID
elseif (isset($_GET["id"])) {
    
    // Get the ID from the URL
    $id = $_GET["id"];
    
    // SQL to delete ONE specific row
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    
    // Redirect back to view page with success message
    header("Location: view.php?deleted=1");
    exit();
    
} 
// If no valid parameters, redirect to view page
else {
    header("Location: view.php");
    exit();
}
?>