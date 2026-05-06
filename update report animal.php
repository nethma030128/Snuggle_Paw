<?php
session_start();
if (!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID'])) {
    header('Location: SnugglepawsLogin.php');
    exit();
}

// Initialize response messages
$alertMessage = "";
$debugInfo = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btnupdate']) && isset($_SESSION['id']) && isset($_POST['status'])) {  
    $reportID = $_SESSION['id'];
    $status = $_POST['status'];

    // Validate that reportID is a valid number
    if (!is_numeric($reportID) || empty($reportID)) {
        $alertMessage = "Invalid request. Missing or incorrect Report ID.";
    } else {
        // Debugging: Show what values are being passed
        $debugInfo = "Debug: Report ID: " . htmlspecialchars($reportID) . " | Status: " . htmlspecialchars($status);
        
        // Establish database connection
        $con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");

        if (!$con) {
            $alertMessage = "Database connection failed: " . mysqli_connect_error();
        } else {
            // Use prepared statement to prevent SQL injection
            $sql = "UPDATE reportedanimal_tbl SET status = ? WHERE reportID = ?";
            $stmt = mysqli_prepare($con, $sql);

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "si", $status, $reportID);

                if (mysqli_stmt_execute($stmt)) {
                    $alertMessage = "success"; // Special flag for SweetAlert
                } else {
                    $alertMessage = "Update failed: " . mysqli_stmt_error($stmt);
                    error_log("Update failed: " . mysqli_stmt_error($stmt)); // Log error
                }

                mysqli_stmt_close($stmt);
            } else {
                $alertMessage = "Database error: " . mysqli_error($con);
                error_log("Database error: " . mysqli_error($con)); // Log error
            }

            mysqli_close($con);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rescue Status Update</title>
    
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .bg-blur {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('b.jpg') no-repeat center center fixed;
            background-size: cover;
            filter: blur(8px);
            z-index: -1;
        }

        .card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease-in-out;
            padding: 20px;
        }

        .card:hover {
            transform: scale(1.03);
        }

        .btn-success {
            transition: all 0.3s ease-in-out;
        }

        .btn-success:hover {
            background-color: #28a745;
            transform: scale(1.1);
        }

        .navbar {
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #212529;
            z-index: 1000;
            padding: 10px 0;
        }

        .navbar .navbar-brand, .navbar .nav-link {
            color: white !important;
        }

        .navbar .nav-link:hover {
            color: #f8f9fa !important;
        }

        /* Ensures content is below navbar */
        .content-container {
            position: relative;
            z-index: 1;
            margin-top: 100px;
            width: 90%;
            max-width: 600px;
        }
    </style>
</head>
<body>

    <!-- Blurred Background -->
    <div class="bg-blur"></div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">Rescue Team</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="rescuedanimal.php">Rescued Animals</a></li>
                    <li class="nav-item"><a class="nav-link" href="adoption.php">Adoption</a></li>
                    <li class="nav-item"><a class="nav-link" href="rescueteamsetting.php">Settings</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="content-container">
        <div class="container">
            <div class="card text-center">
                <h2 class="mb-4"><i class="fas fa-paw"></i> Update Rescue Status</h2>
              
                <form method="post" action="">
                    <!-- Hidden field to pass report ID -->
                    <input type="hidden" name="reportID" value="<?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : ''; ?>">

                    <label for="status" class="form-label">Select Status:</label>
                    <select id="status" name="status" class="form-select">
                        <option value="not rescued">Rescue in Progress</option>
                        <option value="rescued">Rescue Completed</option>
                    </select>
                    
                    <div class="mt-4">
                        <button class="btn btn-success px-4 py-2" name="btnupdate">Save Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <script>
    document.addEventListener("DOMContentLoaded", function () {
        <?php if (!empty($alertMessage)): ?>
            <?php if ($alertMessage === "success"): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'Rescue status updated successfully!',
                    confirmButtonColor: '#28a745'
                }).then(() => {
                    window.location.href = 'rescuedanimal.php';
                });
            <?php else: ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: "<?php echo addslashes($alertMessage); ?>",
                    confirmButtonColor: '#d33'
                });
            <?php endif; ?>
        <?php endif; ?>
    });

    // Debugging: Show Report ID and Status in console
    console.log("<?php echo addslashes($debugInfo); ?>");
</script>

</body>
</html>
