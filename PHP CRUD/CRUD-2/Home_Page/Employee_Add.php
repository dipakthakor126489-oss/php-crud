<?php
 include("Header.php");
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
            <h3 class="text-center">Employee Registration</h3>
            <hr>
            <form action="../Backend/Employee_Insert_Backend.php" method="POST">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="Employee_name" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="Employee_email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Designation</label>
                    <input type="text" name="Employee_design" class="form-control" placeholder="Enter your designation" required>
                </div>
                <div class="form-group">
                    <label>Salary</label>
                    <input type="text" name="Employee_salary" class="form-control" placeholder="Enter your salary" required>
                </div>
                <div class="form-group">
                    <label>Department</label>
                    <input type="text" name="Employee_depart" class="form-control" placeholder="Enter your department" required>
                </div>
               
                <button type="submit" name="Add_Employee_btn" class="btn btn-primary btn-block">Add Employee</button>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html><br><br>

<?php
 include("Footer.php");
?>