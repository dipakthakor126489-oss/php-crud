<?php
 
  include('conection.php');

  if (isset($_POST['registration_btn'])) 
  {
    // echo "asdiofh9is";

    $registration_username =$_POST['registration_username'];
    $registration_email =$_POST['registration_email'];
    $registration_password =$_POST['registration_password'];

    $Insert_Data_process = "INSERT INTO `student_reg`(`student_reg_username`, `student_reg_email`, `student_reg_password`) 
                       VALUES ('$registration_username','$registration_email','$registration_password')";

    $Insert_Data_Process_run =mysqli_query($conn,$Insert_Data_process);

    if ($Insert_Data_Process_run) 
    {
      echo "Data Added";
    }
    else
    {
      echo "Error";
    }



  }

?>