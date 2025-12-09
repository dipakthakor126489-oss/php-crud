<?php
 session_start();
 include("../Connection/connection.php");

 if (isset($_POST['Update_Profile_btn'])) 
 {
    // echo "wdhi";

    $Upd_Pro_id =$_POST['Upd_Pro_id'];
    $Upd_Pro_name =$_POST['Upd_Pro_name'];
    $Upd_Pro_email =$_POST['Upd_Pro_email'];
    $Upd_Pro_password =$_POST['Upd_Pro_password'];

    $Update_process = "UPDATE `instagram` SET `user_name`='$Upd_Pro_name',
    `user_email`='$Upd_Pro_email',`user_password`='$Upd_Pro_password' WHERE `user_id`='$Upd_Pro_id'";

    $Update_process_run =mysqli_query($conn,$Update_process);

    if ($Update_process_run) 
    {
        header('location:../Home_Page/Home_Page.php');
    }
    else 
    {
        echo "Errorr";
    }
    

 }

?>