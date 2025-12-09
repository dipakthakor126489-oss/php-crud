<?php
 
 include("../../Connection/connection.php");

 if (isset($_POST['Add_Product_btn'])) 
 {
    // echo "samomso";

    $Pr_name = $_POST['Pr_name'];
    $Pr_price = $_POST['Pr_price'];
    $Pr_descri = $_POST['Pr_descri'];
    $Pr_company = $_POST['Pr_company'];
    $Pr_exdate = $_POST['Pr_exdate'];

    $Insert_process = "INSERT INTO `pr_product`(`pr_name`, `pr_price`, `pr_descri`, `pr_company`, `pr_exdate`) 
    VALUES ('$Pr_name','$Pr_price','$Pr_descri','$Pr_company','$Pr_exdate')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) 
    {
        header('location:../Product_Select.php');
    } 
    else 
    {
        header('location:../Product_Select.php');
    }
    
 }

?>