<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'db_con.php';

$message = '';

if(isset($_POST["Asendbtn"])) {
    $mail = new PHPMailer(true);

    $email = $_POST['Aemail1'];
    $name = $_POST['Acname'];
    $com_mail = $_POST['Aemails'];
    $subject = $_POST['Asubj'];
    $message = $_POST['Amsg'];
    $app_data = $_POST['app_data'];
    $Aadd = $_POST['Aadd'];
    $Acity = $_POST['Acity'];
    $Astate = $_POST['Astate'];

    $htmlContent = '<h2>Appointment For House Tripping By. Gracey Homes</h2>

                    <form method="POST" action="Asendbtn.php"

                    <p><b>Property Name:</b> '.$subject.'</p>
                    <p><b>Property Address:</b> '.$Aadd.', '.$Acity.', '.$Astate.'</p>
                    <p><b>Your Email:</b> '.$email.'</p>
                    <p><b>Your Added Date & Time:</b> '.$app_data.'</p>

                    <p>&emsp;I hope this email finds you well. I am writing to confirm our scheduled house tripping appointment for your Added Date & Time above. We are excited to show you the property located at the given Address above and discuss any questions or preferences you may have. </p>
                    <p>Our agent, Ms. Mary Grace Tagubar, will be ready to guide you through the house and provide detailed information about the property features and amenities. If you have any specific requirements or areas of interest, please feel free to let us know in advance so we can tailor the tour to your needs. </p>
                    <p>Please remember to bring any necessary documents or information you may need during the visit. If you have any questions or need to reschedule, please dont hesitate to contact us. </p>
                    <p>We look forward to meeting you and assisting you with your housing needs.  </p>

                    <p><b>Confirmed Date & Time For House Tripping:</b> '.$app_data.'</p>

                    </form>';

    $headers = "From:". $name." <".$email.">";


  if(isset($_POST['Asendbtn']))
    {   
        $email = $_POST['Aemail1'];

          do {

           
            $query1 = "UPDATE schedule_list SET status='Approved' WHERE email='$email'";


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

    $mail->setFrom($_POST["Aemails"]);

    $mail->addAddress($_POST["Aemail1"]);

    $mail->isHTML(true);

    $mail->Header = $headers;
    $mail->Name = $name;
    $mail->AddAttachment($path);
    $mail->Subject = 'Appointment For House Tripping Confirmed By. '.$_POST["Acname"];
    $mail->Body = $htmlContent;

    $mail->send();

    unlink($path);

    echo 

    "<script>
    alert ('Sent successfully');
    document.location.href = 'Appointments.php';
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

    $mail->setFrom($_POST["Aemails"]);

    $mail->addAddress($_POST["Aemail1"]);

    $mail->isHTML(true);

    $mail->Header = $headers;
    $mail->Subject = 'Appointment For House Tripping Confirmed By. '.$_POST["Acname"];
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