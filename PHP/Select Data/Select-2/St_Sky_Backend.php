<?php
 
  include("connection.php");

  if (isset($_POST['registration_btn'])) 
  {
    // echo"sdjkcgi";

    $registration_username =$_POST['registration_username'];
    $registration_email =$_POST['registration_email'];
    $registration_password =$_POST['registration_password'];

    $Insert_process = "INSERT INTO `st_sky`(`st_sky_username`, `st_sky_email`, `st_sky_password`) 
         VALUES ('$registration_username','$registration_email','$registration_password')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) 
    {
        header('location: St_Sky_Select.php');
    }
    else 
    {
        echo "Eroor";
    }


  }
?>