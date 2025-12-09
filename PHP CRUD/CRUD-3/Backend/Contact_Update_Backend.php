<?php
   
   include("../Connection/Connection.php");
 
  if (isset($_POST['Add_Update_btn'])) 
  {
    // echo "sakc";
    $Upd_id = $_POST['Upd_id'];
    $Upd_name = $_POST['Upd_name'];
    $Upd_email = $_POST['Upd_email'];
    $Upd_phoneno = $_POST['Upd_phoneno'];
    $Upd_address = $_POST['Upd_address'];

    $Update_process = "UPDATE `contact_reg` SET `con_name`='$Upd_name',`con_email`='$Upd_email',
    `con_phoneno`='$Upd_phoneno',`con_address`='$Upd_address' WHERE `con_id`='$Upd_id'";

    $Update_process_run = mysqli_query($conn,$Update_process);

    if ($Insert_process_run) 
    {
        header('location:Contact_Select.php');
    }
    else
    {
        header('location:Contact_Select.php');
    }


  }

?>