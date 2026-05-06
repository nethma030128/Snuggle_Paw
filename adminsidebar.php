<?php
session_start();
if(!isset($_SESSION['isloggedin'])) {
  header('Location: SnugglepawsLogin.php');
}
?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
      
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
        }
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background: #343a40;
            padding-top: 20px;
            transition: 0.3s;
        }
        .sidebar a {
            padding: 15px;
            text-decoration: none;
            font-size: 18px;
            color: white;
            display: block;
        }
        .sidebar a:hover {
            background: #495057;
        }
        .sidebar.collapsed {
            width: 0;
            overflow: hidden;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
            transition: 0.3s;
        }
        .collapsed + .content {
            margin-left: 0;
        }
        
        .hidden {
            display: none;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h3 class="text-center text-white">Admin Panel</h3>
        <a class="nav-link text-white" href="#" onclick="showSection('dashboard')">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a class="nav-link text-white" href="#" onclick="showSection('users')">
            <i class="bi bi-people"></i> Manage Users
        </a>
        <a class="nav-link text-white" href="#" onclick="showSection('report-animals')">
            <i class="bi bi-paw"></i> Reported Animals
        </a>
        <a class="nav-link text-white" href="#" onclick="showSection('appointments')">
            <i class="bi bi-calendar-check"></i> Appointments
        </a>
        <a class="nav-link text-white" href="#" onclick="showSection('products')">
            <i class="bi bi-box"></i> Product Listings
        </a>
        <a class="nav-link text-white" href="logout.php" onclick="showSection('Logout')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

        
    </div>

    <!-- Main Content -->
    <div class="content" id="main-content">

        <div id="dashboard">
            <h2>Dashboard</h2>
            <p>Welcome to the admin panel.</p>

        <div class="container mt-4">
            <div class="row">
                <!-- Dashboard Cards -->

    <?php

    // Create a connection
    $con = mysqli_connect("localhost", "webuser", "1111");

    //select DB
    mysqli_select_db($con,"snugglepaws_db");

    //SQL Operation
    $sql = "SELECT COUNT(userID) AS userCount FROM user_tbl;";

    $result=mysqli_query($con,$sql);

    if ($result) {
    $row = mysqli_fetch_assoc($result); 
    $userCount = $row['userCount']; 
      
    echo "
                    <div class='col-md-4'>
                        <div class='card p-3 bg-primary text-white'>
                            <h5><i class='fas fa-users'></i> Total Users</h5>
                            <h2><span>$userCount</span></h2>
                        </div>
                    </div>";
    
    }
    //Disconnect from Srever
    mysqli_close($con);
    
?>

 <?php

    // Create a connection
    $con = mysqli_connect("localhost", "webuser", "1111");

    //select DB
    mysqli_select_db($con,"snugglepaws_db");

    //SQL Operation
    $sql = "SELECT COUNT(reportID) AS animalCount FROM reportedanimal_tbl;";

    $result=mysqli_query($con,$sql);

    if ($result) {
    $row = mysqli_fetch_assoc($result); 
    $animalCount = $row['animalCount']; 
      
    echo "
                    <div class='col-md-4'>
                    <div class='card p-3 bg-success text-white'>
                        <h5><i class='fas fa-paw'></i> Reported Animals</h5>
                        <h2><span>$animalCount </span></h2>
                    </div>
                </div>";
    
    }
    //Disconnect from Srever
    mysqli_close($con);
    
?>

 <?php

    // Create a connection
    $con = mysqli_connect("localhost", "webuser", "1111");

    //select DB
    mysqli_select_db($con,"snugglepaws_db");

    //SQL Operation
    $sql = "SELECT COUNT(appointmentID) AS appointCount FROM appointment_tbl;";

    $result=mysqli_query($con,$sql);

    if ($result) {
    $row = mysqli_fetch_assoc($result); 
    $appointCount = $row['appointCount']; 
      
    echo "
                    <div class='col-md-4'>
                    <div class='card p-3 bg-warning text-dark'>
                        <h5><i class='fas fa-calendar-alt'></i> Appointments</h5>
                        <h2><span>$appointCount</span></h2>
                    </div>
                </div>";
    
    }
    //Disconnect from Srever
    mysqli_close($con);
    
?>


     </div>

        
    <!-- Admins Table -->
    <?php
// Create a connection
$con = mysqli_connect("localhost", "webuser", "1111");

// Select DB
mysqli_select_db($con, "snugglepaws_db");

// SQL Operation
$sql = "SELECT * FROM user_tbl WHERE role='admin'";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
        <div class='mt-4'>
            <div class='card'>
                <div class='card-header bg-dark text-white'>
                    <h5>Admins</h5>
                </div>
                <div class='card-body'>
                    <table class='table table-bordered table-striped'>
                        <thead class='table-dark'>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile No</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>";
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        $id = $row['userID'];
        $name = $row[2];
        $email = $row[4];
        $mobileNo = $row[3];

        echo "
            <tr>
                <td>$name</td>
                <td>$email</td>
                <td>$mobileNo</td>
                <td>
                    <form method='POST' action='storeadminIDedit.php'>
                        <input type='hidden' name='admin_id' value='$id'>
                        <button type='submit' class='btn btn-sm btn-primary'>Edit</button>
                    </form>
                </td>
            </tr>";
    }

    // Close table and card
    echo "
                        </tbody>
                    </table>
                </div>
            </div>
        </div>";
} else {
    echo "<p>No admins found.</p>";
}

