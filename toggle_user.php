<?php
session_start();
include "db.php";

// 1. Check if the database connection actually loaded
if (!isset($conn)) {
    die("ERROR: Database connection ($conn) is missing. Check your db.php file.");
}

// 2. Check if the system actually recognizes you as an admin right now
if(!isset($_SESSION['admin'])){
    die("ERROR: The system does not think you are logged in as an admin right now. Your 'admin' session variable is missing.");
}

// 3. Check if the URL passed the correct data
if(isset($_GET['id']) && isset($_GET['action'])) {
    
    $id = intval($_GET['id']); 
    $action = $_GET['action'];
    $new_status = ($action === 'block') ? 'blocked' : 'active';

    echo "<h3>Debugging Info:</h3>";
    echo "Attempting to update User ID: <b>$id</b> to Status: <b>$new_status</b>...<br>";

    // Prepare the SQL statement
    $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
    
    // Check if the SQL statement prepared correctly
    if (!$stmt) {
        die("ERROR: SQL Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("si", $new_status, $id);
    
    // Execute and check for errors
    if($stmt->execute()) {
        echo "<br><span style='color: green; font-weight: bold;'>SUCCESS! The database was updated.</span>";
        echo "<br><a href='manage_users.php'>Click here to go back to Manage Users</a>";
    } else {
        die("<br><span style='color: red; font-weight: bold;'>ERROR: SQL Execute failed: " . $stmt->error . "</span>");
    }
    
    $stmt->close();
} else {
    die("ERROR: Missing ID or Action in the URL. Did you click the button properly?");
}
?>