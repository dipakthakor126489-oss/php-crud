<?php
 include("../../Connection/connection.php");
 
 if (isset($_POST['Upd_Product_btn'])) 
 {
    // echo "sofcj";

    $Upd_Product_id =$_POST['Upd_Product_id'];
    $Upd_Product_name =$_POST['Upd_Product_name'];
    $Upd_Product_descri =$_POST['Upd_Product_descri'];
    $Upd_Product_price =$_POST['Upd_Product_price'];
    $Upd_Product_date =$_POST['Upd_Product_date'];

    $Updated_process = "UPDATE `product_tbl` SET `pro_name`='$Upd_Product_name',`pro_descri`='$Upd_Product_descri',
    `pro_price`='$Upd_Product_price',`pro_date`='$Upd_Product_date' WHERE `pro_id`='$Upd_Product_id'";

    $Updated_process_run =mysqli_query($conn,$Updated_process);

    if ($Updated_process_run) 
    {
       header('location: Admin_Show_Product.php');
    }
    else
    {
        echo "Erorrr";
    }

 }

?>