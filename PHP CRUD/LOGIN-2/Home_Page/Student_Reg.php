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
        <div class="card shadow-lg p-4 " style="width: 400px;margin-top: 20%;">
            <h3 class="text-center">Student Registration</h3>
            <hr>
            <form action="St_Reg_Insert_Backend.php" method="POST">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="St_name" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="St_email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="St_phoneno" maxlength="10" class="form-control" placeholder="Enter your phone number" required>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="St_address" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="St_city" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>College Name</label>
                    <input type="text" name="St_clg" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="St_password" class="form-control" placeholder="Enter your password" required>
                </div>
               
               
                <button type="submit" name="Add_Student_btn" class="btn btn-primary btn-block">Add Student</button>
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