// Disconnect from server
mysqli_close($con);
?>

 <!-- Rescue Team Table -->            
<?php
// Create a connection
$con = mysqli_connect("localhost", "webuser", "1111");

// Select DB
mysqli_select_db($con, "snugglepaws_db");

// SQL Operation
$sql = "SELECT * FROM user_tbl WHERE role='rescuer'";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
        <div class='mt-4'>
            <div class='card'>
                <div class='card-header bg-primary text-white'>
                    <h5>Rescue Team</h5>
                </div>
                <div class='card-body'>
                    <table class='table table-bordered table-striped'>
                        <thead class='table-primary'>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile No</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>";
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        $id = $row['userID'];
        $name = $row[2];
        $email = $row[4];
        $mobileNo = $row[3];

        echo "
            <tr>
                <td>$name</td>
                <td>$email</td>
                <td>$mobileNo</td>
                <td>
                    <form method='POST' action='store otherID.php'>
                        <input type='hidden' name='admin_id' value='$id'>
                        <button type='submit' class='btn btn-sm btn-primary'>Edit</button>
                    <button type='submit' class='btn btn-sm btn-danger'>Delete</button></form>
                    </td>
            </tr>";
    }

    // Close table and card
    echo "
                        </tbody>
                    </table>
                </div>
            </div>
        </div>";
} 

// Disconnect from server
mysqli_close($con);
?>



            <!-- Veterinarians Table -->

<?php
// Create a connection
$con = mysqli_connect("localhost", "webuser", "1111");

// Select DB
mysqli_select_db($con, "snugglepaws_db");

// SQL Operation
$sql = "SELECT * FROM user_tbl WHERE role='vet'";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
        <div class='mt-4'>
            <div class='card'>
                <div class='card-header bg-success text-white'>
                    <h5>Veterinarians</h5>
                </div>
                <div class='card-body'>
                    <table class='table table-bordered table-striped'>
                        <thead class='table-success'>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile No</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>";
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        $id = $row['userID'];
        $name = $row[2];
        $email = $row[4];
        $mobileNo = $row[3];

        echo "
            <tr>
                <td>$name</td>
                <td>$email</td>
                <td>$mobileNo</td>
                <td>
                    <form method='POST' action='store otherID.php'>
                        <input type='hidden' name='admin_id' value='$id'>
                        <button type='submit' class='btn btn-sm btn-primary'>Edit</button>
                    <button type='submit' class='btn btn-sm btn-danger'>Delete</button></form>
                    </td>
            </tr>";
    }

    // Close table and card
    echo "
                        </tbody>
                    </table>
                </div>
            </div>
        </div>";
} 

// Disconnect from server
mysqli_close($con);
?>


        </div>
    </div>


       
       <?php
// Create a connection
$con = mysqli_connect("localhost", "webuser", "1111");

// Select DB
mysqli_select_db($con, "snugglepaws_db");

