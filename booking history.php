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

    .table {
    width: 60%; /* Adjust this value as needed */
    margin: auto; /* Center the table */
}

/* Hide all sections initially */
        .section {
            display:none;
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
          
          <li class="nav-item"><a class="nav-link" href="reportnow2.php?id=<?php echo $id; ?>">Report Animal</a>
</li>
<li class="nav-item"><a class="nav-link" href="useradoptpet.php">Adopt Animal</a></li>
          <li class="nav-item"><a class="nav-link" href="bookingvet.php">Book Appointment</a></li>

          <li class="nav-item"><a class="nav-link" href="ProductOrder.php">Marketplace</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Your Appointments</a></li>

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

  <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h3 class="text-center text-white">Your History</h3>
        <a class="nav-link text-white" href="#" onclick="showSection('appointments')">
            <i class="bi bi-speedometer2"></i> Your History
        </a>
        <a class="nav-link text-white" href="#" onclick="showSection('book')">
            <i class="bi bi-people"></i> Booked Appointment
        </a>
        <a class="nav-link text-white" href="#" onclick="showSection('confirm')">
            <i class="bi bi-paw"></i> Confirmed Appointment
        </a>
        <a class="nav-link text-white" href="#" onclick="showSection('reshedule')">
            <i class="bi bi-calendar-check"></i> Reshedule Appointment
        </a>
        <a class="nav-link text-white" href="#" onclick="showSection('cancel')">
            <i class="bi bi-box"></i> Canceled Appointment
        </a>
        <a class="nav-link text-white" href="logout.php" onclick="showSection('Logout')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

        
    </div>


<?php
// Create a connection
$con = mysqli_connect("localhost", "webuser", "1111");

// Select DB
mysqli_select_db($con, "snugglepaws_db");

// SQL Operation
$sql = "SELECT * FROM appointment_tbl where userID=$id";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
        <div id='appointments' >
            <h2>Appointments</h2>
            <table class='table table-bordered'>
                <thead class='table-warning'>
                    <tr>
                        <th>Doctor Name</th>
                        
                        <th>Appointment Date</th>
                        <th>Appointment time</th>
                        <th>Status</th>.
                        
                    </tr>
                </thead>
                <tbody>";
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        $doc = $row[7];
        
        $date = $row[1];
        $time = $row[2];
        $status=$row[3];

        echo "
            <tr>
            <td>$doc</td>
            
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
$sql = "SELECT * FROM appointment_tbl where userID=$id and status='booked' ";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
        <div id='book' class='hidden'>
            <h2>Appointments</h2>
            <table class='table table-bordered'>
                <thead class='table-warning'>
                    <tr>
                        <th>Doctor Name</th>
                        
                        <th>Appointment Date</th>
                        <th>Appointment time</th>
                        <th>Status</th>
                        
                    </tr>
                </thead>
                <tbody>";
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        $doc = $row[7];
        
        $date = $row[1];
        $time = $row[2];
        $status=$row[3];

        echo "
            <tr>
            <td>$doc</td>
            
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
$sql = "SELECT * FROM appointment_tbl where userID=$id and status='confirmed' ";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
        <div id='confirm' class='hidden'>
            <h2>Appointments</h2>
            <table class='table table-bordered'>
                <thead class='table-warning'>
                    <tr>
                        <th>Doctor Name</th>
                        
                        <th>Appointment Date</th>
                        <th>Appointment time</th>
                        <th>Status</th>
                        
                    </tr>
                </thead>
                <tbody>";
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        $doc = $row[7];
        
        $date = $row[1];
        $time = $row[2];
        $status=$row[3];

        echo "
            <tr>
            <td>$doc</td>
            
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
$sql = "SELECT * FROM appointment_tbl where userID=$id and status='resheduled' ";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
        <div id='reshedule' class='hidden'>
            <h2>Appointments</h2>
            <table class='table table-bordered'>
                <thead class='table-warning'>
                    <tr>
                        <th>Doctor Name</th>
                        
                        <th>Appointment Date</th>
                        <th>Appointment time</th>
                        <th>Status</th>
                        
                    </tr>
                </thead>
                <tbody>";
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        $doc = $row[7];
        
        $date = $row[1];
        $time = $row[2];
        $status=$row[3];

        echo "
            <tr>
            <td>$doc</td>
            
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
$sql = "SELECT * FROM appointment_tbl where userID=$id and status='canceled' ";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
        <div id='cancel' class='hidden'>
            <h2>Appointments</h2>
            <table class='table table-bordered'>
                <thead class='table-warning'>
                    <tr>
                        <th>Doctor Name</th>
                        
                        <th>Appointment Date</th>
                        <th>Appointment time</th>
                        <th>Status</th>
                        
                    </tr>
                </thead>
                <tbody>";
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        $doc = $row[7];
        
        $date = $row[1];
        $time = $row[2];
        $status=$row[3];

        echo "
            <tr>
            <td>$doc</td>
            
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

    <script>
    function showSection(sectionId) {
        // Hide all tables first
        let sections = document.querySelectorAll("div[id^='appointments'], div[id^='book'], div[id^='confirm'], div[id^='reshedule'], div[id^='cancel']");
        sections.forEach(section => {
            section.style.display = "none"; // Hide all tables
        });

        // Show the selected table
        let selectedSection = document.getElementById(sectionId);
        if (selectedSection) {
            selectedSection.style.display = "block"; // Show only the clicked section
        }
    }

    // Hide all tables on page load
    document.addEventListener("DOMContentLoaded", function () {
        showSection('appointments'); // Show the default section or change to your preferred default
    });
</script>

</body>
</html>