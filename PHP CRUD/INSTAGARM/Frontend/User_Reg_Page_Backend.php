<?php
 
 include("../Connection/connection.php");

 if (isset($_POST['Signup_btn'])) 
 {
    // echo "sdfjcop";

    $User_username = $_POST['User_username'];
    $User_email = $_POST['User_email'];
    $User_password = $_POST['User_password'];

    $Insert_process = "INSERT INTO `instagram`(`user_name`, `user_email`, `user_password`) 
      VALUES ('$User_username','$User_email','$User_password')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) 
    {
        header('location:User_Select_Data.php');
    }
    else 
    {
        echo "Errorr";
    }

 }

?>