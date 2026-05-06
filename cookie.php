

<?php
// Set a cookie (if it doesn't already exist)
if (!isset($_COOKIE["user"])) {
    setcookie("user", "John Doe", time() + 3600, "/","",0);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie Example</title>
    <style>
        footer {
            background-color: #497d81;
            color: white;
            padding: 20px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <footer>
        <?php
        // Display the cookie value in the footer
        if (isset($_COOKIE["user"])) {
            echo "Logged in as: " . htmlspecialchars($_COOKIE["user"]);
        } else {
            echo "To better experience login to our website";
        }
        ?>
    </footer>
</body>
</html>