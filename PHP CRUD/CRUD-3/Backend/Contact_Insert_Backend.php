<?php
 
 include("../Connection/Connection.php");

 if (isset($_POST['Add_Contact_btn'])) 
 {
    // echo"wfdk";

    $Contact_name = $_POST['Contact_name'];
    $Contact_email = $_POST['Contact_email'];
    $Contact_phoneno = $_POST['Contact_phoneno'];
    $con_address = $_POST['Contact_address'];

    $Insert_process = "INSERT INTO `contact_reg`(`con_name`, `con_email`, `con_phoneno`, `con_address`) 
    VALUES ('$Contact_name','$Contact_email','$Contact_phoneno','$con_address')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) 
    {
        header('location:Contact_Select.php');
    }
    else
    {
        header('location:Contact_Select.php');
    }

 }

?>