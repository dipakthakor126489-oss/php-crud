<?php
 
 include("../Connection/connection.php");
 
 if (isset($_POST['Add_Principal_btn'])) 
 {
    // echo "scfojj";
    
    $Prin_name = $_POST['Prin_name'];
    $Prin_email = $_POST['Prin_email'];
    $Prin_phoneno = $_POST['Prin_phoneno'];
    $Prin_clgname = $_POST['Prin_clgname'];
    $Prin_password = $_POST['Prin_password'];

    $Insert_process = "INSERT INTO `reg_principal`(`pri_name`, `pri_email`, `pri_phoneno`, `pri_clgname`, `pri_password`) 
    VALUES ('$Prin_name','$Prin_email','$Prin_phoneno','$Prin_clgname','$Prin_password')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) 
    {
      header('location:Principal_Select.php');
    }
    else
    {
      echo "Faill";
    }

 }
?>