<?php
session_start();
if(!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID']) || !isset($_SESSION["UserName"]) ) {
  header('Location: SnugglepawsLogin.php');
}
$id = $_SESSION['userID'];
$name = $_SESSION['UserName'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Listing</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .filter-section { max-width: 250px; }

        .product-card { border: 1px ; border-color:green ; padding: 15px; margin-bottom: 15px; }

        .product-image { width: 100%; height: auto; }

        .discount { color: red; font-size: 0.9em; }

        .navbar { background-color: #497d81; position: fixed; top: 0; width: 100%; z-index: 1000; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); }

        .navbar-nav .nav-link { color: white; transition: color 0.3s ease; }

        .navbar-nav .nav-link:hover { color: #82a399; text-decoration: underline; }

        footer { background-color: #497d81; color: white; padding: 20px; margin-top: 20px; }

        footer .social-icons a { color: white; margin: 0 10px; font-size: 20px; transition: color 0.3s ease; }

        footer .social-icons a:hover { color: #82a399; }

    </style>
</head>
<body>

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
          <li class="nav-item"><a class="nav-link" href="bookingvet.php">Book Appointment</a></li>

          <li class="nav-item"><a class="nav-link" href="#">Marketplace</a></li>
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

    <br><br>
    <div class="container">
        <br><br>

        <div class="row">
            
            

            <!-- Product Section -->
            <div class="col-8">
                <br><br>

                <!-- products -->
                <div class="row">


<?php 
 // Variable to store the generated cards

    
        // Create connection with MySQL Server
        $con = mysqli_connect("localhost", "webuser", "1111");

        // Select database
        mysqli_select_db($con, "snugglepaws_db");

        // Perform SQL operationsTOP 5
        $sql = "SELECT * FROM product_tbl where stock>0 ";
        $result = mysqli_query($con, $sql);

        // Store results in card format
        while ($row = mysqli_fetch_array($result)) {
            $productid=$row[0];
            $name=$row[2];
            $description=$row[4];
            $price = $row[3];
            $image = $row[7];
            $imageUrl="photos/".$image;  // Replace this with dynamic image handling if needed

            echo  "<div class='col-md-6'>
                        <div class='product-card'>
                            <div class='row'>
                                <div class='col-sm-5'>
                    <img src='$imageUrl' class='product-image'>
                    </div>
                                <div class='col-sm-7'>
                        <form method='post' action='store productid.php'>
                            <table>
                            <tr>
                                <td><input type='text' name='sp' value='$name' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><input type='text' name='sp' value='$description' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><input type='text' class='discount' name='loc' value='$price' style='border: none;' disabled></td>
                                </tr> 
                            </table>
                                <input type='hidden' name='pid' value='$productid'>
                            
                        <button type='submit' class='btn btn-dark' name='cart'>Add to cart</button>
                           
                        </form>
                   </div>
            </div>
        </div>
    </div>";
        }

        // Disconnect from Server
        mysqli_close($con);

    
?>          



                </div>

            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container py-4 text-center text-md-start">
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
