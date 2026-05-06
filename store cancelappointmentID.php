<?php
session_start();// Start session

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id']) && isset($_POST['aid'])) {
    $_SESSION['id'] = $_POST['id'];
    $_SESSION['aid'] = $_POST['aid']; // Store admin ID in session

;

    if (isset($_POST['btnconfirm'])) {
      
      header("Location: cansel mail.php");
    exit();  
    }

    
}
 else {
    // Redirect back if accessed incorrectly
    header("Location: store cancelappointmentID.php"); // Change this to your actual dashboard file
    exit();
}
?>