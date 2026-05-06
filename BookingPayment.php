<?php
session_start();
if (!isset($_SESSION['isloggedin']) || !isset($_SESSION['userID']) || !isset($_SESSION["UserName"])) {
    header('Location: SnugglepawsLogin.php');
    exit();  // Prevent further execution
}
$id = $_SESSION['userID'];
$name = htmlspecialchars($_SESSION['UserName'], ENT_QUOTES, 'UTF-8'); // Secure input

  
    // Sanitize inputs
    $docid =$_POST['doc_id'];
    $doc = $_POST['doc'];

    if(isset($_POST['payButton'])){
        $appoint_date = date("Y-m-d"); // SQL DATE format
    $appoint_time = date("H:i:s"); // SQL TIME format

    // Establish database connection
    $con = mysqli_connect("localhost", "webuser", "1111", "snugglepaws_db");
    if (!$con) {
        die("<script>alert('Database connection failed: " . mysqli_connect_error() . "');</script>");
    }

    // Use prepared statement to prevent SQL injection
    $sql = "INSERT INTO appointment_tbl (appointdate, appointtime, status, userID, docID, username, docname) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($con, $sql);
    if ($stmt) {
        $status = 'payed'; // Define status value
        mysqli_stmt_bind_param($stmt, "sssisss", $appoint_date, $appoint_time, $status, $id, $docid, $name, $doc);

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Booking successful!');</script>";
              // Stop further execution after redirect
        } else {
            echo "<script>alert('Booking failed: " . mysqli_stmt_error($stmt) . "');</script>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Database error: " . mysqli_error($con) . "');</script>";
    }

    

    mysqli_close($con);


    }

    
    
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interactive Credit Card</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f0f0;
            color: #333;
            flex-direction: column;
            margin: 0;
        }

        .card-container {
            border: 5px solid #4CAF50; 
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1); 
            padding: 40px; 
            width: 600px; 
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: white;
        }

        .flip-card {
            background-color: transparent;
            width: 300px;
            height: 180px;
            perspective: 1000px;
            margin-bottom: 20px;
            border: 2px solid #4CAF50; 
            border-radius: 10px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            text-align: center;
            transition: transform 0.8s;
            transform-style: preserve-3d;
        }

        .flip-card.flipped .flip-card-inner {
            transform: rotateY(180deg);
        }

        .flip-card-front, .flip-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            border-radius: 10px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background-color: #1E1E1E;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        }

        .flip-card-back {
            transform: rotateY(180deg);
        }

        .number, .name, .date, .cvc {
            font-size: 1.2em;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 10px;
        }

        input {
            padding: 12px;
            font-size: 1em;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            background-color: #fff;
        }

        input:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 8px rgba(76, 175, 80, 0.5);
        }

        .pay-button {
            padding: 12px 24px;
            font-size: 1.2em;
            border: none;
            border-radius: 8px;
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
            margin-top: 20px;
            width: 100%;
        }

        .pay-button:hover {
            background-color: #45a049;
        }

        .form {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: #fff;
            padding: 30px;
            width: 100%;
            margin-top: 20px;
        }

        /* Success Modal Styles */
        .success-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 999;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .success-modal.show {
            opacity: 1;
            pointer-events: all;
        }

        .success-content {
            background-color: #fff;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.5s ease;
        }

        .success-content h2 {
            margin: 0;
            font-size: 2em;
            color: #4CAF50;
        }

        .success-content p {
            font-size: 1.2em;
            color: #333;
        }

        .success-content .icon {
            font-size: 3em;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        .number, .name, .date, .cvc {
            font-size: 1.2em;
            color: white;
        }

        /* Animation for the modal */
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(-30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="card-container">
        <!-- Card Section -->
        <div class="flip-card" id="card">
            <div class="flip-card-inner">
                <div class="flip-card-front">
                    <p class="number" id="cardNumber">XXXX XXXX XXXX XXXX</p>
                    <p class="name" id="cardName">YOUR NAME</p>
                    <p class="date" id="cardDate">MM/YY</p>
                </div>
                <div class="flip-card-back">
                    <p class="cvc" id="cardCVC">CVC</p>
                </div>
            </div>
        </div>

        <!-- Card Details Form -->
        <div class="form">
            <div class="input-group">
                <label>Card Number</label>
                <input type="text" id="inputNumber" maxlength="19" placeholder="1234 5678 9012 3456">
            </div>
            <div class="input-group">
                <label>Cardholder Name</label>
                <input type="text" id="inputName" placeholder="Your Name">
            </div>
            <div class="input-group">
                <label>Expiration Date</label>
                <input type="text" id="inputDate" maxlength="5" placeholder="MM/YY">
            </div>
            <div class="input-group" id="cvcGroup" style="display: none;">
                <label>CVC</label>
                <input type="text" id="inputCVC" maxlength="3" placeholder="123">
            </div>
            <button class="pay-button" id="payButton" style="display: none;" onclick="makePayment()">Make Payment</button>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="success-modal" id="successModal">
        <div class="success-content">
            <div class="icon">✔️</div>
            <h2>Payment Successful!</h2>
            <p>Your payment has been processed successfully.</p>
        </div>
    </div>

    <script>
        function checkFrontCompletion() {
            let number = document.getElementById('inputNumber').value;
            let name = document.getElementById('inputName').value;
            let date = document.getElementById('inputDate').value;

            // Check if front side details are complete
            if (number.length === 19 && name.length > 0 && date.length === 5) {
                document.getElementById('card').classList.add('flipped');
                document.getElementById('cvcGroup').style.display = 'block';
            } else {
                document.getElementById('card').classList.remove('flipped');
                document.getElementById('cvcGroup').style.display = 'none';
            }
        }

        function checkBackCompletion() {
            let cvc = document.getElementById('inputCVC').value;
            if (cvc.length === 3) {
                document.getElementById('payButton').style.display = 'block';
            }
        }

        function makePayment() {
            // Display success message modal
            document.getElementById('successModal').classList.add('show');
            
            // Hide the success message after 3 seconds
            setTimeout(function() {
                document.getElementById('successModal').classList.remove('show');
            }, 2000);
        }

        document.getElementById('inputNumber').addEventListener('input', function() {
            document.getElementById('cardNumber').textContent = this.value || 'XXXX XXXX XXXX XXXX';
            checkFrontCompletion();
        });

        document.getElementById('inputName').addEventListener('input', function() {
            document.getElementById('cardName').textContent = this.value.toUpperCase() || 'YOUR NAME';
            checkFrontCompletion();
        });

        document.getElementById('inputDate').addEventListener('input', function() {
            document.getElementById('cardDate').textContent = this.value || 'MM/YY';
            checkFrontCompletion();
        });

        document.getElementById('inputCVC').addEventListener('input', function() {
            document.getElementById('cardCVC').textContent = this.value || 'CVC';
            checkBackCompletion();
        });.
        3000000000
    </script>
</body>
</html>
