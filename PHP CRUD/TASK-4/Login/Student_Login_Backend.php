<?php
 session_start();
 include("../Connection/connection.php");
 
 if (isset($_POST['Login_Student_btn'])) 
 {
    // echo "Dfod";

    $Login_email =$_POST['Login_email'];
    $Login_password =$_POST['Login_password'];

    $Login_process = "SELECT * FROM `student_tbl` WHERE `st_email`='$Login_email' && `st_password`='$Login_password'";

    $Login_process_run = mysqli_query($conn,$Login_process);

    $Login = mysqli_fetch_assoc($Login_process_run);

    if ($Login) 
    {
        $_SESSION['Student'] = $Login['st_id'];
        header('location: Student_Profile.php');
    }
    else
    {
        echo "Erorrr";
    }

 }
 
?>