<?php
 
 include("../Connection/connection.php");

 if (isset($_POST['Deleted_btn'])) 
 {
    // echo "sdf";
    $Deleted_id =$_POST['Deleted_id'];

    $Delete_process = "DELETE FROM `crud_sttt` WHERE `st_id`='$Deleted_id'";

    $Delete_process_run =mysqli_query($conn,$Delete_process);

    if ($Delete_process_run) 
    {
       header('location: Select_Form.php');
    }
    else
    {
       echo "Erorr";
    }



 }
?>