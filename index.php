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
            $_SESSION['name']=$row['name'];
            $_SESSION['role'] = $row['role']; 
            $_SESSION['userID'] = $row['userID']; 
            $_SESSION['UserName']=$uname;
            $_SESSION['password']=$pword;
            $_SESSION['lat']=time();
             $_SESSION['isloggedin']=true;
            //redirect to home.php
            header("Location: home.php");    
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
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">h
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <title>User Home - Snugglepaws</title>

  <style>
    body {
      background-color: #001F3F;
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

    .dropdown-toggle::after {
      margin-left: 10px;
    }

    .hero {
      background-image: url('Banner.jpg');
      background-size: cover;
      background-position: center;
      height: 70vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
    }

    .hero h1 {
      font-size: 4rem;
      font-weight: bold;
      margin-bottom: 20px; 
    }

    .hero p {
      font-size: 1.2rem;
      margin-bottom: 30px;
    }

    .hero .btn {
      padding: 15px 30px;
      font-size: 1.2rem;
      border-radius: 50px;
      transition: background-color 0.3s ease;
    }

    .hero .btn:hover {
      background-color: #3c5b5f;
    }

    .card {
      border-radius: 20px;
      overflow: hidden;
      background-color: #fff;
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      text-align: center;
      position: relative;
    }

    .card:hover {
      transform: scale(1.05);
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
    }

    .card-image {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .card-title {
      font-size: 1.4em;
      font-weight: bold;
      color: #333;
      padding: 5px 0;
      background-color: #fff;
    }

    .card-content {
      opacity: 0;
      max-height: 0;
      overflow: hidden;
      transition: opacity 0.3s ease, max-height 0.3s ease;
    }

    .card:hover .card-content {
      opacity: 1;
      max-height: 80px; /* Allow the content to be fully visible on hover */
    }

    .card-description {
      font-size: 1em;
      color: #555;
      line-height: 1;
    }

    .card-button {
      padding: 12px 10px;
      font-size: 1em;
      font-weight: bold;
      color: #fff;
      background-color: #FF4081;
      border-radius: 0px;
      text-decoration: none;
      text-align: center;
      margin: 20px 0;
      transition: background-color 0.3s ease, transform 0.5s ease;
      min-width: 10px;
    }

    .card-button:hover {
      background-color: #E91E63;
      transform: scale(1.05);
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
    /* Cookie banner styling */
    #cookie-banner {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background-color: #000;
        color: white;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
        z-index: 1000;
    }
    #cookie-banner-content {
        max-width: 70%;
    }
    .cookie-buttons {
        display: flex;
        gap: 10px;
    }
    .cookie-button {
        padding: 10px 20px;
        border: none;
        color: #000;
        font-weight: bold;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    .accept-btn {
        background-color: #00ff00; /* Green button */
    }
    .reject-btn {
        background-color: #ffffff; /* White button */
    }
    .purposes-btn {
        background-color: #d9d9d9; /* Grey button */
    }
    .cookie-button:hover {
        opacity: 0.8;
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
          <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Home</a></li>
          
          <li class="nav-item"><a class="nav-link" href="reportnow notlogin2.php" >Report Animal</a></li>
          <li class="nav-item"><a class="nav-link" href="adoptpet notlogin.php" >Adopt Animal</a></li>
          <li class="nav-item"><a class="nav-link" href="bookingvet notlogin.php" >Book Appointment</a></li>
          <li class="nav-item"><a class="nav-link" href="productorder notlogin.php">Marketplace</a></li>

          <li class="nav-item">
            <button class="btn btn-outline-light ms-2" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
 <section class="hero">
    <div class="container">
      <h1>Help Us Rescue and</h1>
      <h1>Rehome Pets</h1>
      <p>Find your next best friend or help us save lives by fostering and rescuing.</p>
      <a class="btn btn-primary" href="reportnow notlogin.php">Rescue Now</a>
    </div>
</section>


  <!-- Cards Section -->
  <div class="container my-5">
    <div class="row">
      <div class="col-sm-3">
        <div class="card">
          <img class="card-image" src="vet.jpg" alt="Card Image">
          <div class="card-title">Book Vet Appointment</div>
          <div class="card-content">
            <p class="card-description">Schedule vet appointments and manage your pet's health.</p>
          </div>
          <a class="btn btn-primary" name="btnbook" href="bookingvet notlogin.php">Book Now</a>
        </div>
      </div>

      <div class="col-sm-3">
        <div class="card">
          <img class="card-image" src="shop.jpg" alt="Card Image">
          <div class="card-title">Shop Pet Products</div>
          <div class="card-content">
            <p class="card-description">Browse and purchase the best products for your pets.</p>
          </div>
          <a class="btn btn-primary" name="" href="productorder notlogin.php">Shop Now</a>
        </div>
      </div>

      <div class="col-sm-3">
        <div class="card">
          <img class="card-image" src="breading.jpg" alt="Card Image">
          <div class="card-title">Watch Pets for Breeding</div>
          <div class="card-content">
            <p class="card-description">View available pets for breeding and find a match for your pet.</p>
          </div>
          <a class="btn btn-primary" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Find a Match</a>
        </div>
      </div>

      <div class="col-sm-3">
        <div class="card">
          <img class="card-image" src="adopt.jpg" alt="Card Image">
          <div class="card-title">Adopt a Pet</div>
          <div class="card-content">
            <p class="card-description">Give a pet a new loving home by adopting today.</p>
          </div>
          <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">Adopt Now</a>
        </div>
      </div>
    </div>
  </div>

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

  <!-- Cookie Consent Banner -->
<div id="cookie-banner">
    <div id="cookie-banner-content">
        <p><strong>Cookie Accept</strong><br>
        Selecting "I Accept" enables tracking technologies, while selecting "Reject All" will disable them. For more details, refer to our 
        <a href="#" style="color: #00ff00; text-decoration: underline;">Privacy Policy</a>.</p>
    </div>
    <div class="cookie-buttons">
        <button class="cookie-button accept-btn" onclick="acceptCookies()">I Accept</button>
        <button class="cookie-button reject-btn" onclick="rejectCookies()">Reject</button>
    </div>
</div>

<script>
    function acceptCookies() {
        document.getElementById("cookie-banner").style.display = "none";

    }

    function rejectCookies() {
        document.getElementById("cookie-banner").style.display = "none";

    }
</script>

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
  </div>
</footer>
</body>
</html>
