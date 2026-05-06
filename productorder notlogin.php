<?php
ob_start();
session_start();

if(isset($_POST['btnLogin']))
{
      $uname=$_POST['username'];
      $pword=$_POST['password'];
      

      
      //create connection with MySQL Server
      $con=mysqli_connect("localhost","webuser","1111");
      //"localhost:3306"


      //select database
      mysqli_select_db($con,"snugglepaws_db");

      //perform SQL operations
      $sql="SELECT * FROM user_tbl WHERE UserName='$uname' and password='$pword'";
      $result=mysqli_query($con,$sql);

      if($row=mysqli_fetch_array($result))
      {
            
           
            $_SESSION['UserName']=$uname;
            $_SESSION['password']=$pword;
            $_SESSION['lat']=time();
            $_SESSION['isloggedin']=true;
            //redirect to home.php
            header("Location:ProductOrder.php");    
      }
      else
      {
            echo "Incorect login info... Try again";
      }


      //Disconnect from Srever
      mysqli_close($con);

}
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
          <li class="nav-item"><a class="nav-link" href="index.php" data-bs-toggle="modal" data-bs-target="#loginModal">Home</a></li>
          
          <li class="nav-item"><a class="nav-link" href="reportnow notlogin2.php" >Report Animal</a></li>
          <li class="nav-item"><a class="nav-link" href="adoptpet notlogin.php" >Adopt Animal</a></li>
          <li class="nav-item"><a class="nav-link" href="bookingvet notlogin.php" >Book Appointment</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Marketplace</a></li>

          <li class="nav-item">
            <button class="btn btn-outline-light ms-2" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Login Modal -->
  <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="loginModalLabel">Login</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form method="post" action="#">
            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100" name="btnLogin">Login</button>
          </form>
        </div>
        <div class="modal-footer">
          <p>Don't have an account? <a href="RegisterNow.php">Register Now</a></p>
        </div>
      </div>
    </div>
  </div>

    <br><br>
    <div class="container">
        <br><br>

        <div class="row">
            <!-- Filter Section -->
            <div class="col-sm-3">
                <div class="filter-section">
                    <h5>Discounts</h5>
                    <div>
                        <input class="form-check-input" type="checkbox" id="sale" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <label class="form-check-label" for="sale">Sale</label>
                    </div>
                    <h5 class="mt-4">Delivery Options & Services</h5>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="choice" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <label class="form-check-label" for="choice">Choice</label>
                    </div>
                    <div>
                        <input class="form-check-input" type="checkbox" id="free-shipping" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <label class="form-check-label" for="free-shipping">Free shipping</label>
                    </div>
                    <h5 class="mt-4">Price</h5>
                    <input type="text" class="form-control mb-2" placeholder="Min Price" data-bs-toggle="modal" data-bs-target="#loginModal">
                    <input type="text" class="form-control mb-2" placeholder="Max Price" data-bs-toggle="modal" data-bs-target="#loginModal">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">OK</button>
                </div>
            </div>

            <!-- Product Section -->
            <div class="col-md-9">
                <div>
                    <span>Sort by:</span>
                    <select class="form-select d-inline-block w-auto" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <option value="best-match">Best Match</option>
                        <option value="price-low-to-high">Price: Low to High</option>
                        <option value="price-high-to-low">Price: High to Low</option>
                    </select>
                </div><br><br>

                <!-- products -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="product-card">
                            <div class="row">
                                <div class="col-sm-5">
                                    <img src="1.jpg" class="product-image" alt="Dog food with toy">
                                </div>
                                <div class="col-sm-7">
                                    <h5>Dog food with toy</h5>
                                    <p class="text-muted">500+ sold</p>
                                    <p class="discount">LKR 1779</p>
                                    <p><span class="badge bg-warning text-dark">Choice</span> Free shipping</p>
                                    <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#loginModal">Add to cart</button>
                                    <button class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#loginModal">See preview</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="product-card">
                            <div class="row">
                                <div class="col-sm-5">
                                    <img src="2.jpg" class="product-image" alt="Cat food with toy">
                                </div>
                                <div class="col-sm-7">
                                    <h5>Cat food with toy</h5>
                                    <p class="text-muted">1000+ sold</p>
                                    <p class="discount">LKR 2500</p>
                                    <p><span class="badge bg-warning text-dark">Choice</span> Free shipping</p>
                                    <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#loginModal">Add to cart</button>
                                    <button class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#loginModal">See preview</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="product-card">
                            <div class="row">
                                <div class="col-sm-5">
                                    <img src="3.jpg" class="product-image" alt="Cat food with toy">
                                </div>
                                <div class="col-sm-7">
                                    <h5>Cat food with toy</h5>
                                    <p class="text-muted">1000+ sold</p>
                                    <p class="discount">LKR 2500</p>
                                    <p><span class="badge bg-warning text-dark">Choice</span> Free shipping</p>
                                    <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#loginModal">Add to cart</button>
                                    <button class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#loginModal">See preview</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="product-card">
                            <div class="row">
                                <div class="col-sm-5">
                                    <img src="4.jpg" class="product-image" alt="Cat food with toy">
                                </div>
                                <div class="col-sm-7">
                                    <h5>Cat food with toy</h5>
                                    <p class="text-muted">1000+ sold</p>
                                    <p class="discount">LKR 2500</p>
                                    <p><span class="badge bg-warning text-dark">Choice</span> Free shipping</p>
                                    <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#loginModal">Add to cart</button>
                                    <button class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#loginModal">See preview</button>
                                </div>
                            </div>
                        </div>
                    </div>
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