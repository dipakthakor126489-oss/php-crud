<?php
 include("../../Connection/connection.php");
 
 if (isset($_POST['Product_btn'])) 
 {
    // echo "djhi";

    $Product_name =$_POST['Product_name'];
    $Product_descri =$_POST['Product_descri'];
    $Product_price =$_POST['Product_price'];
    $Product_date =$_POST['Product_date'];

    $Insert_process = "INSERT INTO `product_tbl`(`pro_name`, `pro_descri`, `pro_price`, `pro_date`) 
    VALUES ('$Product_name','$Product_descri','$Product_price','$Product_date')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) 
    {
       header('location: Admin_Show_Product.php');
    }
    else
    {
        echo "Erorrr";
    }


 }

?>