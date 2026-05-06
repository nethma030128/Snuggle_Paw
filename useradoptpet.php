<?php
session_start();
if(!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID']) || !isset($_SESSION['UserName']) ) {
  header('Location: SnugglepawsLogin.php');
}
$id = $_SESSION['userID'];
$name = $_SESSION['UserName'];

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
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="user after login home.php">Home</a></li>
          
          <li class="nav-item"><a class="nav-link" href="reportnow2.php?id=<?php echo $id; ?>">Report Animal</a>
</li>
<li class="nav-item"><a class="nav-link" href="#">Adopt Animal</a></li>
          <li class="nav-item"><a class="nav-link" href="bookingvet.php">Book Appointment</a></li>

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


    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1 class="display-4 fw-bold">Find Your Perfect Pet Companion</h1>
            <p class="lead">Browse through our adorable pets and give them a loving home!</p>
        </div>
    </section>


    <div class="container search-bar">
        <div class="row">
            <div class="col-lg-6 mx-auto">
                <form method="post" action="#"></form>
                <div class="input-group">
                    <input type="text" class="form-control" name="breed" placeholder="Search by breed">
                    <button class="btn btn-primary" name="btnsearch">Search</button>
                </div>
            </div>
        </div>
    </div>


<?php 
 if(isset($_POST['btnsearch']))
        {
            $id = $_SESSION['userID'];
              $breed=$_POST['breed'];
              
    $output = ""; // Variable to store the generated cards

    
        // Create connection with MySQL Server
        $con = mysqli_connect("localhost", "webuser", "1111");

        // Select database
        mysqli_select_db($con, "snugglepaws_db");

        // Perform SQL operationsTOP 5
        $sql = "SELECT * FROM reportedanimal_tbl where status='available' and breed='$breed'";
        $result = mysqli_query($con, $sql);

        // Store results in card format
        while ($row = mysqli_fetch_array($result)) {
            $id=$row[0];
            $breed = $row[1];
            $age = $row[6];
            $gender = $row[7];
            
            $image = $row[5];
            $imageUrl="photos/".$image; // Replace this with dynamic image handling if needed

            $output .= "
            <div class='col-md-3 mb-4'>
                <div class='card'>
                    <img src='$imageUrl' class='card-img-top' alt='Vet Photo'>
                    <div class='card-body'>
                        <form method='post' action='store adoptid.php'>
                            <table>
                                <tr>
                                    <td><strong>Breed:</strong></td>
                                    <td><input type='text' name='breed' value='$breed' style='border: none;'></td>
                                </tr>
                                <tr>
                                    <td><strong>Age:</strong></td>
                                    <td><input type='text' name='age' value='$age' style='border: none;' ></td>
                                </tr>
                                <tr>
                                    <td><strong>Gender:</strong></td>
                                    <td><input type='text' name='gender' value='$gender' style='border: none;' ></td>
                                </tr>

                            </table>
                            <div class='d-flex justify-content-between'>
                            
                        <input type='hidden' name='id' value='$id'>
                        <button type='submit' name='btnadopt' class='btn btn-success'>Adopt</button>
                               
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
        $sql = "SELECT * FROM reportedanimal_tbl where status='available' ";
        $result = mysqli_query($con, $sql);

        // Store results in card format
        while ($row = mysqli_fetch_array($result)) {
            $id=$row[0];
            $breed = $row[1];
            $age = $row[6];
            $gender = $row[7];
            
            $image = $row[5];
            $imageUrl="photos/".$image; // Replace this with dynamic image handling if needed

            $output .= "
            <div class='col-md-3 mb-4'>
                <div class='card'>
                    <img src='$imageUrl' class='card-img-top' alt='Vet Photo'>
                    <div class='card-body'>
                        <form method='post' action='store adoptid.php'>
                            <table>
                                <tr>
                                    <td><strong>Breed:</strong></td>
                                    <td><input type='text' name='breed' value='$breed' style='border: none;' ></td>
                                </tr>
                                <tr>
                                    <td><strong>Age:</strong></td>
                                    <td><input type='text' name='age' value='$age' style='border: none;' ></td>
                                </tr>
                                <tr>
                                    <td><strong>Gender:</strong></td>
                                    <td><input type='text' name='gender' value='$gender' style='border: none;' ></td>
                                </tr>

                            </table>
                            <div class='d-flex justify-content-between'>
                            
                        <input type='hidden' name='id' value='$id'>
                        <button type='submit' name='btnadopt' class='btn btn-success'>Adopt</button>
                               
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

    

    <div class="modal fade" id="adoptModal" tabindex="-1" aria-labelledby="adoptModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="adoptModalLabel">Adopt a Pet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Why do you want to adopt?</label>
                            <textarea class="form-control" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Submit Application</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Footer -->
<footer>
  <div class="container py-4 text-center text-md-start">
    <div class="row">

      <div class="col-sm-4 ">
        <h5 >RESOURCES</h5>
        <ul class="list-unstyled">
          <li><a href="#" class="text-white">FAQs</a></li>
          <li><a href="#" class="text-white">Partnerships</a></li>
          <li><a href="#" class="text-white">News Center</a></li>
          <li><a href="#" class="text-white">Put Snugglepaws On Your Site</a></li>
          <li><a href="#" class="text-white">Contact Us</a></li>
        </ul>
      </div>

      <div class="col-sm-4 ">
        <h5>ADOPT OR GET INVOLVED</h5>
        <ul class="list-unstyled">
          <li><a href="#" class="text-white">All About Adoption</a></li>
          <li><a href="#" class="text-white">Adopting Pets</a></li>
          <li><a href="#" class="text-white">Animal Shelters & Rescues</a></li>
          <li><a href="#" class="text-white">Other Types of Pets</a></li>
        </ul>
      </div>

      <div class="col-sm-4 ">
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

    <hr >

    <div class="text-center">
      <p>&copy; 2024 Snugglepaws. All rights reserved. <a href="#" class="text-white">Terms of Service</a> | <a href="#" class="text-white">Privacy Policy</a></p>
    </div>
</body>
</html>
