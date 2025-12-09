<?php

  include("../Connection/Connection.php");
 
 if (isset($_POST['Deleted_btn'])) 
 {
    // echo "spk";
    
    $Deleted_stu_id = $_POST['Deleted_stu_id'];

    $Delete_process = "DELETE FROM `reg_student` WHERE `stu_id`='$Deleted_stu_id'";

    $Delete_process_run = mysqli_query($conn,$Delete_process);

    if ($Delete_process_run) 
    {
      header('location:Student_Select.php');
    }
    else
    {
      echo "Faill";
    }

 }

?>