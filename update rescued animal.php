<?php
session_start();
if (!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID'])) {
    header('Location: SnugglepawsLogin.php');
    exit();
}

$id = $_SESSION['userID'];

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['saveDetails'])) {  
    if (!isset($_SESSION['id'])) {
        die("<script>alert('Error: Report ID is missing!');</script>");
    }

    $reportID = $_SESSION['id'];
    $breed = $_POST['breed'];
    $age = intval($_POST['age']); // Convert to integer
    $gender = $_POST['gender'];
    $sts = 'available';

    $image = basename($_FILES["photo"]["name"]);

    // Image upload directory
    $targetDir = "photos/";
    $targetFilePath = $targetDir . $image;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    $allowedTypes = ["jpg", "jpeg", "png", "gif"];

    if (!empty($image) && !in_array($fileType, $allowedTypes)) {
        die("<script>alert('Error: Only JPG, JPEG, PNG & GIF files are allowed.');</script>");
    }

    // Establish database connection
    $con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");

    if (!$con) {
        die("<script>alert('Database connection failed: " . mysqli_connect_error() . "');</script>");
    }

    // Use prepared statement to prevent SQL injection
    $sql = "UPDATE reportedanimal_tbl SET breed = ?, age = ?, gender = ?, image = ?,status=? WHERE reportID = ?";
    $stmt = mysqli_prepare($con, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sisssi", $breed, $age, $gender, $image,$sts, $reportID);

        if (mysqli_stmt_execute($stmt)) {
            // Upload file if new image is provided
            if (!empty($image)) {
                move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFilePath);
            }
            echo "<script>alert('Profile updated successfully.');</script>";
        } else {
            echo "<script>alert('Error updating profile.');</script>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Error preparing statement.');</script>";
    }

    mysqli_close($con);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rescue Team - Rescued Animals</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f7fc;
        }
        .navbar {
            background-color: #212529;
        }
        .navbar-brand, .nav-link {
            color: #ffffff !important;
        }
        .animal-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border-radius: 15px;
            overflow: hidden;
        }
        .animal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
        }
        .animal-img {
            height: 250px;
            object-fit: cover;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }
        .footer {
            background-color: #212529;
            color: white;
        }
        .status-badge {
            font-size: 0.9rem;
            padding: 6px 12px;
            border-radius: 8px;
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
                    <li class="nav-item"><a class="nav-link" href="rescuedanimal.php">Rescued Animals</a></li>
                    <li class="nav-item"><a class="nav-link" href="adoption.php">Adoption</a></li>
                    <li class="nav-item"><a class="nav-link" href="rescueteamsetting.php">Settings</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Update Rescue Status Form -->
    <div class="container my-5">
        <div class="card p-4">
            <h2 class="text-center mb-4"><i class="fas fa-paw"></i> Update Rescue Status</h2>
            <form method="post" action="" enctype="multipart/form-data">
                <input type="hidden" name="reportID" value="<?= isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '' ?>">

                <div class="mb-3">
                    <label class="form-label">Breed:</label>
                    <input type="text" class="form-control" name="breed" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Age:</label>
                    <input type="number" class="form-control" name="age" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gender:</label>
                    <select class="form-select" name="gender" required>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Photo:</label>
                    <input type="file" class="form-control" name="photo" accept="image/*">
                </div>

                <button type="submit" class="btn btn-success w-100" name="saveDetails">Save Changes</button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-3 footer">
        <p>© 2025 Rescue Team | All Rights Reserved</p>
    </footer>

</body>
</html>
