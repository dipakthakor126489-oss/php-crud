<?php
 include("../Connection/connection.php");

 if (isset($_POST['Add_Teacher_btn'])) 
 {
    // echo "sdfpo";

    $Tec_name =$_POST['Tec_name'];
    $Tec_email =$_POST['Tec_email'];
    $Tec_phoneno =$_POST['Tec_phoneno'];
    $Tec_education =$_POST['Tec_education'];
    $Tec_subject =$_POST['Tec_subject'];
    $Tec_class =$_POST['Tec_class'];
    $Tec_clgname =$_POST['Tec_clgname'];
    $Tec_clgadd =$_POST['Tec_clgadd'];
    $Tec_address =$_POST['Tec_address'];
    $Tec_password =$_POST['Tec_password'];


    $Insert_process = "INSERT INTO `teacher_reg`(`tea_name`, `tea_email`, `tea_phoneno`, `tea_edu`, `tea_sub`, `tea_class`, `tea_clgname`, `tea_clgaddress`, `tea_address`, `tea_password`) 
    VALUES ('$Tec_name','$Tec_email','$Tec_phoneno','$Tec_education','$Tec_subject','$Tec_class','$Tec_clgname',
    '$Tec_clgadd','$Tec_address','$Tec_password')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) 
    {
        header('location:Teacher_Reg_Select.php');
    } 
    else 
    {
        header('location:Teacher_Reg_Select.php');
    }
    

 }

?>