<?php
 
 include("../Header.php");  
 include("../../Connection/connection.php");
 
 if(isset($_POST['Upd_Product_btn'])) 
 {
   //  echo "scisnac";

   $Pr_Upd_id =$_POST['Pr_Upd_id'];
   $Pr_Upd_name =$_POST['Pr_Upd_name'];
   $Pr_Upd_price =$_POST['Pr_Upd_price'];
   $Pr_Upd_descri =$_POST['Pr_Upd_descri'];
   $Pr_Upd_company =$_POST['Pr_Upd_company'];
   $Pr_Upd_exdate =$_POST['Pr_Upd_exdate'];

   $Update_process = "UPDATE `pr_product` SET `pr_name`='$Pr_Upd_name',`pr_price`='$Pr_Upd_price',
   `pr_descri`='$Pr_Upd_descri',`pr_company`='$Pr_Upd_company',`pr_exdate`='$Pr_Upd_exdate' WHERE `pr_id`='$Pr_Upd_id'";

   $Update_process_run = mysqli_query($conn,$Update_process);

   if ($Update_process_run) 
    {
      header('location:../Product_Select.php');
    }
    else
    {
      echo "Faill";
    }

 }
?>