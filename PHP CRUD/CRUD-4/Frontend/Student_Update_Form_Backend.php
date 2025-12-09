<?php
 
 include("../Connection/connection.php");

 if (isset($_POST['Upd_student_btn'])) 
 {
    // echo "asdj";

    $Upd_student_id =$_POST['Upd_student_id'];
    $Upd_student_name =$_POST['Upd_student_name'];
    $Upd_student_email =$_POST['Upd_student_email'];
    $Upd_student_address =$_POST['Upd_student_address'];
    $Upd_student_subject =$_POST['Upd_student_subject'];

    $Updated_process = "UPDATE `crud_sttt` SET `st_name`='$Upd_student_name',`st_email`='$Upd_student_email',
    `st_address`='$Upd_student_address',`st_subject`='$Upd_student_subject' WHERE `st_id`='$Upd_student_id'";
    
    $Updated_process_run =mysqli_query($conn,$Updated_process);

    if ($Updated_process_run) 
    {
       header('location: Select_Form.php');
    }
    else
    {
       echo "Erorr";
    }

 }

?>