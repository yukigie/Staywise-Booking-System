<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'db_con.php';

$message = '';

if(isset($_POST["submit"])) {
    $mail = new PHPMailer(true);

    $email = $_POST['email1'];
    $name = $_POST['cname'];
    $com_mail = $_POST['emails'];
    $subject = $_POST['subj'];
    $message = $_POST['msg'];
    $old_date = $_POST['old_date'];
    $resch_data = $_POST['resch_data'];
    $Radd = $_POST['Radd'];
    $Rcity = $_POST['Rcity'];
    $Rstate = $_POST['Rstate'];

    $htmlContent = '<h2>Appointment For House Tripping Reschedule By. Gracey Homes</h2>

                    <form method="POST" action="mail.php"

                    <p><b>Property Name:</b> '.$subject.'</p>
                    <p><b>Property Address:</b> '.$Radd.', '.$Rcity.', '.$Rstate.'</p>
                    <p><b>Your Email:</b> '.$email.'</p>
                    <p><b>Your Added Date:</b> '.$old_date.'</p>

                    <p>'.$message.'</p>
                    <p><b>Reschedule Date: '.$resch_data.'</b></p>

                    <p style="text-transform: capitalize;"><b>Please Click the Button Below For the Approval of the Rescheduled Date & Time. For Cancellation, Please Dont Hesitate to Reply With this Email For Us to know your reason and to improve our Service with you.</b></p>

                    <button type="submit" id="submit" style="background-color: green; color: white; padding: 10px; cursor: pointer;">Approve Rescheduled Date & Time</button>

                    </form>';

    $headers = "From:". $name." <".$email.">";


  if(isset($_POST['submit']))
    {   
        $email = $_POST['email1'];
        $resch_data = $_POST['resch_data'];

          do {

           
            $query1 = "UPDATE schedule_list SET status='Approved', start_datetime='$resch_data', end_datetime ='$resch_data' WHERE email='$email'";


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

    $mail->setFrom($_POST["emails"]);

    $mail->addAddress($_POST["email1"]);

    $mail->isHTML(true);

    $mail->Header = $headers;
    $mail->Name = $name;
    $mail->AddAttachment($path);
    $mail->Subject = 'Appointment For House Tripping Reschedule By. '.$_POST["cname"];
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

    $mail->setFrom($_POST["emails"]);

    $mail->addAddress($_POST["email1"]);

    $mail->isHTML(true);

    $mail->Header = $headers;
    $mail->Subject = 'Appointment For House Tripping Reschedule By. '.$_POST["cname"];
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