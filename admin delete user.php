<?php
session_start(); // Start session

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['admin_id'])) {
    $_SESSION['admin_id'] = $_POST['admin_id']; // Store admin ID in session

    $con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");

// Check connection
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Use a prepared statement to prevent SQL injection
$sql = "delete  FROM user_tbl WHERE userID = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $admin_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);


// Close statement and connection
mysqli_stmt_close($stmt);
mysqli_close($con);
} else {
    // Redirect back if accessed incorrectly
    header("Location: adminsidebar.php"); // Change this to your actual dashboard file
    exit();
}
?>
