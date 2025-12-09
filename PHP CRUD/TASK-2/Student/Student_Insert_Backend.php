<?php

  include("../Connection/connection.php");

  if (isset($_POST['Add_Student_btn'])) 
  {
    // echo "sajcoas";

    $Stu_name = $_POST['Stu_name'];
    $Stu_email = $_POST['Stu_email'];
    $Stu_phoneno = $_POST['Stu_phoneno'];
    $Stu_clgname = $_POST['Stu_clgname'];
    $Stu_password = $_POST['Stu_password'];

    $Insert_process = "INSERT INTO `reg_student`(`stu_name`, `stu_email`, `stu_phoneno`, `stu_clgname`, `stu_password`) 
    VALUES ('$Stu_name','$Stu_email','$Stu_phoneno','$Stu_clgname','$Stu_password')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) 
    {
      header('location:Student_Select.php');
    }
    else
    {
      echo "Faill";
    }

  }


 
 
?>