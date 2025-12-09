<?php
  include("../Home_Page/Header.php");
  include("../Connection/connection.php");
   
  if (isset($_POST['Updated_btn'])) 
  {
    //  echo "xzjcn";
    $Upadated_emp_id = $_POST['Upadated_emp_id'];

    $Updated_process = "SELECT * FROM `employee` WHERE `employee_id`='$Upadated_emp_id'";

    $Updated_process_run = mysqli_query($conn,$Updated_process);
    
    $result = mysqli_fetch_assoc($Updated_process_run);
    // print_r($result);
  }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Student Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="card shadow-lg p-4" style="width: 400px;">
            <h3 class="text-center">Update Employee Data</h3>
            <hr>
            <form action="../Backend/Employee_Update_Backend.php" method="POST">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="Update_emp_id" value="<?php echo $result['employee_id'] ?>">
                    <input type="text" name="Update_emp_name" value="<?php echo $result['employee_name'] ?>" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="Update_emp_email" value="<?php echo $result['employee_email'] ?>" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Designation</label>
                    <input type="text" name="Update_emp_design" value="<?php echo $result['employee_design'] ?>" class="form-control" placeholder="Enter your designation" required>
                </div>
                <div class="form-group">
                    <label>Salary</label>
                    <input type="text" name="Update_emp_salary" value="<?php echo $result['employee_salary'] ?>" class="form-control" placeholder="Enter your salary" required>
                </div>
                <div class="form-group">
                    <label>Department</label>
                    <input type="text" name="Update_emp_depart" value="<?php echo $result['employee_depart'] ?>" class="form-control" placeholder="Enter your department" required>
                </div>
               
                <button type="submit" name="Update_emp_btn" class="btn btn-primary btn-block">Update Employee</button>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html><br><br>

<?php
   include("../Home_Page/Footer.php"); 
?>
