<?php
session_start(); // Start session

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['admin_id'])) {
    $_SESSION['admin_id'] = $_POST['admin_id']; // Store admin ID in session

    // Redirect to the admin registration page
    header("Location: adminedit others.php");
    exit();
} else {
    // Redirect back if accessed incorrectly
    header("Location: adminsidebar.php"); // Change this to your actual dashboard file
    exit();
}
?>