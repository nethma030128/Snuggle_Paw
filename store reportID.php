<?php
session_start(); // Start session

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $_SESSION['id'] = $_POST['id']; // Store admin ID in session

    // Redirect to the admin registration page
    header("Location: update report animal.php");
    exit();
} else {
    // Redirect back if accessed incorrectly
    header("Location: rescueteam.php"); // Change this to your actual dashboard file
    exit();
}
?>