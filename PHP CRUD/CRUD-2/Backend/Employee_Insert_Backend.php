<?php
  include("../Connection/connection.php");

  if (isset($_POST['Add_Employee_btn'])) 
  {
    // echo "fdokdo";

    $Employee_name =$_POST['Employee_name'];
    $Employee_email =$_POST['Employee_email'];
    $Employee_design =$_POST['Employee_design'];
    $Employee_salary =$_POST['Employee_salary'];
    $Employee_depart =$_POST['Employee_depart'];

    // echo $Employee_name,"<br>",$Employee_email,"<br>",$Employee_design,"<br>",$Employee_salary,"<br>",$Employee_depart,"<br>";

    $Insert_process = "INSERT INTO `employee`(`employee_name`, `employee_email`, `employee_design`, `employee_salary`, `employee_depart`) 
     VALUES ('$Employee_name','$Employee_email','$Employee_design','$Employee_salary','$Employee_depart')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) 
    {
        header('location: Employee_Select.php');
    }
    else
    {
        header('location: Employee_Select.php');
    }

  }

?>