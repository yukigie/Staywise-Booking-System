<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'db_con.php';

$message = '';

if(isset($_POST["Dsendbtn"])) {
    $mail = new PHPMailer(true);

    $email = $_POST['Demail1'];
    $name = $_POST['Dcname'];
    $com_mail = $_POST['Demails'];
    $subject = $_POST['Dsubj'];
    $message = $_POST['Dmsg'];
    $app_data = $_POST['Dapp_data'];
    $Aadd = $_POST['Dadd'];
    $Acity = $_POST['Dcity'];
    $Astate = $_POST['Dstate'];

    $htmlContent = '<h2>Appointment For House Tripping By. Gracey Homes</h2>

                    <form method="POST" action="Dsendbtn.php"

                    <p><b>Property Name:</b> '.$subject.'</p>
                    <p><b>Property Address:</b> '.$Aadd.', '.$Acity.', '.$Astate.'</p>
                    <p><b>Your Email:</b> '.$email.'</p>
                    <p><b>Your Added Date & Time:</b> '.$app_data.'</p>

                    <p>&emsp;I hope this email finds you well. I regret to inform you that we are unable to accommodate your requested appointment for your Added Date & Time above. Unfortunately, our schedule is fully booked during that period, and we are unable to arrange a suitable alternative time. </p>
                    <p>We understand the importance of your appointment and apologize for any inconvenience this may cause. If you would like to reschedule or have any questions, please feel free to contact us, and we will do our best to accommodate your needs. </p>
                    <p>Thank you for considering us for your House Tripping Appointment. We appreciate your understanding and hope to have the opportunity to assist you in the future.  </p>

                    <p><b>Cancelled Date & Time For House Tripping:</b> '.$app_data.'</p>

                    </form>';

    $headers = "From:". $name." <".$email.">";


  if(isset($_POST['Dsendbtn']))
    {   
        $email = $_POST['Demail1'];

          do {

           
            $query1 = "UPDATE schedule_list SET status='Declined' WHERE email='$email' AND status='Pending'";


            $query_run1 = mysqli_query($connection, $query1);

        } while (false);
    }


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

    $mail->setFrom($_POST["Demails"]);

    $mail->addAddress($_POST["Demail1"]);

    $mail->isHTML(true);

    $mail->Header = $headers;
    $mail->Name = $name;
    $mail->AddAttachment($path);
    $mail->Subject = 'Appointment For House Tripping Confirmed By. '.$_POST["Dcname"];
    $mail->Body = $htmlContent;

    $mail->send();

    unlink($path);

    echo 

    "<script>
    alert ('Sent successfully');
    document.location.href = 'Owner_Appointments.php';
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

    $mail->setFrom($_POST["Demails"]);

    $mail->addAddress($_POST["Demail1"]);

    $mail->isHTML(true);

    $mail->Header = $headers;
    $mail->Subject = 'Appointment For House Tripping Confirmed By. '.$_POST["Dcname"];
    $mail->Body = $htmlContent;

    $mail->send();

    echo 
    "<script>
    alert ('Sent successfully');
    document.location.href = 'Appointments.php';
    </script>";
}

    }else{
        $statusMsg = 'Please fill all the fields.';
    }


}
?>