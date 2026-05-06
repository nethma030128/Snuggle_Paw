<?php
session_start();

// Check if admin ID is set in the session
if (!isset($_SESSION['admin_id'])) {
    die("Unauthorized access.");
}

$admin_id = $_SESSION['admin_id'];

// Secure Database Connection
$con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch admin details securely
$sql = "SELECT * FROM user_tbl WHERE userID = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if the admin exists
if ($result->num_rows == 0) {
    die("Admin not found.");
}

$row = $result->fetch_assoc();
$stmt->close();
if (isset($_POST['btnregister'])) {
// Handle Profile Update
$fullname = mysqli_real_escape_string($con, $_POST['fullname']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phonenumber = mysqli_real_escape_string($con, $_POST['phonenumber']);
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = $_POST['password'];
    $role = mysqli_real_escape_string($con, $_POST['options']);

    // If password is provided, hash it, otherwise keep the old password

    // Update query
    $sql = "UPDATE user_tbl 
            SET name='$fullname', mobileNo='$phonenumber', email='$email', 
                address='$address', UserName='$username', password='$password', role='$role'
            WHERE userID='$admin_id'";

    if (mysqli_query($con, $sql)) {
        echo "<div class='alert alert-success'>Profile updated successfully!</div>";
        header('Location:adminsidebar.php');
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($con) . "</div>";
    }}

// Handle Profile Deletion
if (isset($_POST['btndelete'])) {
    $stmt = $con->prepare("DELETE FROM user_tbl WHERE userID = ?");
    $stmt->bind_param("i", $admin_id);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Profile deleted successfully!</div>";
        session_destroy(); // Logout user after deletion
        header("Location: adminsidebar.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }

    $stmt->close();
}

if (isset($_POST['btnback'])) {

    header('Location: adminsidebar.php');
    exit();
    
}

mysqli_close($con);
?>



<!DOCTYPE html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

  <title>Register Now-Snugglepaws</title>

     <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-image: url(register.jpg);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            backdrop-filter: blur(50px);
        }

        .container {
            width: 80%;
            background: rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(50px);
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
            border-radius: 15px;
            overflow: hidden;
            display: flex;
        }

        .sidebar {
            width: 40%;
            background: url('register.jpg') no-repeat center center;
            background-size: cover;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .sidebar-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-align: center;
            padding: 20px;
        }

        .sidebar h1 {
            font-size: 50px;
            margin-bottom: 10px;
        }

        .sidebar p {
            font-size: 14px;
            line-height: 1.6;
            color: #ddd;
            z-index: 1;
        }

        .form-container {
            flex: 1;
            padding: 20px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            color: #ffffff;
        }

        h2 {
            color: #ffffff;
            font-size: 30px;
            text-align: center;
            margin-bottom: 10px;
        }

        label {
            display: block;
            font-size: 14px;
            color: #ffffff;
            margin-bottom: 5px;
        }

        input[type="text"], input[type="email"], input[type="password"], input[type="date"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            font-size: 14px;
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.7); 
            opacity: 1;
        }

        .btn-group {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .btn-group button {
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            border: none;
            color: #fff;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .back {
            background-color: rgba(196, 196, 196, 0.5);
        }

        .next {
            background-color: rgba(77, 74, 104, 0.5);
        }

        .next:hover, .back:hover {
            background-color: rgba(77, 74, 104, 0.7);
        }
    </style>

</head>
<body>
    <div class="container">
        <!-- Sidebar Section with Background Image -->
        <div class="sidebar">
            <div class="sidebar-overlay">
                <h1>Snugglepaws</h1>
                <p>Join our community dedicated to the love, care, and adoption of pets. Register to find your perfect match and become part of the family!</p>
            </div>
        </div>

        <!-- Form Section -->
        <div class="form-container">
            <h2>User Managment</h2>
            <form method="post" name="redisternow" action="#">
                <label for="fullname">Full Name</label>
                <input type="text" name="fullname" value="<?php echo $row['name']; ?>" placeholder="Your Full Name">

                <label for="address">Address</label>
                <input type="text" name="address" value="<?php echo $row['address']; ?>" placeholder="Your Address">

                <label for="email">Email</label>
                <input type="email" name="email" value="<?php echo $row['email']; ?>" placeholder="Your Email Address">

                <label for="phonenumber">Phone Number</label>
                <input type="text" name="phonenumber" value="<?php echo $row['mobileNo']; ?>" placeholder="Your Phone Number">

                <label for="username">Username</label>
                <input type="text" name="username" value="<?php echo $row['username']; ?>" placeholder="Choose a Username">

                <label for="password">Password</label>
                <input type="password" name="password" value="<?php echo $row['password']; ?>" placeholder="Create a Password"> 

                <label for="options">Choose an option:</label>
                    <select id="options" value="<?php echo $row['role']; ?>" name="options">
                      <option value="vet" <?php if ($row['role'] == 'vet') echo 'selected'; ?>>Vet</option>
                      <option value="admin" <?php if ($row['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                      <option value="user" <?php if ($row['role'] == 'user') echo 'selected'; ?>>User</option>
                <option value="rescuer" <?php if ($row['role'] == 'rescuer') echo 'selected'; ?>>Rescue team</option>
                <option value="seller" <?php if ($row['role'] == 'seller') echo 'selected'; ?>>Seller</option>
            </select>         

                <div class="checkbox-group">
                    <input type="checkbox" name="terms" class="form-check-input" id="terms">
                    <label for="terms"> I agree to the Terms and Conditions</label>
                </div>

                <div class="btn-group">
                    <button type="submit" class="next" name="btnregister" id="registerBtn" >Edit</button>
                    <button type="submit" class="next" name="btndelete" id="btndelete" >Delete</button>
                    <button type="btnback" class="back" name="btnback">Back</button>        
                </div>


                <div class="text-center mt-3">
                   <p>Already have an account? <a href="SnugglepawsLogin.php" style="color: #ffff;" class="btn btn-outline-secondary">Login Here</a></p>
                </div>

                <script>
                  document.getElementById('terms').addEventListener('change', function() {
                  document.getElementById('registerBtn').disabled = !this.checked;
                  });
                </script>

            </form>
        </div>
    </div>
</body>
</html>



