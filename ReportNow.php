<?php
session_start();
if(!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID']) ) {
  header('Location: SnugglepawsLogin.php');
}
$id = $_SESSION['userID'];


if (isset($_POST['btnsubmit'])) 
{
  
    // Accept form data
    $description= $_POST['animalDescription'];
    $location = $_POST['location'];
    //$photo = $_POST['animalPhotos'];
    $notes= $_POST['additionalNotes'];
    $reportdate =date("Y.m.d");
    $sts ='reported';
 
    $fileName = basename($_FILES["animalPhotos"]["name"]);

    

   
    // Create a connection
    $con = mysqli_connect("localhost", "webuser", "1111");

    //select DB
    mysqli_select_db($con,"snugglepaws_db");

    //SQL Operation
    
      $sql = "INSERT INTO reportedanimal_tbl(userID,description,location,reportDate,image,status) VALUES('$id','$description', '$location',  '$reportdate','$fileName','$sts')";
      $ret=mysqli_query($con,$sql);
      echo "<script>alert('report submitted successful');</script>";

    if ($ret == 1) 
    {
      $spath = "photos/".$_FILES["animalPhotos"]["name"];
      move_uploaded_file($_FILES["animalPhotos"]["tmp_name"], $spath);

    }
    else
    {
      echo "Error uploading file.";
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

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <title>Report Animal - Snugglepaws</title>

  <style>
    body {
      background-color: #001F3F;
      padding-top: 70px;
      font-family: 'Arial', sans-serif;
    }

    .navbar {
      background-color: #497d81; 
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
    }

    .navbar-nav .nav-link {
      color: white;
      font-weight: 500;
      transition: color 0.3s;
    }

    .navbar-nav .nav-link:hover {
      color: #82a399; 
    }

    .container {
      max-width: 80%;
      background: rgba(255, 255, 255, 0.85);
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
      backdrop-filter: blur(8px);
    }

    h2 {
      color: #497d81;
      font-weight: 700;
      text-align: center;
      margin-bottom: 20px;
    }

    .form-label {
      color: #497d81;
      font-weight: 600;
    }

    .form-control {
      border-radius: 8px;
    }

    .btn-primary {
      background-color: #497d81;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      transition: background-color 0.3s;
    }

    .btn-primary:hover {
      background-color: #366a6e;
    }

    .photo-preview {
      margin-top: 10px;
      display: flex;
      flex-wrap: wrap; 
      gap: 10px;
    }

    .photo-preview img {
      max-width: 100px;
      max-height: 100px;
      height: auto;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .remove-photo {
      color: #ff5252;
      cursor: pointer;
      display: flex;
      align-items: center;
      font-size: 14px;
      margin-top: 5px;
      transition: color 0.3s;
    }

    .remove-photo:hover {
      color: #d32f2f;
    }

    footer {
      background-color: #497d81;
      color: white;
      padding: 15px;
      margin-top: 10px;
      text-align: center;
    }

    footer .social-icons a {
      color: white;
      margin: 0 10px;
      font-size: 20px;
      transition: color 0.3s;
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
          
          <li class="nav-item"><a class="nav-link" href="#">Report Animal</a>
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

  <!-- Report Animal Form -->
  <div class="container">
    <h2>Report Stray or Injured Animal</h2>
    <form action="#" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="animalDescription" class="form-label"> Animal Description </label>
        <textarea class="form-control" id="animalDescription" name="animalDescription" rows="3" placeholder="Describe the animal (e.g., dog, injured leg, color)" required></textarea>
      </div>
      <div class="mb-3">
        <label for="location" class="form-label">Location</label>
        <input type="text" class="form-control" id="location" name="location" placeholder="Fetching your location...">
      </div>
      <div class="mb-3">
        <label for="animalPhotos" class="form-label">Upload Animal Photos (max 4)</label>
        <input class="form-control" type="file" id="animalPhotos" name="animalPhotos" accept="image/*" multiple>
        <div class="photo-preview" id="photoPreview"></div>
      </div>
      <div class="mb-3"> 
        <label for="additionalNotes" class="form-label">Additional Notes</label>
        <textarea class="form-control" id="additionalNotes" name="additionalNotes" rows="3" placeholder="Provide any additional details (optional)"></textarea>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-primary w-100" name="btnsubmit">Submit Report</button>
      </div>
    </form>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
          const latitude = position.coords.latitude;
          const longitude = position.coords.longitude;
          document.getElementById('location').value = Lat: ${latitude}, Long: ${longitude};
        }, function() {
          alert('Unable to retrieve your location. Please enter it manually.');
        });
      } else {
        alert('Geolocation is not supported by this browser.');
      }
    });

    const animalPhotosInput = document.getElementById('animalPhotos');
    const photoPreview = document.getElementById('photoPreview');
    let uploadedFiles = [];

    animalPhotosInput.addEventListener('change', function(event) {
      const files = Array.from(event.target.files);
      files.forEach((file) => {
        if (uploadedFiles.length < 4) {
          const reader = new FileReader();
          reader.onload = function(e) {
            uploadedFiles.push(file);
            const imgContainer = document.createElement('div');
            imgContainer.style.position = 'relative';
            const img = document.createElement('img');
            img.src = e.target.result;
            const removePhoto = document.createElement('div'); 
            removePhoto.classList.add('remove-photo');
            removePhoto.innerHTML = 'Remove <i class="bi bi-x-circle"></i>';
            removePhoto.addEventListener('click', function() {
              imgContainer.remove();
              uploadedFiles.splice(uploadedFiles.indexOf(file), 1);
              if (uploadedFiles.length === 0) {
                animalPhotosInput.value = '';
              }
            });
            imgContainer.appendChild(img);
            imgContainer.appendChild(removePhoto);
            photoPreview.appendChild(imgContainer);
          };
          reader.readAsDataURL(file);
        }
      });
    });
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