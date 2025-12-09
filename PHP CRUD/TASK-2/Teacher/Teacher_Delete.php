<?php

  include("../Connection/Connection.php");
 
 if (isset($_POST['Deleted_btn'])) 
 {
    // echo "spk";
    
    $Deleted_tea_id = $_POST['Deleted_tea_id'];

    $Delete_process = "DELETE FROM `reg_teacher` WHERE `tea_id`='$Deleted_tea_id'";

    $Delete_process_run = mysqli_query($conn,$Delete_process);

    if ($Delete_process_run) 
    {
      header('location:Teacher_Select.php');
    }
    else
    {
      echo "Faill";
    }

 }

?>