<?php
session_start();
if (!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID']) || !isset($_SESSION["UserName"])) {
    header('Location: SnugglepawsLogin.php');
    exit();  // Prevent further execution
}
$id = $_SESSION['userID'];
$name = htmlspecialchars($_SESSION['UserName'], ENT_QUOTES, 'UTF-8'); // Secure input

if (isset($_POST['btnBook']) && isset($_POST['doc_id']) && isset($_POST['doc'])) {  
    // Sanitize inputs
    $docid = htmlspecialchars($_POST['doc_id'], ENT_QUOTES, 'UTF-8');
    $doc = htmlspecialchars($_POST['doc'], ENT_QUOTES, 'UTF-8');
    
    $appoint_date = date("Y-m-d"); // SQL DATE format
    $appoint_time = date("H:i:s"); // SQL TIME format

    // Establish database connection
    $con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");
    if (!$con) {
        die("<script>alert('Database connection failed: " . mysqli_connect_error() . "');</script>");
    }

    // Use prepared statement to prevent SQL injection
    $sql = "INSERT INTO appointment_tbl (appointdate, appointtime, status, userID, docID, username, docname) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($con, $sql);
    if ($stmt) {
        $status = 'payed'; // Define status value
        mysqli_stmt_bind_param($stmt, "sssisss", $appoint_date, $appoint_time, $status, $id, $docid, $name, $doc);

        if (mysqli_stmt_execute($stmt)) {
            
            header('Location: BookingPayment.html');
            exit();  // Stop further execution after redirect
        } else {
            echo "<script>alert('Booking failed: " . mysqli_stmt_error($stmt) . "');</script>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Database error: " . mysqli_error($con) . "');</script>";
    }

    mysqli_close($con);
}
?>







<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Available Veterinarians - Snugglepaws</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { font-family: Arial, sans-serif; background-color: #001F3F;
        }
        .card {
            transition: transform 0.3s;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .card:hover {
            transform: scale(1.05);
        }
        .card img {
            height: 200px;
            object-fit: cover;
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
        .dropdown-toggle::after {
            margin-left: 10px;
        }
        table {
        width: 100%;
        border-collapse: collapse;
        }
        th {
            background-color: #4CAF50; /* Green header */
            color: white;
        }
        tr {
            background-color: #ffff; /* Light gray for even rows */
        }
        button {
            background-color: #28a745; /* Green background */
            color: white; /* White text */
            border: none; /* Remove default border */
            padding: 10px 15px; /* Add padding */
            cursor: pointer; /* Change cursor on hover */
            transition: background-color 0.3s; /* Smooth transition */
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
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="user after login home.php">Home</a></li>
          
          <li class="nav-item"><a class="nav-link" href="reportnow2.php?id=<?php echo $id; ?>">Report Animal</a>
</li>
<li class="nav-item"><a class="nav-link" href="useradoptpet.php">Adopt Animal</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Book Appointment</a></li>

          <li class="nav-item"><a class="nav-link" href="ProductOrder.php">Marketplace</a></li>
          <li class="nav-item"><a class="nav-link" href="booking history.php">Your Appointments</a></li>

          <!-- Account Dropdown -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-circle"></i> Account
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="#">Profile</a></li>
              <li><a class="dropdown-item" href="#">Settings</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

<!-- Main Content -->
<div class="container my-5">
<br><br>
    <h1 style="color: white;" class="text-center mb-4">Available Veterinarians</h1>

    <!-- Search and Filter Section with Location -->
    <form method="post" action="#">
    <div class="row mb-4">
        <div class="col-md-6">
            <input type="text" id="location" class="form-control" name="location" placeholder="Search by Location">
        </div>
        <div class="col-md-4">
            <select id="filter" class="form-select" name="special">
                <option value="">Filter by Specialty</option>
                <option value="General">General</option>
                <option value="Surgery">Surgery</option>
                <option value="Emergency">Emergency</option>
            </select> 
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary" name="btnsearch" >Search</button>
        </div>  
    </div>
    </form>
    <br>
<?php 
 if(isset($_POST['btnsearch']))
        {
            $id = $_SESSION['userID'];
              $loc=$_POST['location'];
              $sp=$_POST['special'];
    $output = ""; // Variable to store the generated cards

    
        // Create connection with MySQL Server
        $con = mysqli_connect("localhost", "webuser", "1111");

        // Select database
        mysqli_select_db($con, "snugglepaws_db");

        // Perform SQL operationsTOP 5
        $sql = "SELECT * FROM user_tbl where role='vet' and speciallity='$sp'";
        $result = mysqli_query($con, $sql);

        // Store results in card format
        while ($row = mysqli_fetch_array($result)) {
            $docID=$row[0];
            $doctorName = $row[2];
            $specialty = $row[8];
            $location = $row[5];
            $contact = $row[3];
            $image = $row[9];
            $imageUrl="photos/".$image; // Replace this with dynamic image handling if needed

            $output .= "
            <div class='col-md-3 mb-4'>
                <div class='card'>
                    <img src='$imageUrl' class='card-img-top' alt='Vet Photo'>
                    <div class='card-body'>
                        <form method='post' action='#'>
                            <input type='text' name='doc' value='$doctorName' style='border: none;' >
                            <table>
                                <tr>
                                    <td><strong>Specialty:</strong></td>
                                    <td><input type='text' name='sp' value='$specialty' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Location:</strong></td>
                                    <td><input type='text' name='loc' value='$location' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Contact:</strong></td>
                                    <td><input type='text' name='con' value='$contact' style='border: none;' disabled></td>
                                </tr>

                            </table>
                            <div class='d-flex justify-content-between'>
                            
                        <input type='hidden' name='doc_id' value='$docID'>
                        <button type='submit' name='btnBook' class='btn btn-primary'>Book</button>
                               
                            </div>
                        </form>
                    </div>
                </div>
            </div>";
        }

        // Disconnect from Server
        mysqli_close($con);
    }
    else{
        $output = ""; // Variable to store the generated cards

    
        // Create connection with MySQL Server
        $con = mysqli_connect("localhost", "webuser", "1111");

        // Select database
        mysqli_select_db($con, "snugglepaws_db");

        // Perform SQL operationsTOP 5
        $sql = "SELECT * FROM user_tbl where role='vet' ";
        $result = mysqli_query($con, $sql);

        // Store results in card format
        while ($row = mysqli_fetch_array($result)) {
            $docID=$row[0];
            $doctorName = $row[2];
            $specialty = $row[8];
            $location = $row[5];
            $contact = $row[3];
            $image = $row[9];
            $imageUrl="photos/".$image;  // Replace this with dynamic image handling if needed

            $output .= "
            <div class='col-md-3 mb-4'>
                <div class='card'>
                    <img src='$imageUrl' class='card-img-top' alt='Vet Photo'>
                    <div class='card-body'>
                        <form method='post' action='#'>
                            <input type='text' name='doc' value='$doctorName' style='border: none;' >
                            <table>
                                <tr>
                                    <td><strong>Specialty:</strong></td>
                                    <td><input type='text' name='sp' value='$specialty' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Location:</strong></td>
                                    <td><input type='text' name='loc' value='$location' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Contact:</strong></td>
                                    <td><input type='text' name='con' value='$contact' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Reviews:</strong> </td>
                                    <td><p class='card-text'>★★★★☆</p></td>
                                </tr> 
                            </table>
                            <div class='d-flex justify-content-between'>
                                <input type='hidden' name='doc_id' value='$docID'>
                        <button type='submit'  name='btnBook' class='btn btn-primary'>Book</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>";
        }

        // Disconnect from Server
        mysqli_close($con);

    }
?>
<div class="row" name="vet-list">
    <?php echo $output; ?>
</div>

<!-- JavaScript for Booking and Messaging -->
<script>
    function bookVet(name) {
        alert("Booking appointment with " + name);
    }

    function messageVet(name) {
        alert("Messaging " + name);
    }
</script>









  <!-- Footer -->
    <footer>
        <div class=" py-4 text-center text-md-start">
            <div class="row">
                <div class="col-sm-4">
                    <h5>RESOURCES</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white">FAQs</a></li>
                        <li><a href="#" class="text-white">Partnerships</a></li>
                        <li><a href="#" class="text-white">News Center</a></li>
                        <li><a href="#" class="text-white">Put Snugglepaws On Your Site</a></li>
                        <li><a href="#" class="text-white">Contact Us</a></li>
                    </ul>
                </div>

                <div class="col-sm-4">
                    <h5>ADOPT OR GET INVOLVED</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white">All About Adoption</a></li>
                        <li><a href="#" class="text-white">Adopting Pets</a></li>
                        <li><a href="#" class="text-white">Animal Shelters & Rescues</a></li>
                        <li><a href="#" class="text-white">Other Types of Pets</a></li>
                    </ul>
                </div>

                <div class="col-sm-4">
                    <h5>ABOUT DOGS & PUPPIES</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white">Dog Adoption</a></li>
                        <li><a href="#" class="text-white">Dog Breeds</a></li>
                        <li><a href="#" class="text-white">Feeding Your Dog</a></li>
                        <li><a href="#" class="text-white">Dog Health & Wellness</a></li>
                        <li><a href="#" class="text-white">Dog Training</a></li>
                    </ul>
                </div>
            </div>

            <hr>

            <div class="text-center">
                <p>&copy; 2024 Snugglepaws. All rights reserved. <a href="#" class="text-white">Terms of Use</a> | <a href="#" class="text-white">Privacy Policy</a></p>
                <div class="social-icons">
                    <a href="#" class="me-2"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="me-2"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-twitter"></i></a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
