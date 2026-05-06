<?php
session_start();
if (!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID']) || !isset($_SESSION["UserName"])) {
    header('Location: SnugglepawsLogin.php');
    exit();
}

$userID = $_SESSION['userID'];
$userName = $_SESSION['UserName'];

// Connect to DB
$con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle Confirm Order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnconfirm'])) {
    $orderID = intval($_POST['orderID']);
    $status = "confirm";

    $stmt = mysqli_prepare($con, "UPDATE order_tbl SET status = ? WHERE orderID = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $orderID);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo "<script>alert('Order confirmed!'); window.location.href='sellerhome1.php';</script>";
    exit();
}

// Handle Cancel Order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btncancel'])) {
    $orderID = intval($_POST['orderID']);
    $productID = intval($_POST['productID']);
    $quantity = intval($_POST['quantity']);
    $status = "cancel";

    // Update order status
    $stmt = mysqli_prepare($con, "UPDATE order_tbl SET status = ? WHERE orderID = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $orderID);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Restore stock
    $stmt = mysqli_prepare($con, "UPDATE product_tbl SET stock = stock + ? WHERE productID = ?");
    mysqli_stmt_bind_param($stmt, "ii", $quantity, $productID);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo "<script>alert('Order cancelled and stock restored!'); window.location.href='sellerhome1.php';</script>";
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Seller Dashboard</title>

  <!-- Bootstrap CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { font-family: Arial, sans-serif; background-color: #f0f8ff; }
    .sidebar { width: 250px; background: #497d81; height: 100vh; position: fixed; padding: 20px; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
    .sidebar h4 { color: #fff; font-weight: bold; margin-bottom: 20px; }
    .sidebar a { display: block; padding: 10px; color: #fff; text-decoration: none; margin: 5px 0; border-radius: 5px; }
    .sidebar a:hover { background: #355a5e; }
    .content { margin-left: 270px; padding: 20px; }
    .btn-custom { background-color: #497d81; color: #fff; border: none; }
    .btn-custom:hover { background-color: #355a5e; }
    .section { display: none; }
    .active { display: block; }
    .product-table img { object-fit: cover; border-radius: 5px; }
  </style>

  <script>
    function showSection(sectionId) {
      document.querySelectorAll('.section').forEach(section => section.classList.remove('active'));
      document.getElementById(sectionId).classList.add('active');
    }
  </script>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h4>Seller Center</h4>
  <a onclick="showSection('orders')">Orders</a>
  <a onclick="showSection('store')">Store</a>
  <a href="seller setting.php">Settings</a>
  <a href="logout.php">Log out</a>
</div>

<!-- Main Content -->
<div class="content">

  <!-- Orders Section -->
  <div id="orders" class="section active">
    <h2 class="text-center my-4">Order Management</h2>
    <input type="text" id="searchOrder" class="form-control mb-3" placeholder="Search by Order ID or Customer Name">

    <?php
    $con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");

    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "SELECT * FROM order_tbl WHERE sellerID = $userID";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "
        <div class='product-table'>
          <h5>Orders</h5>
          <table class='table table-bordered'>
            <thead>
              <tr>
                <th>Product</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th>Quantity</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>";
        
        while ($row = mysqli_fetch_assoc($result)) {
            echo "
              <tr>
                <td>{$row['product']}</td>
                <td>{$row['user']}</td>
                <td>Rs. {$row['total']}</td>
                <td>{$row['status']}</td>
                <td>{$row['quantity']}</td>
                <td>
                <form method='post' action='#'>   
                 <input type='hidden' name='orderID' value='{$row['orderID']}'>
    <input type='hidden' name='productID' value='{$row['productID']}'>
    <input type='hidden' name='quantity' value='{$row['quantity']}'>
                     <button class='btn btn-success btn-sm' name='btnconfirm'>Confirm</button>
                    <button class='btn btn-danger btn-sm' name='btncancel'>Cancel</button>
                    </form>
                </td>
              </tr>";
        }

        echo "</tbody></table></div>";
    } else {
        echo "<p class='text-muted'>No orders found.</p>";
    }

    mysqli_close($con);
    ?>
  </div>

  <!-- Store Section -->
  <div id="store" class="section">
    <h2>Store</h2>
    <div class="card text-center p-4 mb-4">
      <h5>Upload your first product</h5>
      <p>Add descriptions, images, and details of your product.</p>
      <form method="post" action="sellerProductAdd.php">
        <button class="btn btn-custom">Add</button>
      </form>
    </div>

    <?php
    $con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");

    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "SELECT * FROM product_tbl WHERE sellerID = $userID";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "
        <div class='product-table'>
          <h5>Available Products</h5>
          <table class='table table-bordered'>
            <thead>
              <tr>
                <th>Product Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Description</th>
              </tr>
            </thead>
            <tbody>";
        
        while ($row = mysqli_fetch_assoc($result)) {
            $imageUrl = "photos/" . htmlspecialchars($row['image']);
            echo "
              <tr>
                <td><img src='$imageUrl' height='60px' width='60px'></td>
                <td>{$row['name']}</td>
                <td>Rs. {$row['price']}</td>
                <td>{$row['stock']}</td>
                <td>{$row['description']}</td>
              </tr>";
        }

        echo "</tbody></table></div>";
    } else {
        echo "<p class='text-muted'>No products found.</p>";
    }

    mysqli_close($con);
    ?>
  </div>
</div>

</body>
</html>
