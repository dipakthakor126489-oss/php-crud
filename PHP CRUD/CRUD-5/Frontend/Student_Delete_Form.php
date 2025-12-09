<?php
  include("../Connection/connection.php");
  
  if (isset($_POST['Deleted_btn'])) 
  {
    // echo "duhfdu";

    $Deleted_id = $_POST['Deleted_id'];

    $delete_process = "DELETE FROM `stu_registration` WHERE `stu_id`='$Deleted_id'";

    $delete_process_run = mysqli_query($conn,$delete_process);
    
    if ($delete_process_run) 
    {
        header('location: select_data_stu.php');
    }
    else
    {
        echo "Erroorrr";
    }

  }
?>