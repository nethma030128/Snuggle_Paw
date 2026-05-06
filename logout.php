<?php
session_start();
// session_unset();
$_SESSION['isloggedin'] = false;
session_destroy();

header("Location: index.php");
exit;
?>
