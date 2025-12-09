<?php

 include("../Connection/connection.php");
 
 if (isset($_POST['student_btn'])) 
 {
   //  echo "sacjo";

   $student_name = $_POST['student_name'];
   $student_email = $_POST['student_email'];
   $student_address = $_POST['student_address'];
   $student_subject = $_POST['student_subject'];

   $Insert_Data = "INSERT INTO `crud_sttt`(`st_name`, `st_email`, `st_address`, `st_subject`) 
   VALUES ('$student_name','$student_email','$student_address','$student_subject')";

   $Insert_Data_run = mysqli_query($conn,$Insert_Data); 

   if ($Insert_Data_run) 
   {
      header('location: Select_Form.php');
   }
   else
   {
      echo "Erorr";
   }

    
 }

?>