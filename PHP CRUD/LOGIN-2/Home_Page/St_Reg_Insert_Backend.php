<?php
  
   include("../Connection/connection.php");

   if (isset($_POST['Add_Student_btn'])) 
   {
      // echo "svc";
      $St_name = $_POST['St_name'];
      $St_email = $_POST['St_email'];
      $St_phoneno = $_POST['St_phoneno'];
      $St_address = $_POST['St_address'];
      $St_city = $_POST['St_city'];
      $St_clg = $_POST['St_clg'];
      $St_password = $_POST['St_password'];


      $Insert_process = "INSERT INTO `login_st_reg`(`st_name`, `st_email`, `st_mobno`, `st_address`, `st_city`, `st_clgname`, `st_password`) 
      VALUES ('$St_name','$St_email','$St_phoneno','$St_address','$St_city','$St_clg','$St_password')";

      $Insert_process_run = mysqli_query($conn,$Insert_process);

      if ($Insert_process) 
      {
         header('location:St_Reg_Select.php');
      } 
      else 
      {
         header('location:St_Reg_Select.php');
      }
      

   }
?>