// SQL Operation
$sql = "SELECT * FROM user_tbl ";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
        <div id='users' class='hidden'>
            <h2>Manage Users</h2>
            <table class='table table-bordered'>
                <thead class='table-dark'>
                    <tr>
                        
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>";
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        $id = $row['userID'];
        $name = $row[2];
        $email = $row[4];
        $role=$row['role'];

        echo "
            <tr>
            
                <td>$name</td>
                <td>$email</td>
                <td>$role</td>
                <td>
                    <form method='POST' action='store otherID.php'>
                        <input type='hidden' name='admin_id' value='$id'>
                        <button type='submit' class='btn btn-sm btn-primary'>Edit</button>
                    <button type='submit' class='btn btn-sm btn-danger'>Delete</button></form>
                    </td>
            </tr>";
    }

    // Close table and card
    echo "
                         </tbody>
            </table>
        </div>";
} 

// Disconnect from server
mysqli_close($con);
?>
 





<?php
// Create a connection
$con = mysqli_connect("localhost", "webuser", "1111");

// Select DB
mysqli_select_db($con, "snugglepaws_db");

// SQL Operation
$sql = "SELECT * FROM reportedanimal_tbl ";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
        <div id='report-animals' class='hidden'>
            <h2>Reported Animals</h2>
            ";
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        $breed = $row[1];
        $description = $row[3];
        $location = $row[4];
        $status=$row[9];;
            $image = $row[5];
            $imageUrl="photos/".$image;

        echo "
            <div class='col-md-4 mb-5'>
                <div class='card' >
                    <img src='$imageUrl' class='card-img-top' alt='Vet Photo'>
                    <div class='card-body'>
                        <form method='post' action='#'>
                            
                            <table>
                            <tr>
                                    <td><strong>Breed:</strong></td>
                                    <td><input type='text' name='sp' value='$breed' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Description:</strong></td>
                                    <td><input type='text' name='sp' value='$description' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Specialty:</strong></td>
                                    <td><input type='text' name='sp' value='$status' style='border: none;' disabled></td>
                                </tr>
                                <tr>
                                    <td><strong>Location:</strong></td>
                                    <td><input type='text' name='loc' value='$location' style='border: none;' disabled></td>
                                </tr>
                               

                            </table>
                            
                        </form>
                    </div>
                </div>
            </div>";
    }

    // Close table and card
    echo "
                         </tbody>
            </table>
        </div>";
} 

// Disconnect from server
mysqli_close($con);
?>


<?php
// Create a connection
$con = mysqli_connect("localhost", "webuser", "1111");

// Select DB
mysqli_select_db($con, "snugglepaws_db");

// SQL Operation
$sql = "SELECT * FROM appointment_tbl ";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
        <div id='appointments' class='hidden'>
            <h2>Appointments</h2>
            <table class='table table-bordered'>
                <thead class='table-warning'>
                    <tr>
                        <th>Doctor Name</th>
                        <th>Patient Name</th>
                        <th>Appointment Date</th>
                        <th>Appointment time</th>
                        <th>Status</th>
                        
                    </tr>
                </thead>
                <tbody>";
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        $doc = $row[7];
        $user = $row[6];
        $date = $row[1];
        $time = $row[2];
        $status=$row[3];

        echo "
            <tr>
            <td>$doc</td>
            <td>$user</td>
                <td>$date</td>
                <td>$time</td>
                <td>$status</td>
                
            </tr>";
    }

    // Close table and card
    echo "
                         </tbody>
            </table>
        </div>";
}

// Disconnect from server
mysqli_close($con);
?>


<?php
// Create a connection
$con = mysqli_connect("localhost", "webuser", "1111");

// Select DB
mysqli_select_db($con, "snugglepaws_db");

// SQL Operation
$sql = "SELECT * FROM product_tbl ";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
        <div id='products' class='hidden'>
            <h2>Product Listings</h2>
            <table class='table table-bordered'>
                <thead class='table-warning'>
                    <tr>
                       
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Description</th>
                        
                    </tr>
                </thead>
                <tbody>";
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        
        $name = $row[2];
        $price = $row[3];
        $stock=$row[1];
        $description=$row[4];

        echo "
            <tr>
            
                <td>$name</td>
                <td>$price</td>
                <td>$stock</td>
                <td>$description</td>
                
            </tr>";
    }

    // Close table and card
    echo "
                         </tbody>
            </table>
        </div>";
} 
// Disconnect from server
mysqli_close($con);
?>


    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('collapsed');
            document.querySelector('.toggle-btn').classList.toggle('collapsed');
        }

        function showSection(sectionId) {
            let sections = document.querySelectorAll('.content > div');
            sections.forEach(section => {
                section.classList.toggle('hidden', section.id !== sectionId);
            });
        }
    </script>

</body>
</html>
