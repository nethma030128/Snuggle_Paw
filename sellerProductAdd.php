<?php
session_start();
if(!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID']) || !isset($_SESSION["UserName"]) ) {
  header('Location: SnugglepawsLogin.php');
}
$id = $_SESSION['userID'];
$name = $_SESSION['UserName'];


if (isset($_POST['btnadd'])) 
{
    // Create a connection
    $con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");

    // Check connection
    if (!$con) 
    {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Accept and sanitize form data
    $pname = mysqli_real_escape_string($con, $_POST['name']);
    $stock = mysqli_real_escape_string($con, $_POST['stock']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $price = mysqli_real_escape_string($con, $_POST['price']);

    // Check and move uploaded file
$fileName = null;
if (!empty($_FILES["image"]["name"])) {
    $fileName = basename($_FILES["image"]["name"]);
    $targetDir = "photos/";
    $targetFilePath = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    $allowedTypes = ["jpg", "jpeg", "png", "gif"];

    if (!in_array($fileType, $allowedTypes)) {
        die("<script>alert('Only JPG, JPEG, PNG & GIF files are allowed.');</script>");
    }

    if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
        die("<script>alert('Failed to upload image.');</script>");
    }
}

// Prepare and insert
$sql = "INSERT INTO product_tbl (name, stock, price, description, image, sellerID, seller) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "sidssis", $pname, $stock, $price, $description, $fileName, $id, $name);

if (mysqli_stmt_execute($stmt)) {
    header('Location: sellerhome1.php');
    exit();
} else {
    echo "Error: " . mysqli_error($con);
}
mysqli_stmt_close($stmt);

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Seller Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        body {
            background: linear-gradient(135deg, #1f4037, #99f2c8);
            font-family: 'Poppins', sans-serif;
            color: #fff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            max-width: 600px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }
        .preview-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .preview-container img {
            max-width: 150px;
            height: auto;
            border-radius: 10px;
            display: none;
            border: 2px solid #fff;
            padding: 5px;
        }
        .btn-primary {
            background-color: #00c6ff;
            border: none;
            padding: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0072ff;
        }
        .btn-danger {
            margin-top: 10px;
            display: none;
        }
        .form-label {
            color: #fff;
        }
        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: #fff;
        }
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        .form-select option {
            color: #000;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mb-4"><i class="fas fa-plus-circle"></i> Add New Product</h2>
        <form method="post" action="#" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter product name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" name="price" class="form-control" placeholder="Enter price" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control" placeholder="Enter stock of the product" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="3" placeholder="Enter product description"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Product Image</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*" >
            </div>
            <button type="submit" name="btnadd" class="btn btn-primary w-100">Add Product</button>
        </form>
    </div>
    
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
