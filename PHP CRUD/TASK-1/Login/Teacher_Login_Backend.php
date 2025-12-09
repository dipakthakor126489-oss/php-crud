<?php
 session_start();
 include("../Connection/connection.php");

 if (isset($_POST['Login_btn'])) 
 {
   //  echo "sakxap";

   $Login_email = $_POST['Login_email'];
   $Login_password = $_POST['Login_password'];

   $Login_process = "SELECT * FROM `teacher_reg` WHERE `tea_email`='$Login_email' && `tea_password`='$Login_password'";

   $Login_process_run = mysqli_query($conn,$Login_process);

   $result = mysqli_fetch_assoc($Login_process_run);

   if ($result) 
    {
        $_SESSION['Teacher'] = $result['tea_name'];
        header('location:../Home_Page/home_page.php');
    } 
    else 
    {
        echo "Error";
    }


 }

?>