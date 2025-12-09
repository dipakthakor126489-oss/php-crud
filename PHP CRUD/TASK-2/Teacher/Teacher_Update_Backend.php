<?php
  
  include("../Connection/Connection.php");
 
 if (isset($_POST['Upd_Teacher_btn'])) 
 {
    // echo "sac";

    $Upd_Tea_id = $_POST['Upd_Tea_id'];
    $Upd_Tea_name = $_POST['Upd_Tea_name'];
    $Upd_Tea_email = $_POST['Upd_Tea_email'];
    $Upd_Tea_phoneno = $_POST['Upd_Tea_phoneno'];
    $Upd_Tea_subject = $_POST['Upd_Tea_subject'];
    $Upd_Tea_clgname = $_POST['Upd_Tea_clgname'];
    $Upd_Tea_password = $_POST['Upd_Tea_password'];


    $Update_process = "UPDATE `reg_teacher` SET `tea_name`='$Upd_Tea_name',`tea_email`='$Upd_Tea_email',
    `tea_phoneno`='$Upd_Tea_phoneno',`tea_sub`='$Upd_Tea_subject',`tea_clgname`='$Upd_Tea_clgname',
    `tea_password`='$Upd_Tea_password' WHERE `tea_id`='$Upd_Tea_id'";

    $Update_process_run = mysqli_query($conn,$Update_process);


    if ($Update_process_run) 
    {
      header('location:Teacher_Select.php');
    }
    else
    {
      echo "Faill";
    }

 }

?>