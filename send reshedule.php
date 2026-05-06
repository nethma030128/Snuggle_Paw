<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require "vendor/autoload.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email']; 
    $date = $_POST['date']; 
    $time = $_POST['time']; 
    $message = $_POST['message'];

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = "snugglepawsnotify@gmail.com"; 
        $mail->Password = "vhbm khew oohq uaoh"; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom("snugglepawsnotify@gmail.com", "Snugglepaws");
        $mail->addAddress($email, $name); 

        $mail->Subject = "Appointment Reshedulling - Snugglepaws";
        $mail->Body = "Dear $name,\n\n".
                      "We have reshedule your appointment. Please check the info!\n\n".
                      "📅 Date: $date\n".
                      "⏰ Time: $time\n".
                      "\n$message\n\n".
                      "We will get back to you soon.\n\n".
                      "Best regards,\n".
                      "Snugglepaws Team";

        if ($mail->send()) {
            echo "Appointment reshedulling sent successfully to $email.";
        } else {
            echo "Message could not be sent. Error: " . $mail->ErrorInfo;
        }
    } catch (Exception $e) {
        echo "Message could not be sent. Error: " . $mail->ErrorInfo;
    }
}
?>
