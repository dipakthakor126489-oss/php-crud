<?php
 include("../Connection/connection.php");
 
 if (isset($_POST['Deleted_btn'])) 
 {
    // echo "dojf";
    $Deleted_id =$_POST['Deleted_id'];

    $Delete_process = "DELETE FROM `instagram` WHERE `user_id`='$Deleted_id'";

    $Delete_process_run =mysqli_query($conn,$Delete_process);

    if ($Delete_process_run) 
    {
        header('location:../Frontend/User_Select_Data.php');
    }
    else 
    {
        echo "Errorr";
    }

 }
?>