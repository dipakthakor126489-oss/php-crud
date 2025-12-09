<?php

  include("../Connection/Connection.php");
 
 if (isset($_POST['Deleted_btn'])) 
 {
    // echo "spk";
    
    $Deleted_pri_id = $_POST['Deleted_pri_id'];

    $Delete_process = "DELETE FROM `reg_principal` WHERE `pri_id`='$Deleted_pri_id'";

    $Delete_process_run = mysqli_query($conn,$Delete_process);

    if ($Delete_process_run) 
    {
      header('location:Principal_Select.php');
    }
    else
    {
      echo "Faill";
    }

 }

?>