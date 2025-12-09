<?php
  
   include("../Connection/connection.php");

   if (isset($_POST['Add_Student_btn'])) 
   {
      // echo "svc";
      $Student_name = $_POST['Student_name'];
      $Student_email = $_POST['Student_email'];
      $Student_phoneno = $_POST['Student_phoneno'];
      $Student_password = $_POST['Student_password'];

      $Insert_process = "INSERT INTO `login_st`(`st_name`, `st_email`, `st_phoneno`, `st_password`) 
      VALUES ('$Student_name','$Student_email','$Student_phoneno','$Student_password')";

      $Insert_process_run = mysqli_query($conn,$Insert_process);

      if ($Insert_process) 
      {
         header('location:Student_Select.php');
      } 
      else 
      {
         header('location:Student_Select.php');
      }
      

   }
?>