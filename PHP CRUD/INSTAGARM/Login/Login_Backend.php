<?php
 session_start();
 include("../Connection/connection.php");
 if (isset($_POST['Login_btn'])) 
 {
//    echo "dsfvjkn";
   $Login_username =$_POST['Login_username'];
   $Login_password =$_POST['Login_password'];

   $Login_process = "SELECT * FROM `instagram` WHERE `user_name`='$Login_username' && `user_password`='$Login_password'";
   
   $Login_process_run =mysqli_query($conn,$Login_process);

   $Login =mysqli_fetch_assoc($Login_process_run);

   if ($Login) 
   {
       $_SESSION['User'] = $Login['user_id'];
       header('location:../Frontend/User_Select_Data.php');
   }
   else 
   {
       echo "Errorr";
   }
   
 }
?>