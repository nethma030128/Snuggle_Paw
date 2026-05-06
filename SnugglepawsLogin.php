<?php 

session_start();
if(isset($_POST['btnLogin']))
{

      $uname=$_POST['username'];
      $pword=$_POST['password'];

      
      //create connection with MySQL Server
      $con=mysqli_connect("localhost","webuser","1111");
      //"localhost:3306"


      //select database
      mysqli_select_db($con,"snugglepaws_db");

      //perform SQL operations
      $sql="SELECT * FROM user_tbl WHERE UserName='$uname' and password='$pword'";
      $result=mysqli_query($con,$sql);

      if($row=mysqli_fetch_array($result))
      {
        $_SESSION['role'] = $row['role'];
            $_SESSION['email']=$row['email'];
            $_SESSION['name']=$row['name'];
            $_SESSION['userID'] = $row['userID'];
            $_SESSION['UserName']=$uname;
            $_SESSION['password']=$pword;
            $_SESSION['lat']=time();
            $_SESSION['isloggedin']=true;
            //redirect to home.php
            header("Location: home.php");  
            exit();     
      }
      else
      {
            echo "Incorect login info... Try again";
      }


      //Disconnect from Srever
      mysqli_close($con);

}
?>


<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <title>Snugglepaws Login</title>

  <style>
    body {
      background-color: #25343b; 
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-image: url('register.jpg');
      background-size: cover;
      background-position: center;
    }

    .card {
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(20px); 
      border-radius: 15px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2); 
      padding: 20px;
      color: #fff; /* White text to contrast against the glassy background */
    }

    .btn-primary {
      background-color: #497d81; 
      border: none;
    }

    .btn-primary:hover {
      background-color: #366a6e; 
    }

    .btn-outline-secondary {
      border-color: #82a399;
      color: #82a399;
    }

    .btn-outline-secondary:hover {
      background-color: #82a399;
      color: white;
    }

    .login-container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .card-title {
      color: #ffffff;
      font-weight: bold;
    }

    .form-label {
      color: #ffffff;
    }

    a {
      color: #82a399;
    }

    a:hover {
      color: #ffffff;
    }

  </style>
</head>

<body>

  <div class="container login-container">
    <div class="col-md-4">
      <div class="card">

        <div class="card-body">
          <h3 class="card-title text-center">Welcome to Snugglepaws</h3>
          <p class="text-center">Login to access your account</p>
          <form action="#" method="POST">

            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <input type="text" class="form-control" id="username" placeholder="Username" name="username" required>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" placeholder="Password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100" name="btnLogin">Login</button>
            <div class="text-center mt-3">
              <a href="#">Forgot password?</a>
            </div>

            <div class="text-center mt-3">
              <p>Don't have an account? <a href="RegisterNow.php" class="btn btn-outline-secondary">Register Now</a></p>
            </div>
            
          </form>
        </div>

      </div>
    </div>
  </div>

</body>
</html>



