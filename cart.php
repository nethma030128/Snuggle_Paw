<?php
session_start();
if(!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID']) || !isset($_SESSION["UserName"]) ) {
  header('Location: SnugglepawsLogin.php');
}
$id = $_SESSION['userID'];
$name = $_SESSION['UserName'];
$pid=$_SESSION['pid'];

$con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productID = intval($_POST['productID']);
    $quantity = intval($_POST['quantity']);
    $seller = $_POST['seller'];
    $sellerID = intval($_POST['sellerID']);

    // Get product price
    $priceStmt = mysqli_prepare($con, "SELECT name, price FROM product_tbl WHERE productID = ?");
    mysqli_stmt_bind_param($priceStmt, "i", $productID);
    mysqli_stmt_execute($priceStmt);
    $priceResult = mysqli_stmt_get_result($priceStmt);
    $product = mysqli_fetch_assoc($priceResult);
    mysqli_stmt_close($priceStmt);

    if (!$product) {
        echo "<script>alert('Product not found.');</script>";
    } else {
        $unitPrice = $product['price'];
        $productName = $product['name'];
        $totalPrice = $unitPrice * $quantity;
        $status = "ordered";

        if (isset($_POST['order'])) {
    $insertStmt = mysqli_prepare($con, "INSERT INTO order_tbl (userID, user, sellerName, sellerID, productID, product, status, total, quantity) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($insertStmt, "issiissdi", $id, $name, $seller, $sellerID, $productID, $productName, $status, $totalPrice, $quantity);
    mysqli_stmt_execute($insertStmt);
    mysqli_stmt_close($insertStmt);

    // Decrease stock
    $updateStockStmt = mysqli_prepare($con, "UPDATE product_tbl SET stock = stock - ? WHERE productID = ?");
    mysqli_stmt_bind_param($updateStockStmt, "ii", $quantity, $productID);
    mysqli_stmt_execute($updateStockStmt);
    mysqli_stmt_close($updateStockStmt);

   header( "Location:orderPayment.php");
}


        if (isset($_POST['delete'])) {
            header("Location:ProductOrder.php");
            exit();
        }
    }
}



// Fetch user details securely
$sql = "SELECT * FROM product_tbl WHERE productID = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $pid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("User not found.");
}

$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Snugglepaws</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
      
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        .cart-item 
        { 
            border-bottom: 1px solid #ddd;
            padding: 15px 0;
            display: flex;
            align-items: center; 
        }
        .cart-item img 
        { 
            width: 80px; 
            height: 80px;
            object-fit: cover; 
            border-radius: 5px; 
         }
        .price 
        { 
            color: #f57224;
            font-weight: bold; 
        }
        .cart-summary 
        { 
            background: #f8f9fa; 
            padding: 20px; 
            border-radius: 5px; 
        }
        .checkout-btn 
        { 
            background: #f57224;
             color: white; 
             border: none; 
             width: 100%; 
             padding: 10px; 
         }
        .form-control 
        { 
            width: 60px;
            text-align: center;
        }
    </style>

</head>
<body>

<div class="container mt-5">
    <form method="POST" action="#">
        <div class="card shadow p-4">
            <div class="row align-items-center">
                <!-- Product Image -->
                <div class="col-md-4">
                    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image" class="img-fluid rounded">
                </div>

                <!-- Product Info -->
                <div class="col-md-8">
                    <input type="hidden" name="productID" value="<?php echo $row['productID']; ?>">
                    <input type="hidden" name="seller" value="<?php echo $row['seller']; ?>">
                    <input type="hidden" name="sellerID" value="<?php echo $row['sellerID']; ?>">
                    <input type="hidden" name="name" value="<?php echo $row['name']; ?>">
                    <input type="hidden" id="unitPrice" value="<?php echo $row['price']; ?>">

                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p class="text-muted"><?php echo htmlspecialchars($row['description']); ?></p>
                    <h4 class="text-danger">Rs. <?php echo number_format($row['price']); ?></h4>

                    <div class="d-flex align-items-center mt-3">
                        <label for="quantity" class="me-2">Quantity:</label>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?php echo htmlspecialchars($row['stock']); ?>" class="form-control me-3" style="width: 80px;">
                        
                        <button type="submit" name="order" class="btn btn-success me-2">Order</button>
                        <button type="submit" name="delete" class="btn btn-danger">🗑</button>
                    </div>
                </div>
            </div>
        </div>
    



        <!-- Order Summary -->
       <div class="col-md-4">
                <div class="cart-summary">
                    <h5>Order Summary</h5>
                    <p>Subtotal (<span id="qtyDisplay">1</span> item): 
                        <span class="price" id="totalPrice">Rs. <?php echo number_format($row['price']); ?></span>
                    </p>
                    <h5>Total: 
                        <span class="price" id="finalPrice">Rs. <?php echo number_format($row['price']); ?></span>
                    </h5>
                    <button class="checkout-btn" type="submit" name="order">PROCEED TO CHECKOUT</button>
                </div>
            </div>
    </form>
</div>


<!-- JavaScript for live total update -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const quantityInput = document.getElementById("quantity");
    const unitPrice = parseFloat(document.getElementById("unitPrice").value);
    const totalPrice = document.getElementById("totalPrice");
    const finalPrice = document.getElementById("finalPrice");
    const qtyDisplay = document.getElementById("qtyDisplay");

    function updateTotal() {
        const qty = parseInt(quantityInput.value) || 1;
        const total = qty * unitPrice;
        totalPrice.textContent = "Rs. " + total.toLocaleString();
        finalPrice.textContent = "Rs. " + total.toLocaleString();
        qtyDisplay.textContent = qty;
    }

    quantityInput.addEventListener("input", updateTotal);
});
</script>


</body>
</html>
