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
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  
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
          <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
          
          <li class="nav-item"><a class="nav-link" href="reportnow2.php?id=<?php echo $id; ?>">Report Animal</a>
</li>
<li class="nav-item"><a class="nav-link" href="useradoptpet.php">Adopt Animal</a></li>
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
      <h1>Help Us Rescue and</h1>
      <h1>Rehome Pets</h1>
      <p>Find your next best friend or help us save lives by fostering and rescuing.</p>
      <a href="ReportNow.php" class="btn btn-primary">Rescue Now</a>
    </div>
  </section>

  <!-- Cards Section -->
  <div class="container my-5">
    <div class="row">
      <div class="col-md-3">
        <div class="card">
          <img class="card-image" src="vet.jpg" alt="Card Image">
          <div class="card-title">Book Vet Appoinment</div>
          <div class="card-content">
            <p class="card-description">Schedule vet appointments and manage your pet's health.</p>
          </div>
          <a href="bookingvet.php" class="btn btn-primary">Book Now</a>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card">
          <img class="card-image" src="shop.jpg" alt="Card Image">
          <div class="card-title">Shop Pet Products</div>
          <div class="card-content">
            <p class="card-description">Browse and purchase the best products for your pets.</p>
          </div>
            <a href="ProductOrder.html" class="btn btn-primary">Shop Now</a>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card">
          <img class="card-image" src="breading.jpg" alt="Card Image">
          <div class="card-title">Watch Pets for Breeding</div>
          <div class="card-content">
            <p class="card-description">View available pets for breeding and find a match for your pet.</p>
          </div>
          <a href="#" class="btn btn-primary">View Pets</a>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card">
          <img class="card-image" src="adopt.jpg" alt="Card Image">
          <div class="card-title">Pets For Adoption</div>
          <div class="card-content">
            <p class="card-description">View available pets for adoption.</p>
          </div>
          <a href="#" class="btn btn-primary">Adopt Pets</a>
        </div>
      </div>
    </div>
  </div>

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
