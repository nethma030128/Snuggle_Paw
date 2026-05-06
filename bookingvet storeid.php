<?php
session_start(); // Start session

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['doc_id']) && isset($_POST['doc'])) {
    $_SESSION['docid'] = $_POST['doc_id'];
    $_SESSION['doc'] = $_POST['doc']; // Store admin ID in session

    // Redirect to the admin registration page
    header("Location:BookingPayment.php");
    exit();
} else {
    // Redirect back if accessed incorrectly
    header("Location: bookingvet.php"); // Change this to your actual dashboard file
    exit();
}
?>