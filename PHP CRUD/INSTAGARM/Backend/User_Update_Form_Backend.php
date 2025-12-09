<?php
 include("../Connection/connection.php");
 if (isset($_POST['Updated_btn'])) 
 {
    // echo "dospjc";

    $Update_id =$_POST['Update_id'];
    $Update_username =$_POST['Update_username'];
    $Update_email =$_POST['Update_email'];
    $Update_password =$_POST['Update_password'];

    $Update_process = "UPDATE `instagram` SET `user_name`='$Update_username',
    `user_email`='$Update_email',`user_password`='$Update_password' WHERE `user_id`='$Update_id'";

    $Update_process_run =mysqli_query($conn,$Update_process);

    if ($Update_process_run) 
    {
        header('location:../Frontend/User_Select_Data.php');
    }
    else 
    {
        echo "Errorr";
    }

 }

?>