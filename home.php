<!DOCTYPE html>
<html>
<head>
      <title>Home</title>
      <meta http-equiv="refresh" content="11">
</head>
<body>

<?php 

//Add page to the session
session_start();
$time_dif=time()-$_SESSION['lat'];
if(isset($_SESSION["UserName"]) && $time_dif<=10){
$id = $_SESSION['userID'];
$name=$_SESSION['UserName'];
switch ($_SESSION['role']) {
        case 'admin':
             
             header("Location:adminsidebar.php");

            break;
        case 'user':
             
             header("Location:user after login home.php");

            break;

        case 'seller':
             
             header("Location:sellerhome1.php");

            break;

        case 'vet':
             
             header("Location:vethomepage1.php");

            break;

        case 'rescuer':
             
             header("Location:rescueteam.php");

            break;
        // Add other roles as needed
        
    }
           
}

else
{
       session_destroy();
      header("Location: SnugglepawsLogin.php");
     
}
 ?>

</body>
</html>

