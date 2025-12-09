<?php
 
 include("../Connection/connection.php");

 if (isset($_POST['submit_btn'])) 
 {
    // echo "sfdji";

    $stu_name = $_POST['stu_name'];
    $stu_email = $_POST['stu_email'];
    $stu_password = $_POST['stu_password'];
    $stu_address = $_POST['stu_address'];
    $stu_pincode = $_POST['stu_pincode'];

    $Insert_process = "INSERT INTO `stu_registration`(`stu_name`, `stu_email`, `stu_password`, `stu_address`, `stu_pincode`) 
                       VALUES ('$stu_name','$stu_email','$stu_password','$stu_address','$stu_pincode')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);
    
    if ($Insert_process_run) 
    {
        header('location: select_data_stu.php');
    }
    else
    {
        echo "Erroorrr";
    }


 }

?>