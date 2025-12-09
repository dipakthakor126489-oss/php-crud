<?php
 include("../Connection/Connection.php");
 if (isset($_POST['Deleted_btn'])) 
 {
    // echo "fifrf";
    $Deleted_tea_id =$_POST['Deleted_tea_id'];
    
    $Delete_process = "DELETE FROM `teacher_reg` WHERE `tea_id`='$Deleted_tea_id'";
    
    $Delete_process_run = mysqli_query($conn,$Delete_process);

    if ($Delete_process_run) 
    {
        header('location:Teacher_Reg_Select.php');
    } 
    else 
    {
        header('location:Teacher_Reg_Select.php');
    }

 }

?>