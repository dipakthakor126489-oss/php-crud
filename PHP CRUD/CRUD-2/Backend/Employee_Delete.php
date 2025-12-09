<?php
  include("../Connection/connection.php");
  
  if (isset($_POST['Deleted_btn'])) 
  {
    // echo "sudagcuy";

    $Deleted_emp_id = $_POST['Deleted_emp_id'];

    $Delete_process = "DELETE FROM `employee` WHERE `employee_id`='$Deleted_emp_id'";

    $Delete_process_run = mysqli_query($conn,$Delete_process);

    if ($Delete_process_run) 
    {
        header('location: Employee_Select.php');
    }
    else
    {
        header('location: Employee_Select.php');
    }


  }

?>