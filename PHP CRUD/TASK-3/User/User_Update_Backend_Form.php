<?php
 include("../Connection/connection.php");
 
 if (isset($_POST['Upd_User_btn'])) 
 {
    // echo "dj";

    $Upd_User_id =$_POST['Upd_User_id'];
    $Upd_User_name =$_POST['Upd_User_name'];
    $Upd_User_email =$_POST['Upd_User_email'];
    $Upd_User_password =$_POST['Upd_User_password'];
    $Upd_User_address =$_POST['Upd_User_address'];

    $Updated_process = "UPDATE `user_tbl` SET `user_name`='$Upd_User_name',`user_email`='$Upd_User_email',
    `user_password`='$Upd_User_password',`user_address`='$Upd_User_address' WHERE `user_id`='$Upd_User_id'";

    $Updated_process_run = mysqli_query($conn,$Updated_process);

    if ($Updated_process_run) 
    {
       header('location: User_Select_Data.php');
    }
    else
    {
        echo "Erorrr";
    }
 }

?>