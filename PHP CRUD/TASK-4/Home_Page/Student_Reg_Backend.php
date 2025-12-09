<?php
 include("../Connection/connection.php");

 if (isset($_POST['Add_Student_btn'])) 
 {
   //  echo 'fiejf';
   $St_name =$_POST['St_name'];
   $St_email =$_POST['St_email'];
   $St_password =$_POST['St_password'];

   $Insert_process = "INSERT INTO `student_tbl`(`st_name`, `st_email`, `st_password`) VALUES ('$St_name','$St_email','$St_password')";

   $Insert_process_run = mysqli_query($conn,$Insert_process);

   if ($Insert_process_run) 
   {
      header('location: ../Login\Student_Login.php');
   }
   else
   {
      echo "Errorrr";
   }


    
 }

?>