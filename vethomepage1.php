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
                    <a class="nav-link text-white" href="#" onclick="showSection('appointments')">
                        <i class="bi bi-calendar-check"></i> Appointments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="cancelAppointment.php" >
                        <i class="bi bi-calendar-check"></i>Cancel Appointments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="reshedule Appointment.php" onclick="showSection('reshedule')">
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

        <!-- Main Content -->
        <div class="container-fluid" style="margin-left: 260px; padding: 20px;">
            <!-- Notification Bell -->
            <div class="d-flex justify-content-end">
                <button class="btn btn-light position-relative" onclick="toggleNotifications()">
                    <i class="bi bi-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notif-count">2</span>
                </button>
                <div class="notification-dropdown p-3 bg-white shadow-sm rounded d-none" id="notifications">
                    <p><strong>Notifications</strong></p>
                    <ul class="list-group">
                        <li class="list-group-item">Appointment Canceled</li>
                        <li class="list-group-item">New Booking Available</li>
                    </ul>
                </div>
            </div>


<?php
// Create a connection
$con = mysqli_connect("localhost", "webuser", "1111");

// Select DB
mysqli_select_db($con, "snugglepaws_db");

// SQL Operation
$sql = "SELECT * FROM appointment_tbl WHERE docID=$id";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
        <div id='appointments'>
                <h2>Appointments</h2>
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
                    <form method='POST' action='store appointid.php'>
                        <input type='hidden' name='id' value='$clientid'>
                        <input type='hidden' name='aid' value='$appointid'>
                        <button class='btn btn-success btn-sm' name='btnconfirm'>Confirm</button>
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








                    

            <!-- Message Pop-up -->
            <div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Send Message</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <textarea class="form-control" placeholder="Type your message..."></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary">Send</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Settings -->
            <div id="account-settings" class="d-none">
                <h2>Account Settings</h2>
                <form>
                    <div class="mb-3">
                        <label class="form-label">Change Profile Picture</label>
                        <input type="file" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Change Username</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Change Phone Number</label>
                        <input type="text" class="form-control">
                        <button class="btn btn-warning btn-sm mt-2">Verify</button>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Change Email</label>
                        <input type="email" class="form-control">
                        <button class="btn btn-warning btn-sm mt-2">Verify</button>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Change Password</label>
                        <input type="password" class="form-control">
                        <button class="btn btn-warning btn-sm mt-2">Verify</button>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function showSection(section) {
            document.getElementById('appointments').classList.add('d-none');
            document.getElementById('cancel').classList.add('d-none');
            document.getElementById('reshedule').classList.add('d-none');
            document.getElementById('account-settings').classList.add('d-none');
            document.getElementById(section).classList.remove('d-none');
        }

        function openMessagePopup() {
            var myModal = new bootstrap.Modal(document.getElementById('messageModal'));
            myModal.show();
        }

        function toggleNotifications() {
            document.getElementById('notifications').classList.toggle('d-none');
        }
    </script>

    <style>
        .notification-dropdown {
            position: absolute;
            right: 20px;
            top: 50px;
            width: 250px;
        }
        .vh-100 { height: 100vh; }
    </style>

</body>
</html>
