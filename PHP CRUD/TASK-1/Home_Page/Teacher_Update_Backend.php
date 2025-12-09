<?php
 include("../Connection/Connection.php");

 if (isset($_POST['Update_Teacher_btn'])) 
 {
    // echo "scop";

    $Upd_Tec_id = $_POST['Upd_Tec_id'];
    $Upd_Tec_name = $_POST['Upd_Tec_name'];
    $Upd_Tec_email = $_POST['Upd_Tec_email'];
    $Upd_Tec_phoneno = $_POST['Upd_Tec_phoneno'];
    $Upd_Tec_education = $_POST['Upd_Tec_education'];
    $Upd_Tec_subject = $_POST['Upd_Tec_subject'];
    $Upd_Tec_class = $_POST['Upd_Tec_class'];
    $Upd_Tec_clgname = $_POST['Upd_Tec_clgname'];
    $Upd_Tec_clgadd = $_POST['Upd_Tec_clgadd'];
    $Upd_Tec_address = $_POST['Upd_Tec_address'];
    $Upd_Tec_password = $_POST['Upd_Tec_password'];

    $Update_process = "UPDATE `teacher_reg` SET `tea_name`='$Upd_Tec_name',`tea_email`='$Upd_Tec_email',
    `tea_phoneno`='$Upd_Tec_phoneno',`tea_edu`='$Upd_Tec_education',`tea_sub`='$Upd_Tec_subject',
    `tea_class`='$Upd_Tec_class',`tea_clgname`='$Upd_Tec_clgname',`tea_clgaddress`='$Upd_Tec_clgadd',
    `tea_address`='$Upd_Tec_address',`tea_password`='$Upd_Tec_password' WHERE `tea_id`='$Upd_Tec_id'";

    $Update_process_run = mysqli_query($conn,$Update_process);

    if ($Update_process_run) 
    {
        header('location:Teacher_Reg_Select.php');
    } 
    else 
    {
        header('location:Teacher_Reg_Select.php');
    }


    
 }

?>