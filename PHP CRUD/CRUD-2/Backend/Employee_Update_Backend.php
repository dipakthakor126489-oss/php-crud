<?php
 
  include("../Connection/connection.php");
 
 if (isset($_POST['Update_emp_btn'])) 
 {
    // echo "sdkjhc";

    $Upadate_emp_id = $_POST['Update_emp_id'];
    $Update_emp_name = $_POST['Update_emp_name'];
    $Update_emp_email = $_POST['Update_emp_email'];
    $Update_emp_design = $_POST['Update_emp_design'];
    $Update_emp_salary = $_POST['Update_emp_salary'];
    $Update_emp_depart = $_POST['Update_emp_depart'];
    
    $Update_process = "UPDATE `employee` SET `employee_name`='$Update_emp_name',`employee_email`='$Update_emp_email',
    `employee_design`='$Update_emp_design',`employee_salary`='$Update_emp_salary',
    `employee_depart`='$Update_emp_depart' WHERE `employee_id`='$Upadate_emp_id'";

    $Update_process_run = mysqli_query($conn,$Update_process);

    if ($Update_process_run) 
    {
        header('location: Employee_Select.php');
    }
    else
    {
        header('location: Employee_Select.php');
    }

 }
?>