<?php
 session_start();
 include("../Connection/connection.php");
 if (isset($_POST['Login_btn'])) 
 {
//    echo "dsfvjkn";
   $Login_username =$_POST['Login_username'];
   $Login_subject =$_POST['Login_subject'];

   $Login_process = "SELECT * FROM `crud_sttt` WHERE `st_name`='$Login_username' && `st_subject`='$Login_subject' ";
   
   $Login_process_run =mysqli_query($conn,$Login_process);

   $Login =mysqli_fetch_assoc($Login_process_run);

   if ($Login) 
   {
       $_SESSION['Student'] = $Login['st_email'];
       header('location:../Home_Page/home_page.php');
   }
   else 
   {
       echo "Errorr";
   }
   
 }
?>