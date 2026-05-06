<?php
session_start();
if(!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID']) ) {
  header('Location: SnugglepawsLogin.php');
}
$id = $_SESSION['userID'];

?>



<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rescue Team - Manage Adoptions</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"  crossorigin="anonymous">
  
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
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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
            <a class="navbar-brand" href="#">Rescue Team</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="rescueteam.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="rescuedanimal.php">Rescued Animal</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Adoption</a></li>
                    <li class="nav-item"><a class="nav-link" href="rescueteamsetting.php">Settings</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>


    <!-- Hero Section -->
    <header class="text-center py-5 bg-light">
        <h1 class="fw-bold">Manage Adoption Animals</h1>
        <p class="lead">Update and manage animals available for adoption.</p>
    </header>

    


    <?php
// Create a connection
$con = mysqli_connect("localhost", "webuser", "1111");

// Select DB
mysqli_select_db($con, "snugglepaws_db");

// SQL Operation
$sql = "SELECT * FROM reportedanimal_tbl where status='available' or status='adopted'";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        $breed = $row[1];
        $age = $row[6];
        $gender = $row[7];
        $status = $row[9];
        $image = $row[5];
            $imageUrl="photos/".$image;
        

        echo "
        <div class='container'>
    <div class='row'>
            <div class='col-md-4 col-sm-6 col-12 mb-4'>
                <div class='card'>
                    <img src='$imageUrl' class='card-img-top' alt='Vet Photo'>
                    <div class='card-body'>
                        
                            <table>
                                <tr>
                                    <td><strong>Breed:</strong></td>
                                    <td><input type='text' name='sp' value='$breed' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Age:</strong></td>
                                    <td><input type='text' name='loc' value='$age' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Gender:</strong></td>
                                    <td><input type='text' name='con' value='$gender' style='border: none;' disabled></td>
                                </tr> 
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td><input type='text' name='con' value='$status' style='border: none;' disabled></td>
                                </tr> 
                            </table>
                            
                        </form>
                    </div>
                </div>
            </div>";
    }

    // Close table and card
 
}  

// Disconnect from server
mysqli_close($con);
?>

    <!-- Update Status Modal -->
    <div class="modal fade" id="updateStatusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Adoption Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Select New Status</label>
                            <select class="form-select">
                                <option>Available</option>
                                <option>Adopted</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-warning w-100">Update Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Remove Confirmation Modal -->
    <div class="modal fade" id="removeConfirmModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">⚠️ Confirm Removal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to remove this animal? This action cannot be undone.</p>
                    <input type="hidden" id="rowToDelete">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmRemoveBtn">Yes, Remove</button>
                </div>
            </div>
        </div>
    </div>



    <!--Show image preview-->
    <script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('photoPreview');
            output.src = reader.result;
            output.style.display = 'block';
        };
        reader.readAsDataURL(event.target.files[0]);
    }
    </script>

    <!--Remove button werning-->>
    <script>
    function showRemoveModal(button) {
        // Store the row to delete
        var row = button.closest('tr');
        document.getElementById('rowToDelete').value = row.rowIndex; // Store row index

        // Show the modal
        var removeModal = new bootstrap.Modal(document.getElementById('removeConfirmModal'));
        removeModal.show();
    }

    // When user confirms removal
    document.getElementById('confirmRemoveBtn').addEventListener('click', function () {
        var rowIndex = document.getElementById('rowToDelete').value; // Get stored row index
        var table = document.querySelector("table"); 

        if (rowIndex) {
            table.deleteRow(rowIndex); // Remove row from the table
        }

        // Hide modal
        var removeModal = bootstrap.Modal.getInstance(document.getElementById('removeConfirmModal'));
        removeModal.hide();
    });
    </script>



    <!-- Footer -->
    <footer class="text-center py-3 footer">
        <p>© 2025 Rescue Team | All Rights Reserved</p>
    </footer>
</body>
</html>
