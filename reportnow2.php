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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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

    .container {
      max-width: 90%;
      background: rgba(255, 255, 255, 0.85);
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
      backdrop-filter: blur(8px);
    }

    .map-container {
      height: 400px;
      border-radius: 15px;
      overflow: hidden;
      margin-top: 20px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .location-group {
      display: flex;
      gap: 10px;
      margin-bottom: 15px;
    }

    #location {
      flex: 1;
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
    <div class="row">
      <div class="col-md-6">
        <form action="#" method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label for="animalDescription" class="form-label">Animal Description</label>
            <textarea class="form-control" id="animalDescription" name="animalDescription" rows="3" required></textarea>
          </div>

          <div class="location-group">
            <input type="text" class="form-control" id="location" name="location" placeholder="Click button to get location">
            <button type="button" class="btn btn-primary" id="getLocation">Get Location</button>
          </div>

          <div class="mb-3">
            <label for="animalPhotos" class="form-label">Upload Animal Photos (max 4)</label>
            <input class="form-control" type="file" id="animalPhotos" name="animalPhotos" accept="image/*" multiple>
            <div class="photo-preview" id="photoPreview"></div>
          </div>

          <div class="mb-3">
            <label for="additionalNotes" class="form-label">Additional Notes</label>
            <textarea class="form-control" id="additionalNotes" name="additionalNotes" rows="3"></textarea>
          </div>

          <div class="text-center">
            <button type="submit" class="btn btn-primary w-100" name="btnsubmit" data-bs-toggle="modal" data-bs-target="#loginModal">Submit Report</button>
          </div>
        </form>
      </div>

      <div class="col-md-6">
        <div class="map-container" id="map"></div>
      </div>
    </div>
  </div>

  <!-- Login Modal (unchanged) -->
  <div class="modal fade" id="loginModal" tabindex="-1">
    <!-- Modal content remains exactly the same -->
  </div>

  <script>
    let map;
    let geocoder;
    let marker;

    function initMap(lat = 7.8731, lng = 80.7718) { 
        // Default location: San Francisco, CA
        map = new google.maps.Map(document.getElementById("map"), {
            center: { lat, lng },
            zoom: 15,
            mapTypeId: "roadmap"
        });

        marker = new google.maps.Marker({
            position: { lat, lng },
            map: map,
            animation: google.maps.Animation.DROP,
            title: "Your Location"
        });

        geocoder = new google.maps.Geocoder();
        geocodeLatLng(lat, lng);
    }

    function geocodeLatLng(lat, lng) {
        geocoder.geocode({ location: { lat, lng } }, (results, status) => {
            if (status === "OK" && results[0]) {
                document.getElementById("location").value = results[0].formatted_address;
            } else {
                document.getElementById("location").value = `Lat: ${lat}, Lng: ${lng}`;
            }
        });
    }

    document.getElementById("getLocation").addEventListener("click", function () {
        if (!navigator.geolocation) {
            alert("Geolocation is not supported by your browser.");
            return;
        }

        navigator.geolocation.getCurrentPosition(
            (position) => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                document.getElementById("location").value = `Lat: ${lat.toFixed(7)}, Lng: ${lng.toFixed(7)}`;

                if (!map) {
                    initMap(lat, lng);
                } else {
                    map.setCenter({ lat, lng });
                    marker.setPosition({ lat, lng });
                    geocodeLatLng(lat, lng);
                }
            },
            (error) => {
                alert(`ERROR: ${error.message}`);
                console.error("Geolocation error:", error);
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    });

    // Load Google Maps API dynamically with error handling
    function loadGoogleMapsAPI() {
        if (window.google && window.google.maps) {
            initMap();
        } else {
            const script = document.createElement("script");
            script.src = "https://maps.googleapis.com/maps/api/js?key=AIzaSyC_M7r-a1Uw6xam5-nA6L94X7ePpvD49cs&callback=initMap";
            script.defer = true;
            script.async = true;
            script.onerror = () => alert("Failed to load Google Maps API.");
            document.head.appendChild(script);
        }
    }

    loadGoogleMapsAPI();
</script>

<script type="text/javascript">
    // Original Photo Upload Script
    const animalPhotosInput = document.getElementById('animalPhotos');
    const photoPreview = document.getElementById('photoPreview');
    let uploadedFiles = [];

    animalPhotosInput.addEventListener('change', function(event) {
      const files = Array.from(event.target.files);
      files.forEach((file) => {
        if (uploadedFiles.length < 4 && !uploadedFiles.includes(file)) {
          const reader = new FileReader();
          reader.onload = function(e) {
            uploadedFiles.push(file);
            const imgContainer = document.createElement('div');
            imgContainer.style.position = 'relative';
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.maxWidth = '100px';
            const removePhoto = document.createElement('div');
            removePhoto.classList.add('remove-photo');
            removePhoto.innerHTML = 'Remove <i class="bi bi-x-circle"></i>';
            removePhoto.addEventListener('click', () => {
              imgContainer.remove();
              uploadedFiles = uploadedFiles.filter(f => f !== file);
              animalPhotosInput.value = "";
            });
            imgContainer.append(img, removePhoto);
            photoPreview.appendChild(imgContainer);
          };
          reader.readAsDataURL(file);
        }
      });
    });
  </script>

  <!-- Footer remains unchanged -->
</body>
</html>