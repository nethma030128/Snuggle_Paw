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
        <a href="sellerhome.php">Orders</a>
        <a href="#">Store</a>
        <a onclick="showSection('finance')">Finance</a>
        <a href="seller setting.php">Settings</a>
        <a href="logout.php">Log out</a>
    </div>


    <div class="content"> 
        <div id="orders" class="section active">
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

    <div id="store" >
            <h2>Store</h2>

            <div class="card text-center p-4">
                <h5>Upload your first product</h5>
                <p>Add descriptions, images, and details of your product.</p>
                <button class="btn btn-custom">Add</button>
            </div>

            <div class="product-table">
                <h5>Available Products</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Product1</td>
                            <td>10.00</td>
                            <td>50</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Product2</td>
                            <td>20.00</td>
                            <td>30</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

       

</body>
</html>