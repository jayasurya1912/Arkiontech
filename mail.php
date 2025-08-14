<?php

session_start();
include ('config/connect.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if(isset($_POST['contactsubmit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $service = $_POST['service'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'rnrpowercontrols@gmail.com';
        $mail->Password   = 'joijcjuuphbvemhh';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('rnrpowercontrols@gmail.com', 'RNR');
        $mail->addAddress('rnrpowercontrols@gmail.com', 'RNR');

        $mail->isHTML(true);
        $mail->Subject = 'New messages';
        $mail->Body    = "
            <h3>Hello, you got new messages</h3>
            <h4>Name: $name</h4>
            <h4>Email: $email</h4>
            <h4>mobile: $mobile</h4>
            <h4>service: $service</h4>
            <h4>Message: $message</h4>
        ";

        if($mail->send()){

          
            $query = "INSERT INTO mailcontacts (name, email, mobile, service, message) 
            VALUES ('$name', '$email', '$mobile', '$service', '$message')";

            if (mysqli_query($con, $query)) {
                $_SESSION['status'] = "Message successfully sent and saved";
            } else {
                $_SESSION['status'] = "Mail sent, but DB insert failed: " . mysqli_error($con);
            }

        } else {
            $_SESSION['status'] = "Message not sent";
        }

        header('location:index.php');
        exit(0);

    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

} else {
    header('location:index.html');
    exit(0);
}
?>
