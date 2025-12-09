<?php
  
  include("../Connection/connection.php");
 
  if (isset($_POST['Add_Update_btn'])) 
  {
    // echo "ade";
    $Update_id =$_POST['Update_id'];
    $Update_name =$_POST['Update_name'];
    $Update_email =$_POST['Update_email'];
    $Update_mob =$_POST['Update_mob'];
    $Update_subject =$_POST['Update_subject'];
    $Update_password =$_POST['Update_password'];

    $Update_process = "UPDATE `student_data` SET `st_name`='$Update_name',`st_email`='$Update_email',
    `st_mob`='$Update_mob',`st_subject`='$Update_subject'
    ,`st_password`='$Update_password' WHERE `st_id`='$Update_id'";

    $Update_process_run = mysqli_query($conn,$Update_process);

    if ($Update_process_run) 
    {
       header('location: Student_Select_Data.php');
    }
    else
    {
      header('location: Student_Select_Data.php');
    }

  }
?>