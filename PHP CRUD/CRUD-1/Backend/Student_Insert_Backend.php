<?php
  
  include("../Connection/connection.php");

  if (isset($_POST['Add_student_btn'])) 
  {
    // echo "fiuchi";

    $student_name =$_POST['student_name'];
    $student_email =$_POST['student_email'];
    $student_mob =$_POST['student_mob'];
    $student_subject =$_POST['student_subject'];
    $student_password =$_POST['student_password'];

    // echo $student_name,"<br>",$student_email,"<br>",$student_mob,"<br>",$student_subject,"<br>",$student_password,"<br>";

    $Insert_process = "INSERT INTO `student_data`(`st_name`, `st_email`, `st_mob`, `st_subject`, `st_password`) 
     VALUES ('$student_name','$student_email','$student_mob','$student_subject','$student_password')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) 
    {
        header('location: Student_Select_Data.php');
    }
    else
    {
        header('location: Student_Select_Data.php');
    }

  }

?>