<?php
 session_start();
 include("../Connection/connection.php");
//  include("../User/Header.php");

 if (isset($_POST['Upd_Profile_btn'])) 
 {
    // echo "sjsd";

    $Upd_id =$_POST['Upd_id'];
    $Upd_name =$_POST['Upd_name'];
    $Upd_email =$_POST['Upd_email'];
    $Upd_password =$_POST['Upd_password'];
    $Upd_address =$_POST['Upd_address'];

    $Update_process = "UPDATE `user_tbl` SET `user_name`='$Upd_name',`user_email`='$Upd_email',
    `user_password`='$Upd_password',`user_address`='$Upd_address' WHERE `user_id`='$Upd_id'";

    $Update_process_run =mysqli_query($conn,$Update_process);

    if ($Update_process_run) 
    {
       header('location: User_Profile.php');
    }
    else
    {
        echo "Erorr";
    }

 }


?>