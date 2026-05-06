<?php
session_start();
if(!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID']) ) {
  header('Location: SnugglepawsLogin.php');
}
$id = $_SESSION['userID'];

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rescue Team - Reported Animals</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
      
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #212529;
        }
        .navbar-brand, .nav-link {
            color: #ffffff !important;
        }
        .animal-card {
            transition: transform 0.3s;
        }
        .animal-card:hover {
            transform: scale(1.03);
        }
        .animal-img {
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }
        .footer {
            background-color: #212529;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#"> Rescue Team</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="rescuedanimal.php">Rescued Animal</a></li>
                    <li class="nav-item"><a class="nav-link" href="adoption.php">Adoption</a></li>
                    <li class="nav-item"><a class="nav-link" href="rescueteamsetting.php">Settings</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="text-center py-5 bg-light">
        <h1 class="fw-bold">Reported Animals</h1>
        <p class="lead">Help us track and save animals in need.</p>
    </header>


    <!-- Search Bar -->
<div class="row mb-4">
    <div class="col-md-2"></div>
   <div class="col-md-6">
            <input  type="text" id="location" class="form-control" name="location" placeholder="Search by Location">
    </div>
        <div class="col-md-2">
            <button class="btn btn-primary" name="btnsearch" >Search</button>
    </div> 

</div>


    <!-- Reported Animals Section -->
    <div class="container my-5">
        <div class="row g-4">



<?php 
 if(isset($_POST['btnsearch']))
        {

            $id = $_SESSION['userID'];
              $loc=$_POST['location'];
              
    $output = ""; // Variable to store the generated cards

    
        // Create connection with MySQL Server
        $con = mysqli_connect("localhost", "webuser", "1111");

        // Select database
        mysqli_select_db($con, "snugglepaws_db");

        // Perform SQL operationsTOP 5
        $sql = "SELECT * FROM reportedanimal_tbl where location='$loc' and status='reported'";
        $result = mysqli_query($con, $sql);

        // Store results in card format
        while ($row = mysqli_fetch_array($result)) {
            $reportID=$row[0];
            $description=$row[3];
            $date = $row[2];
           $image = $row[5];
            $imageUrl="photos/".$image;// Replace this with dynamic image handling if needed

            $output .= "
            <div class='col-md-3 mb-4'>
                <div class='card'>
                    <img src='$imageUrl' class='card-img-top' alt='Vet Photo'>
                    <div class='card-body'>
                        <form method='post' action='update report animal.php'>
                            <table>
                                <tr>
                                    <td><strong>Description:</strong></td>
                                    <td><input type='text' name='sp' value='$description' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Location:</strong></td>
                                    <td><input type='text' name='loc' value='$date' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Contact:</strong></td>
                                    <td><input type='text' name='con' value='$location' style='border: none;' disabled></td>
                                </tr>

                            </table>
                            <div class='d-flex justify-content-between'>
                            
                        <input type='hidden' name='id' value='$reportID'>
                        <button class='btn btn-primary w-100 ' name='updatests'>Update Status</button>
                               
                            </div>
                        </form>
                        <form method='post' action='findLocation.html'><button class='btn btn-primary w-100 ' name='viewloc'>View Location</button></form>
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
        $sql = "SELECT * FROM reportedanimal_tbl where status='reported' ";
        $result = mysqli_query($con, $sql);

        // Store results in card format
        while ($row = mysqli_fetch_array($result)) {
            $reportID=$row['reportID'];
            $description=$row[3];
            $date = $row[2];
            $location = $row[4];
            $image = $row[5];
            $imageUrl="photos/".$image;  // Replace this with dynamic image handling if needed

            $output .= "
            <div class='col-md-6 col-lg-4'>
                <div class='card p-3 shadow-sm animal-card'>
                    <img src='$imageUrl' class='animal-img' alt='Animal'>
                    <div class='card-body'>
                        <form method='post' action='store reportID.php'>
                            <table>
                                <tr>
                                    <td><strong>Description:</strong></td>
                                    <td><input type='text' name='sp' value='$description' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Location:</strong></td>
                                    <td><input type='text' name='loc' value='$location' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Reported Date:</strong></td>
                                    <td><input type='text' name='con' value='$date' style='border: none;' disabled></td>
                                </tr> 
                            </table>
                            <div class='d-flex justify-content-between'>
                                <input type='hidden' name='id' value='$reportID'>
                            
                        <button class='btn btn-primary w-100 ' name='updatests'>Update Status</button><br>
                        
                            </div>
                        </form>
                        <form method='post' action='findLocation.html'><button class='btn btn-primary w-100 ' name='viewloc'>View Location</button></form>
                    </div>
                </div>
            </div>";
        }

        // Disconnect from Server
        mysqli_close($con);

    }
?>
<div class="row" name="reportedAnimal-list">
    <?php echo $output; ?>
</div>

        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-3 footer">
        <p>© 2025 Rescue Team | All Rights Reserved</p>
    </footer>

    <!-- JavaScript for update status -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Get all "Update Status" buttons
            document.querySelectorAll(".updatests").forEach(button => {
                button.addEventListener("click", function () {
                    // Get the parent card of the clicked button
                    let card = this.closest(".card");

                    // Extract animal details
                    let animalName = card.querySelector(".card-title").textContent;
                    let animalLocation = card.querySelector("p:nth-child(2)").textContent.replace("Location: ", "");

                    // Set modal values
                    document.getElementById("animalName").textContent = animalName;
                    document.getElementById("animalLocation").textContent = animalLocation;

                    // Show the modal
                    let myModal = new bootstrap.Modal(document.getElementById('updateStatusModal'));
                    myModal.show();
                });
            });

            // Handle saving the status
            document.getElementById("saveStatus").addEventListener("click", function () {
                let selectedStatus = document.getElementById("rescueStatus").value;
                alert("Rescue status updated to: " + selectedStatus);
            });
        });
    </script>


    <!-- JavaScript for search bar -->
    <script>
        function searchAnimals() {
            let input = document.getElementById("searchBox").value.toLowerCase();
            let cards = document.querySelectorAll(".animal-card-container");

            cards.forEach(card => {
                let location = card.querySelector(".animal-location").textContent.toLowerCase();
                if (location.includes(input)) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none"; 
                }
            });
        }
    </script>

</body>
</html>
