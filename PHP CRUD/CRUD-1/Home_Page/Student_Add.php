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
            <h3 class="text-center">Student Registration</h3>
            <hr>
            <form action="../Backend/Student_Insert_Backend.php" method="POST">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="student_name" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="student_email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="tel" maxlength="10" name="student_mob" class="form-control" placeholder="Enter your mobile number" required>
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="student_subject" class="form-control" placeholder="Enter your subject" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="student_password" class="form-control" placeholder="Enter your password" required>
                </div>
               
                <button type="submit" name="Add_student_btn" class="btn btn-primary btn-block">Add Student</button>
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