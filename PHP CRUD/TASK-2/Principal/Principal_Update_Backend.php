<?php
  
  include("../Connection/Connection.php");
 
 if (isset($_POST['Upd_Principal_btn'])) 
 {
    // echo "sac";

    $Upd_Prin_id = $_POST['Upd_Prin_id'];
    $Upd_Prin_name = $_POST['Upd_Prin_name'];
    $Upd_Prin_email = $_POST['Upd_Prin_email'];
    $Upd_Prin_phoneno = $_POST['Upd_Prin_phoneno'];
    $Upd_Prin_clgname = $_POST['Upd_Prin_clgname'];
    $Upd_Prin_password = $_POST['Upd_Prin_password'];

    $Update_process = "UPDATE `reg_principal` SET `pri_name`='$Upd_Prin_name',`pri_email`='$Upd_Prin_email',
    `pri_phoneno`='$Upd_Prin_phoneno',`pri_clgname`='$Upd_Prin_clgname',
    `pri_password`='$Upd_Prin_password' WHERE `pri_id`='$Upd_Prin_id'";

    $Update_process_run = mysqli_query($conn,$Update_process);


    if ($Update_process_run) 
    {
      header('location:Principal_Select.php');
    }
    else
    {
      echo "Faill";
    }

 }

?>