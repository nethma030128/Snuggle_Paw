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
    <title>Rescue Team - Rescued Animals</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f7fc;
        }
        .navbar {
            background-color: #212529;
        }
        .navbar-brand, .nav-link {
            color: #ffffff !important;
        }
        .animal-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border-radius: 15px;
            overflow: hidden;
        }
        .animal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
        }
        .animal-img {
            height: 250px;
            object-fit: cover;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }
        .small-img-preview {
            width: 150px;
            height: auto;
            display: block;
            margin: 10px auto;
            border-radius: 10px;
            object-fit: cover;
        }
        .footer {
            background-color: #212529;
            color: white;
        }
        .status-badge {
            font-size: 0.9rem;
            padding: 6px 12px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">Rescue Team</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="rescueteam.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Rescued Animal</a></li>
                    <li class="nav-item"><a class="nav-link" href="adoption.php">Adoption</a></li>
                    <li class="nav-item"><a class="nav-link" href="rescueteamsetting.php">Settings</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="text-center py-5 bg-light">
        <h1 class="fw-bold">Rescued Animals</h1>
    </header>



<?php 
 // Variable to store the generated cards

    
        // Create connection with MySQL Server
        $con = mysqli_connect("localhost", "webuser", "1111");

        // Select database
        mysqli_select_db($con, "snugglepaws_db");

        // Perform SQL operationsTOP 5
        $sql = "SELECT * FROM reportedanimal_tbl where status='rescued'";
        $result = mysqli_query($con, $sql);

        // Store results in card format
        while ($row = mysqli_fetch_array($result)) {
            $reportID=$row['reportID'];
            $description=$row[3];
            $date = $row[2];
            $image = $row[5];
            $imageUrl="photos/".$image;  // Replace this with dynamic image handling if needed

            echo  "
    <div class='container my-5'>
        <div class='row g-4'>
            <div class=col-md-4 col-lg-4 animal-card-container'>
                <div class='card shadow-sm animal-card'>
                    <img src='$imageUrl' class='animal-img animal-photo' alt='Dog'>
                    <div class='card-body text-center'>
                        <form method='post' action='store rescueID.php'>
                            <table>
                                <tr>
                                    <td><strong>Description:</strong></td>
                                    <td><input type='text' name='sp' value='$description' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Date:</strong></td>
                                    <td><input type='text' name='loc' value='$date' style='border: none;' disabled></td>
                                </tr> 
                            </table>
                            <div class='d-flex justify-content-between'>
                                <input type='hidden' name='id' value='$reportID'>
                            
                        <button class='btn btn-primary w-100 ' name='updatests'>Update Status</button>
                            </div>
                        </form>
                   </div>
            </div>
        </div>
    </div>";
        }

        // Disconnect from Server
        mysqli_close($con);

    
?>




    <!-- Update Details Modal -->
    <div class="modal fade" id="updateDetailsModal" tabindex="-1" aria-labelledby="updateDetailsLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Animal Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label>Animal Name:</label>
                    <input type="text" class="form-control" id="editAnimalName">

                    <label>Breed:</label>
                    <input type="text" class="form-control" id="editAnimalBreed">

                    <label>Age:</label>
                    <input type="text" class="form-control" id="editAnimalAge">

                    <label>Location:</label>
                    <input type="text" class="form-control" id="editAnimalLocation">

                    <label>Description:</label>
                    <textarea class="form-control" id="editAnimalDescription"></textarea>

                    <label>Photo:</label>
                    <img id="editAnimalPhoto" src="" class="small-img-preview" alt="Animal Photo">
                    <input type="file" class="form-control" id="editAnimalPhotoInput" accept="image/*">
                    <button class="btn btn-danger btn-sm mt-2" onclick="removePhoto()">Remove Photo</button>

                    <label>Status:</label>
                    <select class="form-select" id="editAnimalStatus">
                        <option value="Under Medical Care">Under Medical Care</option>
                        <option value="Ready for Adoption">Ready for Adoption</option>
                        <option value="Adopted">Adopted</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success" id="saveDetails">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-3 footer">
        <p>© 2025 Rescue Team | All Rights Reserved</p>
    </footer>

    <!-- JavaScript -->
    <script>
        let selectedCard = null;

        document.querySelectorAll(".update-status-btn").forEach(button => {
            button.addEventListener("click", function () {                
                new bootstrap.Modal(document.getElementById('updateDetailsModal')).show();
            });
        });


        document.getElementById("editAnimalPhotoInput").addEventListener("change", function (event) {
            let reader = new FileReader();
            reader.onload = function () {
                document.getElementById("editAnimalPhoto").src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        });

        function removePhoto() {
            document.getElementById("editAnimalPhoto").src = "";
            document.getElementById("editAnimalPhotoInput").value = "";
        }

        document.getElementById("saveDetails").addEventListener("click", function () {
            if (selectedCard) {
                selectedCard.querySelector(".animal-name").textContent = document.getElementById("editAnimalName").value;
                selectedCard.querySelector(".animal-breed").textContent = document.getElementById("editAnimalBreed").value;
                selectedCard.querySelector(".animal-age").textContent = document.getElementById("editAnimalAge").value;
                selectedCard.querySelector(".animal-location").textContent = document.getElementById("editAnimalLocation").value;
                selectedCard.querySelector(".animal-description").textContent = document.getElementById("editAnimalDescription").value;
                selectedCard.querySelector(".animal-photo").src = document.getElementById("editAnimalPhoto").src;
            }
        });
    </script>

</body>
</html>
