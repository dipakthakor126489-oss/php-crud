<?php
  session_start();
  include("../Connection/connection.php");
  
  if (isset($_POST['Login_btn'])) 
  {
    // echo "csom";
    $Login_email = $_POST['Login_email'];
    $Login_password = $_POST['Login_password'];

    $Login_process = "SELECT * FROM `login_st_reg` WHERE `st_email`='$Login_email' && `st_password`='$Login_password'";

    $Login_process_run = mysqli_query($conn,$Login_process);

    $result = mysqli_fetch_assoc($Login_process_run);

    if ($result) 
    {
       $_SESSION['Student'] = $result['st_name'];
       header('location:St_Reg_Profile.php');
    } 
    else 
    {
       echo "Error";
    }
    



  }

?>