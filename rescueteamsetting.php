<?php
session_start();
if(!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID']) ) {
  header('Location: SnugglepawsLogin.php');
}
$id = $_SESSION['userID'];



// Create a secure database connection
$con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");

// Check connection
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Use a prepared statement to prevent SQL injection
$sql = "SELECT * FROM user_tbl WHERE userID = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Check if the admin exists
if (mysqli_num_rows($result) == 0) {
    die("Admin not found.");
}

// Fetch admin details
$row = mysqli_fetch_assoc($result);

// Close statement and connection
mysqli_stmt_close($stmt);
mysqli_close($con);
?>

<?php
if (isset($_POST['btnregister'])) {
    $con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");

    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phonenumber = mysqli_real_escape_string($con, $_POST['mobileNo']);
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = $_POST['password'];

    // If password is provided, hash it, otherwise keep the old password

    // Update query
    $sql = "UPDATE user_tbl 
            SET mobileNo='$phonenumber', email='$email', 
                 UserName='$username', password='$password'
            WHERE userID='$id'";

    if (mysqli_query($con, $sql)) {
        echo "<div class='alert alert-success'>Profile updated successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($con) . "</div>";
    }

    mysqli_close($con);
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rescue Team</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #212529;
        }
        .navbar-brand, .nav-link {
            color: #ffffff !important;
        }
        .animal-card {
            transition: transform 0.3s;
        }
        .animal-card:hover {
            transform: scale(1.03);
        }
        .animal-img {
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }
        .footer {
            background-color: #212529;
            color: white;
        }
        .settings-page {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">Rescue Team</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="rescueteam.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="rescuedanimal.php">Rescued Animal</a></li>
                    <li class="nav-item"><a class="nav-link" href="adoption.php">Adoption</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Settings</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Settings Section -->
    <div class="container my-5 settings-page">
        <h2>Account Settings</h2>
        <form  method="post"  action="#">
            <div class="mb-3">
                <label class="form-label">Change Username</label>
                <input type="text" class="form-control" name="username" value="<?php echo $row['username']; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Change Phone Number</label>
                <input type="text" class="form-control" name="mobileNo" value="<?php echo $row['mobileNo']; ?>">
                
            </div>
            <div class="mb-3">
                <label class="form-label">Change Email</label>
                <input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>">
                
            </div>
            <div class="mb-3">
                <label class="form-label">Change Password</label>
                <input type="password" class="form-control" name="password" value="<?php echo $row['password']; ?>">
                
            </div>
            <button type="submit" class="btn btn-primary" name="btnregister">Save Changes</button>
        </form>
    </div>

    <!-- Footer -->
    <footer class="text-center py-3 footer">
        <p>© 2025 Rescue Team | All Rights Reserved</p>
    </footer>

    <!-- JavaScript for search bar -->
    <script>
        function searchAnimals() {
            let input = document.getElementById("searchBox").value.toLowerCase();
            let cards = document.querySelectorAll(".animal-card-container");

            cards.forEach(card => {
                let location = card.querySelector(".animal-location").textContent.toLowerCase();
                if (location.includes(input)) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none"; 
                }
            });
        }
    </script>

</body>
</html>
