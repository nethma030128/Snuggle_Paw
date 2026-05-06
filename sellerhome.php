<?php
session_start();
if(!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID']) || !isset($_SESSION["UserName"]) ) {
  header('Location: SnugglepawsLogin.php');
}
$id = $_SESSION['userID'];
$name = $_SESSION['UserName'];

?>


<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard</title>
     <!-- Bootstrap CSS -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
      
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
      
      <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f8ff; }

        .sidebar { width: 250px; background: #497d81; height: 100vh; position: fixed; padding: 20px; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .sidebar h4 { color: #ffffff; font-weight: bold; margin-bottom: 20px; }
        .sidebar a { display: block; padding: 10px; color: #ffffff; text-decoration: none; margin: 5px 0; border-radius: 5px; cursor: pointer; }
        .sidebar a:hover { background: #355a5e; color: #fff; }
        .content { margin-left: 270px; padding: 20px; }
        .btn-custom { background-color: #497d81; color: #fff; border: none; }
        .btn-custom:hover { background-color: #355a5e; }
        .section { display: none; }
        .active { display: block; }

    </style>
  
    <script>
        function showSection(sectionId) 
        {
            document.querySelectorAll('.section').forEach(section => section.classList.remove('active'));
            document.getElementById(sectionId).classList.add('active');
        }
    </script>
</head>
<body>
    <div class="sidebar">
        <h4>Seller Center</h4>
        <a href="#">Orders</a>
        <a href="seller store.php">Store</a>
        <a onclick="showSection('finance')">Finance</a>
        <a href="seller setting.php">Settings</a>
        <a href="logout.php">Log out</a>
    </div>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body { font-family: Arial, sans-serif; background-color: #f8f9fa; }
        .container { margin-top: 20px; }
        .btn-custom { background-color: #497d81; color: #fff; border: none; }
        .btn-custom:hover { background-color: #355a5e; }
    </style>
</head>
<body>






<?php
// Create a connection
$con = mysqli_connect("localhost", "webuser", "1111");

// Select DB
mysqli_select_db($con, "snugglepaws_db");

// SQL Operation
$sql = "SELECT * FROM order_tbl where sellerID='$id' ";
$result = mysqli_query($con, $sql);

// Check if there are any admins
if (mysqli_num_rows($result) > 0) {
    echo "
        <div class='container'>
    <h2 class='text-center my-4'>Order Management</h2>

    
    <table class='table table-bordered text-center'>
        <thead class='table-dark'>
            <tr>
                <th>Customer Name</th>
                <th>Product List</th>
                <th>Status</th>
                <th>Date</th>
                <th>Payment Type</th>
            </tr>
        </thead>
        <tbody>";
    
    // Fetch and display data as table rows
    while ($row = mysqli_fetch_array($result)) {
        
        $customer = $row[3];
        $paymentType=$row[4];
        $date = $row[2];
        $status = $row[1];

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







</body>
</html>
