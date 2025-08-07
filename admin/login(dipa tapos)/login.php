<?php 
session_start();
include('dbcon.php');

if(isset($_POST['login_now_btn']))
{


    if(!empty(trim($_POST['username']))&& !empty(trim($_POST['password'])))
    {   
        $username = mysqli_real_escape_string($con,$_POST['username']);
        $password =mysqli_real_escape_string($con,$_POST['password']);

        $login_query ="SELECT * FROM 'login' WHERE 'username'= '$email' AND password ='$password' LIMIT 1";
        $login_query_run = mysqli_query($con,$login_query);

        if(mysqli_num_rows($login_query_run) > 0)
        {
            $row=mysqli_fetch_array($login_query_run);
            echo $row['verify_status'];
        }
        else
        {
            $_SESSION['status']="Invalid Email or Password";
            header("location:Error.php");
        }

    }
    else
    {

    
        $_SESSION['status']="All fields are Mandatory";
        header("location:index.php");
        exit();
    }

 
}

    ?>