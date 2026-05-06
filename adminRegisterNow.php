

<?php
session_start();

// Check if admin ID is set in the session
if (!isset($_SESSION['admin_id'])) {
    die("Unauthorized access.");
}

$admin_id = $_SESSION['admin_id'];

// Create a secure database connection
$con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");

// Check connection
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Use a prepared statement to prevent SQL injection
$sql = "SELECT * FROM user_tbl WHERE userID = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $admin_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Check if the admin exists
if (mysqli_num_rows($result) == 0) {
    die("Admin not found.");
}

// Fetch admin details
$row = mysqli_fetch_assoc($result);

// Close statement and connection
mysqli_stmt_close($stmt);

if (isset($_POST['btnregister'])){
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
        header("Location: adminsidebar.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($con) . "</div>";
    }
}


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
            <h2>Manage Users</h2>
            <form method="post" name="redisternow" action="#">
                <label for="fullname">Full Name</label>
                <input type="text" name="fullname" placeholder="Your Full Name" value="<?php echo $row['name']; ?>">

                <label for="address">Address</label>
                <input type="text" name="address" placeholder="Your Address" value="<?php echo $row['address']; ?>">

                <label for="email">Email</label>
                <input type="email" name="email" placeholder="Your Email Address" value="<?php echo $row['email']; ?>">

                <label for="phonenumber">Phone Number</label>
                <input type="text" name="phonenumber" placeholder="Your Phone Number" value="<?php echo $row['mobileNo']; ?>">

                <label for="username">Username</label>
                <input type="text" name="username" placeholder="Choose a Username" value="<?php echo $row['username']; ?>">

                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Create a Password" value="<?php echo $row['password']; ?>"> 
         

                <div class="checkbox-group">
                    <input type="checkbox" name="terms" class="form-check-input" id="terms">
                    <label for="terms"> I agree to the Terms and Conditions</label>
                </div>

                <label for="options">Choose an option:</label>
                    <select id="options" value="<?php echo $row['role']; ?>" name="options">
                      <option value="user" <?php if ($row['role'] == 'user') echo 'selected'; ?>>User</option>
                      <option value="admin" <?php if ($row['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                      <option value="vet" <?php if ($row['role'] == 'vet') echo 'selected'; ?>>Vet</option>
                <option value="rescuer" <?php if ($row['role'] == 'rescuer') echo 'selected'; ?>>Rescue team</option>
                <option value="seller" <?php if ($row['role'] == 'seller') echo 'selected'; ?>>Seller</option>
            </select>

                <div class="btn-group">
                    <button type="submit" class="next" name="btnregister" id="registerBtn" >Edit</button>
                    <button type="submit" class="next" name="btndelete" id="registerBtn" >Delete</button>
                    <button type="button" class="back" name="btnback" onclick="history.back();">Back</button>        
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

