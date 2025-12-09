<?php
   session_start();
   include("../Connection/connection.php");
   include("../Home_Page/Header.php");
   
   if (isset($_POST['Update_btn'])) 
   {
    // echo "sknd";

     $Upd_id =$_POST['Upd_id'];
     $Upd_name =$_POST['Upd_name'];
     $Upd_email =$_POST['Upd_email'];
     $Upd_mobno =$_POST['Upd_mobno'];
     $Upd_address =$_POST['Upd_address'];
     $Upd_city =$_POST['Upd_city'];
     $Upd_clgname =$_POST['Upd_clgname'];
     $Upd_password =$_POST['Upd_password'];

     $Update_profile = "UPDATE `login_st_reg` SET `st_name`='$Upd_name',`st_email`='$Upd_email',
       `st_mobno`='$Upd_mobno',`st_address`='$Upd_address',`st_city`='$Upd_city',
       `st_clgname`='$Upd_clgname',`st_password`='$Upd_password' WHERE `st_id`='$Upd_id'";

     $Update_profile_run = mysqli_query($conn,$Update_profile);


     if ($Update_profile_run) 
     {
        header('location:../Home_Page/St_Reg_Select.php');
     }
     else
     {
        echo "Eroor";
     }


   }

?>