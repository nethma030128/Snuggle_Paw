<?php
session_start();
if (!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID'])) {
    header('Location: SnugglepawsLogin.php');
    exit();
}

$id = $_SESSION['userID'];

// Database connection
$con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch user details securely
$sql = "SELECT * FROM user_tbl WHERE userID = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("User not found.");
}

$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Form submission logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btnregister'])) {
    $sp = mysqli_real_escape_string($con, $_POST['speciallity']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phonenumber = mysqli_real_escape_string($con, $_POST['mobileNo']);
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = $_POST['password'];
    $fileName = basename($_FILES["animalPhotos"]["name"]);

    // Secure file upload handling
    $targetDir = "photos/";
    $targetFilePath = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    $allowedTypes = ["jpg", "jpeg", "png", "gif"];

    if (!empty($fileName) && !in_array($fileType, $allowedTypes)) {
        die("<script>alert('Error: Only JPG, JPEG, PNG & GIF files are allowed.');</script>");
    }

        $sql = "UPDATE user_tbl 
                SET mobileNo=?, email=?, UserName=?, password=?, speciallity=?, image=? 
                WHERE userID=?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "ssssssi", $phonenumber, $email, $username, $password, $sp, $fileName, $id);
    

    if (mysqli_stmt_execute($stmt)) {
        if (!empty($fileName)) {
            move_uploaded_file($_FILES["animalPhotos"]["tmp_name"], $targetFilePath);
        }
        echo "<script>alert('Profile updated successfully.');</script>";
    } else {
        echo "<script>alert('Error updating profile.');</script>";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($con);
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
            <a class="navbar-brand" href="#"> Vet Panel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="vethomepage1.php">Appointments</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Account Settings</a></li>
                    
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Settings Section -->
    <div class="container my-5 settings-page">
        <h2>Account Settings</h2>
        <form  method="post"  action="#" enctype="multipart/form-data">
            <div class="mb-3">
                        <label class="form-label">add Profile Picture</label>
                        <input class="form-control" type="file" id="animalPhotos" name="animalPhotos" accept="image/*" multiple>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Add speciallity</label>
                        <input type="text" class="form-control" name="speciallity">
                    </div>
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
