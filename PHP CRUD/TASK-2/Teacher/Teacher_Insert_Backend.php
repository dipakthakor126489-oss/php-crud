<?php

  include("../Connection/connection.php");

  if (isset($_POST['Add_Teacher_btn'])) 
  {
    // echo "cfdsiojhfcio1";

    $Tea_name =$_POST['Tea_name'];
    $Tea_email =$_POST['Tea_email'];
    $Tea_phoneno =$_POST['Tea_phoneno'];
    $Tea_subject =$_POST['Tea_subject'];
    $Tea_clgname =$_POST['Tea_clgname'];
    $Tea_password =$_POST['Tea_password'];

    $Insert_process = "INSERT INTO `reg_teacher`(`tea_name`, `tea_email`, `tea_phoneno`, `tea_sub`, `tea_clgname`, `tea_password`) 
    VALUES ('$Tea_name','$Tea_email','$Tea_phoneno','$Tea_subject','$Tea_clgname','$Tea_password')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) 
    {
      header('location:Teacher_Select.php');
    }
    else
    {
      echo "Faill";
    }


  }

?>