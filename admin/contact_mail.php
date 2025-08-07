<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'db_con.php';

$message = '';

if(isset($_POST["csubmit"])) {
    $mail = new PHPMailer(true);

    $email = $_POST['email1'];
    $name = $_POST['cname'];
    $com_mail = $_POST['emails'];
    $subject = $_POST['subj'];
    $message = $_POST['msg'];

    $htmlContent = '<h2>Inquiries & Feedback Response By. Gracey Homes</h2>

                    <p><b>At Your Service: '.$subject.'</b></p>
                    <p><b>Your Email:</b> '.$email.'</p>

                    <p>Thank you for your inquiry regarding Gracey Homes property listing and house tripping appointment website. </p>
                    <p>Having utilized Gracey Homes services myself, I highly recommend their website for property listings and house tripping appointments. The website offers a user-friendly interface, comprehensive property listings, and efficient appointment scheduling features. </p>
                    <p>We am confident that you will find Gracey Homes website to be a valuable resource in your search for the perfect property. Should you have any further questions or require assistance, please do not hesitate to reach out to us.  </p>';

    $headers = "From:". $name." <".$email.">";


    // Check whether submitted data is not empty
if(!empty($email) && !empty($name) && !empty($subject) && !empty($message)){


  if(!empty($_FILES["attachment"]["name"])){
 
    $path = 'mail_file/' . $_FILES["attachment"]["name"];
    move_uploaded_file($_FILES["attachment"]["tmp_name"], $path);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = $com_mail;
    $mail->Password = 'soju atrb qbdd rhjb';
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    $mail->setFrom($_POST["emails"]);

    $mail->addAddress($_POST["email1"]);

    $mail->isHTML(true);

    $mail->Header = $headers;
    $mail->Name = $name;
    $mail->AddAttachment($path);
    $mail->Subject = 'Reply To Your Inquiries By. '.$_POST["cname"];
    $mail->Body = $htmlContent;

    $mail->send();

    unlink($path);

    echo 

    "<script>
    alert ('Sent successfully');
    document.location.href = 'Contact_List.php';
    </script>";

    
    // $statusMsg = 'Your Message was submitted successfully!';
    // $msgClass = 'succdiv';
}else{

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = $com_mail;
    $mail->Password = 'soju atrb qbdd rhjb';
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    $mail->setFrom($_POST["emails"]);

    $mail->addAddress($_POST["email1"]);

    $mail->isHTML(true);

    $mail->Header = $headers;
    $mail->Subject = 'Reply To Your Inquiries By. '.$_POST["cname"];
    $mail->Body = $htmlContent;

    $mail->send();

    echo 
    "<script>
    alert ('Sent successfully');
    document.location.href = 'Contact_List.php';
    </script>";
}

    }else{
        $statusMsg = 'Please fill all the fields.';
    }


}
?>