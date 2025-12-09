<?php
 
 include("../Connection/connection.php");

 if (isset($_POST['User_btn'])) 
 {
    // echo "oschios";

    $User_name =$_POST['User_name']; 
    $User_email =$_POST['User_email']; 
    $User_password =$_POST['User_password']; 
    $User_address =$_POST['User_address']; 

    $Insert_process = "INSERT INTO `user_tbl`(`user_name`, `user_email`, `user_password`, `user_address`) 
    VALUES ('$User_name','$User_email','$User_password','$User_address')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) 
    {
       header('location: ../Login/User_Login.php');
    }
    else
    {
        echo "Erorrr";
    }

 }

?>