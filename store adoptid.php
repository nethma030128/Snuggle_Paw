<?php
session_start(); // Start session

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id']) && isset($_POST['breed']) && isset($_POST['age']) && isset($_POST['gender'])) {
    $_SESSION['id'] = $_POST['id'];
    $_SESSION['breed'] = $_POST['breed'];
    $_SESSION['age'] = $_POST['age'];
    $_SESSION['gender'] = $_POST['gender']; // Store admin ID in session

    // Redirect to the admin registration page
    header("Location:update adoption.php");
    exit();
} else {
    // Redirect back if accessed incorrectly
    header("Location: useradoptpet.php"); // Change this to your actual dashboard file
    exit();
}
?>