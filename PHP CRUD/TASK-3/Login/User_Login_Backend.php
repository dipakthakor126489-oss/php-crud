<?php
 session_start();
 include("../Connection/connection.php");
 
 if(isset($_POST['User_Login_btn'])) 
 {
   //  echo "sfjc";

   $Login_username =$_POST['Login_username'];
   $Login_password =$_POST['Login_password'];

   $Login_process = "SELECT * FROM `user_tbl` WHERE `user_name`='$Login_username' && `user_password`='$Login_password'";

   $Login_process_run = mysqli_query($conn,$Login_process);

   $Login = mysqli_fetch_assoc($Login_process_run);

   if ($Login) 
   {
      $_SESSION['User'] = $Login['user_id'];
      header('location: ../User/home_page.php');
   }
   else
   {
       echo "Erorrr";
   }
   

 }
?>