<?php
 session_start();
 include("../Connection/connection.php");

 if (isset($_POST['Upd_Profile'])) 
 {
    // echo"dsojs";
    $Upd_id =$_POST['Upd_id'];
    $Upd_name =$_POST['Upd_name'];
    $Upd_email =$_POST['Upd_email'];
    $Upd_password =$_POST['Upd_password'];

    $Update_process = "UPDATE `student_tbl` SET `st_name`='$Upd_name',`st_email`='$Upd_email',
    `st_password`='$Upd_password' WHERE `st_id`='$Upd_id'";

    $Update_process_run = mysqli_query($conn,$Update_process);

    if ($Update_process_run) 
    {
       header('location: Student_Profile.php');
    }
    else
    {
        echo "Erorrr";
    }

 }

?>