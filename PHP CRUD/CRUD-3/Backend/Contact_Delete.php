<?php
  include("../Home_Page/Header.php");   
  include("../Connection/Connection.php");

  if (isset($_POST['Deleted_btn'])) 
  {
    // echo "svcko";
    $Deleted_con_id = $_POST['Deleted_con_id'];

    $Delete_process = "DELETE FROM `contact_reg` WHERE `con_id`='$Deleted_con_id' ";

    $Delete_process_run = mysqli_query($conn,$Delete_process);

    if ($Delete_process_run) 
    {
        header('location:Contact_Select.php');
    }
    else
    {
        header('location:Contact_Select.php');
    }

  }
  
?>