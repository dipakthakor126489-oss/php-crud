<?php

 include("../Header.php");  
 include("../../Connection/connection.php");
 
 if (isset($_POST['Deleted_btn'])) 
 {
    // echo "scos";

    $Deleted_pro_id =$_POST['Deleted_pro_id'];

    $Delete_process = "DELETE FROM `pr_product` WHERE `pr_id`='$Deleted_pro_id'";

    $Delete_process_run =mysqli_query($conn,$Delete_process);

    if ($Delete_process_run) 
    {
      header('location:../Product_Select.php');
    }
    else
    {
      echo "Faill";
    }

 }

?>