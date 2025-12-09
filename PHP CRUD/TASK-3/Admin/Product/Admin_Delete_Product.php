<?php
 include("../../Connection/connection.php");

 if (isset($_POST['Deleted_btn'])) 
 {
    // echo "dfojf";

    $Deleted_id =$_POST['Deleted_id'];

    $Delete_process = "DELETE FROM `product_tbl` WHERE `pro_id`='$Deleted_id'";

    $Delete_process_run = mysqli_query($conn,$Delete_process);

    if ($Delete_process_run) 
    {
       header('location: Admin_Show_Product.php');
    }
    else
    {
        echo "Erorrr";
    }

 } 
?>