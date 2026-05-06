<?php
session_start();

// Check if admin ID and appointment ID exist
if (!isset($_SESSION['id']) || !isset($_SESSION['aid'])) {
    die("Unauthorized access.");
}

$id = $_SESSION['id'];
$aid = $_SESSION['aid'];

// Secure Database Connection
$con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch admin details securely
$sql = "SELECT * FROM user_tbl WHERE userID = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Check if the admin exists
if ($result->num_rows == 0) {
    die("Admin not found.");
}

$row = $result->fetch_assoc();
$stmt->close();

// Securely update the appointment status
$sql1 = "UPDATE appointment_tbl SET status='resheduled' WHERE appointmentID=?";
$stmt1 = $con->prepare($sql1);
$stmt1->bind_param("i", $aid);

if ($stmt1->execute()) {
    echo "<script>alert('Appointment confirmed successfully!');</script>";
} else {
    echo "<script>alert('Error updating appointment: " . $stmt1->error . "');</script>";
}

$stmt1->close();
mysqli_close($con);
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.getElementById("contactForm").addEventListener("submit", function (event) {
                event.preventDefault(); // Prevent page reload
                
                // Show loading message
                let responseMessage = document.getElementById("responseMessage");
                responseMessage.innerHTML = `<div class="alert alert-info">Sending message, please wait...</div>`;
                
                let formData = new FormData(this);

                fetch("send reshedule.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.text())
                .then(data => {
                    responseMessage.innerHTML = 
                        `<div class="alert alert-success">${data}</div>`;
                    this.reset(); // Clear form after submission
                })
                .catch(error => {
                    responseMessage.innerHTML = 
                        `<div class="alert alert-danger">Error sending message.</div>`;
                });
            });
        });
    </script>
</head>
<body>
    <div class="container mt-5" style="max-width:600px;">
        <h1 class="text-center">Reshedule Appointment</h1>
        
        <!-- Response Message Placeholder -->
        <div id="responseMessage"></div>

        <form id="contactForm" class="mt-4" method="post" action="#">
            <div class="form-group mt-4">
                <label for="name">Name</label>
                <input class="form-control" type="text" name="name" id="name" value="<?php echo $row['name']; ?>" required>
            </div>
            <div class="form-group mt-4">
                <label for="email">Email</label>
                <input class="form-control" type="email" name="email" id="email" value="<?php echo $row['email']; ?>" required>
            </div>
            <div class="form-group mt-4">
                <label for="date">Select Date</label>
                <input class="form-control" type="date" name="date" id="date"  required>
            </div>
            <div class="form-group mt-4">
                <label for="time">Select Time</label>
                <input class="form-control" type="time" name="time" id="time" required>
            </div>
            <div class="form-group mt-4">
                <label for="message">Special Note (Optional)</label>
                <textarea class="form-control" name="message" id="message" rows="5"></textarea>
            </div>
            <input type="submit" class="mt-4 btn btn-primary btn-block" value="Reshedule Appointment">
        </form>
    </div>
</body>
</html>
