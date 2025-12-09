<?php
  include("../Connection/connection.php");
 
  if (isset($_POST['Update_btn'])) 
  {
    // echo "sjdi";
    $Upd_stu_id = $_POST['Upd_stu_id'];
    $Upd_stu_name = $_POST['Upd_stu_name'];
    $Upd_stu_email = $_POST['Upd_stu_email'];
    $Upd_stu_password = $_POST['Upd_stu_password'];
    $Upd_stu_address = $_POST['Upd_stu_address'];
    $Upd_stu_pincode = $_POST['Upd_stu_pincode'];


    $Updated_process = "UPDATE `stu_registration` SET `stu_name`='$Upd_stu_name',`stu_email`='$Upd_stu_email',
     `stu_password`='$Upd_stu_password',`stu_address`='$Upd_stu_address',`stu_pincode`='$Upd_stu_pincode' WHERE `stu_id`='$Upd_stu_id'";

    $Updated_process_run = mysqli_query($conn,$Updated_process);

if ($Updated_process_run) 
    {
        header('location: select_data_stu.php');
    }
    else
    {
        echo "Erroorrr";
    }


  }

?>