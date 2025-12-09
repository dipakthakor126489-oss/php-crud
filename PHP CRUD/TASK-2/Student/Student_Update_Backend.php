<?php
  
  include("../Connection/Connection.php");
 
 if (isset($_POST['Update_Student_btn'])) 
 {
    // echo "sac";

    $Upd_Stu_id = $_POST['Upd_Stu_id'];
    $Upd_Stu_name = $_POST['Upd_Stu_name'];
    $Upd_Stu_email = $_POST['Upd_Stu_email'];
    $Upd_Stu_phoneno = $_POST['Upd_Stu_phoneno'];
    $Upd_Stu_clgname = $_POST['Upd_Stu_clgname'];
    $Upd_Stu_password = $_POST['Upd_Stu_password'];

    $Update_process = "UPDATE `reg_student` SET `stu_name`='$Upd_Stu_name',`stu_email`='$Upd_Stu_email',
    `stu_phoneno`='$Upd_Stu_phoneno',`stu_clgname`='$Upd_Stu_clgname',
    `stu_password`='$Upd_Stu_password' WHERE `stu_id`='$Upd_Stu_id'";

    $Update_process_run = mysqli_query($conn,$Update_process);


    if ($Update_process_run) 
    {
      header('location:Student_Select.php');
    }
    else
    {
      echo "Faill";
    }

 }

?>