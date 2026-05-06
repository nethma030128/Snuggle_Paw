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
            header("Location:ReportNow.php");    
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

    footer { background-color: #497d81; color: white; padding: 20px; margin-top: 20px; }

    footer .social-icons a { color: white; margin: 0 10px; font-size: 20px; transition: color 0.3s ease; }

    footer .social-icons a:hover { color: #82a399; }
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
          <li class="nav-item"><a class="nav-link" href="index.php" data-bs-toggle="modal" data-bs-target="#loginModal">Home</a></li>
          
          <li class="nav-item"><a class="nav-link" href="#" >Report Animal</a></li>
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

  <!-- Report Animal Form -->
  <div class="container">
    <h2>Report Stray or Injured Animal</h2>
      <div class="mb-3">
        <label for="animalDescription" class="form-label">Animal Description</label>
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
        <button type="submit" class="btn btn-primary w-100" name="btnsubmit" data-bs-toggle="modal" data-bs-target="#loginModal">Submit Report</button>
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

