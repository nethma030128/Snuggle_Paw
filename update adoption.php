

<?php
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID']) || !isset($_SESSION['UserName'])) {
    header('Location: SnugglepawsLogin.php');
    exit();
}

$id = $_SESSION['userID'];
$name = $_SESSION['UserName'];

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['saveDetails']) && isset($_SESSION['id'])) {  
    $reportid = $_SESSION['id'];

    // Ensure session data for breed, age, and gender are available
    if (!isset($_SESSION['breed'], $_SESSION['age'], $_SESSION['gender'])) {
        die("<script>alert('Missing required session data!');</script>");
    }

    // Sanitize session data
    $breed = $_SESSION['breed'];
    $age = $_SESSION['age'];
    $gender = $_SESSION['gender'];

    // Establish database connection
    $con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");

    if (!$con) {
        die("<script>alert('Database connection failed: " . mysqli_connect_error() . "');</script>");
    }

    // Begin transaction
    mysqli_begin_transaction($con);

    // Insert into adoptedanimal_tbl
    $sql = "INSERT INTO adoptedanimal_db (reportID, userID, age, breed, gender, username) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "isssss", $reportid, $id, $age, $breed, $gender, $name);
        if (!mysqli_stmt_execute($stmt)) {
            mysqli_rollback($con);
            echo "<script>alert('Error inserting into adoptedanimal_tbl'); window.location.href='useradoptpet.php';</script>";
            exit();
        }
        mysqli_stmt_close($stmt);
    } else {
        mysqli_rollback($con);
        echo "<script>alert('Error preparing insert statement.'); window.location.href='useradoptpet.php';</script>";
        exit();
    }

    // Update status in reportedanimal_tbl
    $sql1 = "UPDATE reportedanimal_tbl SET status='adopted' WHERE reportID=?";
    $stmt1 = mysqli_prepare($con, $sql1);

    if ($stmt1) {
        mysqli_stmt_bind_param($stmt1, "i", $reportid);
        if (!mysqli_stmt_execute($stmt1)) {
            mysqli_rollback($con);
            echo "<script>alert('Error updating reportedanimal_tbl'); window.location.href='adoption.php';</script>";
            exit();
        }
        mysqli_stmt_close($stmt1);
    } else {
        mysqli_rollback($con);
        echo "<script>alert('Error preparing update statement.'); window.location.href='adoption.php';</script>";
        exit();
    }

    // Commit transaction
    mysqli_commit($con);
    echo "<script>alert('Adoption recorded successfully!'); window.location.href='adoption.php';</script>";

    // Close connection
    mysqli_close($con);
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Snugglepaws - Adopt a Pet</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
      
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body
          {background-color: #001F3F;
          padding-top: 70px;
        }

    .navbar {
      background-color: #497d81;
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .navbar-nav .nav-link {
      color: white;
      transition: color 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
      color: #82a399;
      text-decoration: underline;
    }

         {
            font-family: 'Arial', sans-serif;
        }
        .hero {
            background: url('3.jpg') no-repeat center center/cover;
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .search-bar {
            margin-top: -50px;
            position: relative;
            z-index: 2;
        }
        .card {
            transition: transform 0.3s, box-shadow 0.3s;
            border-radius: 10px;
            overflow: hidden;
        }
        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        .card-img-container {
            width: 100%;
            height: 250px; /* Set a fixed height */
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .card-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        footer {
      background-color: #497d81;
      color: white;
      padding: 20px;
      margin-top: 20px;
    }

    footer .social-icons a {
      color: white;
      margin: 0 10px;
      font-size: 20px;
      transition: color 0.3s ease;
    }

    footer .social-icons a:hover {
      color: #82a399;
    }

    /*login modal */
    .modal-content {
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(5px);
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .modal-footer p {
      text-align: center;
      width: 100%;
    }

    .modal-footer a {
      color: #007bff;
      text-decoration: none;
    }

    .modal-footer a:hover {
      text-decoration: underline;
    }
    </style>
</head>
<body>

      <!-- Navigation Bar -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Snugglepaws</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto"><li class="nav-item">
            <a class="nav-link" href="index" data-bs-toggle="modal" data-bs-target="#loginModal">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Watch Shorts</a></li>
          <li class="nav-item"><a class="nav-link" href="reportnow notlogin.php" >Report Animal</a></li>
          <li class="nav-item"><a class="nav-link" href="#" >Adopt Animal</a></li>
          <li class="nav-item"><a class="nav-link" href="bookingvet notlogin.php" >Book Appointment</a></li>
          <li class="nav-item"><a class="nav-link" href="productorder notlogin.php">Marketplace</a></li>

          <li class="nav-item">
            <button class="btn btn-outline-light ms-2" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container my-5">
        <div class="card p-4">
            <h2 class="text-center mb-4"><i class="fas fa-paw"></i> Adopt a Pet</h2>
            <form method="post" action="" enctype="multipart/form-data">
                <input type="hidden" name="reportID" value="<?= isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '' ?>">

                <div class="mb-3">
                    <label class="form-label">Your Name</label>
                            <input type="text" class="form-control" name="name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" name="mobile" required>
                </div>
                
            

                <button type="submit" class="btn btn-success w-100" name="saveDetails">Save Changes</button>
            </form>
        </div>
    </div>




      <div class="text-center">
      <p>&copy; 2024 Snugglepaws. All rights reserved. <a href="#" class="text-white">Terms of Service</a> | <a href="#" class="text-white">Privacy Policy</a></p>
    </div>
</body>
</html>