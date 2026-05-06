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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vet Dashboard | SnugglePaws</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
      
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="bg-dark text-white p-3 vh-100 position-fixed" style="width: 250px;">
            <h3 class="text-center">Vet Panel</h3>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-white" href="vethomepage1.php" onclick="showSection('appointments')">
                        <i class="bi bi-calendar-check"></i> Appointments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="#" onclick="showSection('cancel')">
                        <i class="bi bi-calendar-check"></i>Cancel Appointments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="reshedule appointment.php" onclick="showSection('reshedule')">
                        <i class="bi bi-calendar-check"></i>Reshedule Appointments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="vet setting.php" >
                        <i class="bi bi-person"></i> Account Settings
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </nav>


<?php
// Create a connection
$con = mysqli_connect("localhost", "webuser", "1111");

// Select DB
mysqli_select_db($con, "snugglepaws_db");

// SQL Operation
$sql = "SELECT * FROM appointment_tbl WHERE docID =$id AND status != 'canceled'";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
   
        <div class='container d-flex justify-content-center align-items-center mt-5' id='appointments'>
             <h1>hello wprld</h1>   
                <table class='table'>
                    <thead>
                            <tr>
                                 <th>Patient Name</th>
                                 <th>Time</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>";
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        $appointid=$row[0];
        $clientid = $row[4];
        $patientname=$row[6];
        $time = $row[2];
        $date = $row[1];
        $status = $row[3];

        echo "
            <tr>
                <td>$patientname </td>
                <td>$time</td>
                <td>$date</td>
                <td>$status</td>
                <td>
                    <form method='POST' action='store cancelappointmentID.php'>
                        <input type='hidden' name='id' value='$clientid'>
                        <input type='hidden' name='aid' value='$appointid'>
                        <button class='btn btn-success btn-sm' name='btnconfirm'>Cancel</button>
                    </form>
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