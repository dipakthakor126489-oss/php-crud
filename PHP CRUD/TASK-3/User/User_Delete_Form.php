<?php
 include("../Connection/connection.php");


 $Deleted_id =$_POST['Deleted_id'];

 $Delete_process = "DELETE FROM `user_tbl` WHERE `user_id`='$Deleted_id'";

 $Delete_process_run = mysqli_query($conn,$Delete_process);

 if ($Delete_process_run) 
 {
    header('location: User_Select_Data.php');
 }
 else
 {
     echo "Erorrr";
 }

?>