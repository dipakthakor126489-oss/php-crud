<?php
 
  include("../Connection/connection.php");
  
  if (isset($_POST['Deleted_btn'])) 
  {
    // echo "asfcoh";
    $Deleted_stu_id =$_POST['Deleted_stu_id'];

    $Delete_process = "DELETE FROM `student_data` WHERE `st_id`='$Deleted_stu_id'";

    $Delete_process_run = mysqli_query($conn,$Delete_process);

    if ($Delete_process_run) 
    {
      header('location: Student_Select_Data.php');
    }
    else
    {
      header('location: Student_Select_Data.php');
    }

  }
 
?>