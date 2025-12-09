<?php
 include("../Home_Page/Header.php");
 include("../Connection/connection.php");

  if (isset($_POST['Updated_btn'])) {
    // echo "ycfuy";

    $Upadated_stu_id =$_POST['Upadated_stu_id'];

    $Update_process = "SELECT * FROM `student_data` where `st_id`='$Upadated_stu_id'";

    $Update_process_run = mysqli_query($conn,$Update_process);

    $result = mysqli_fetch_assoc($Update_process_run);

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
            <h3 class="text-center">Update Student Data</h3>
            <hr>
            <form action="Student_Update_Backend.php" method="POST">
                <div class="form-group">
                    <input type="hidden" name="Update_id" value="<?php echo $result['st_id']?>">
                    <label>Name</label>
                    <input type="text" name="Update_name" value="<?php echo $result['st_name']?>" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="Update_email" value="<?php echo $result['st_email']?>" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="tel" maxlength="10" name="Update_mob" value="<?php echo $result['st_mob']?>" class="form-control" placeholder="Enter your mobile number" required>
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="Update_subject" value="<?php echo $result['st_subject']?>" class="form-control" placeholder="Enter your subject" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="Update_password" value="<?php echo $result['st_password']?>" class="form-control" placeholder="Enter your password" required>
                </div>
               
                <button type="submit" name="Add_Update_btn" class="btn btn-primary btn-block">Update Student</button>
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