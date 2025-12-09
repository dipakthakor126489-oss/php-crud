<?php 

 include("Student_Header.php");  
 include("../Connection/Connection.php");

 if (isset($_POST['Updated_btn'])) 
 {
   //  echo "dojoidf";

   $Upadated_stu_id = $_POST['Upadated_stu_id'];

   $Select_process = "SELECT * FROM `reg_student` WHERE `stu_id`='$Upadated_stu_id'";

   $Select_process_run = mysqli_query($conn,$Select_process);

   $result = mysqli_fetch_assoc($Select_process_run);
   // print_r($result);

 }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Studnet Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="card shadow-lg p-4 " style="width: 400px;margin-top: 5%;">
            <h3 class="text-center">Studnet Registration</h3>
            <hr>
            <form action="Student_Update_Backend.php" method="POST">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="Upd_Stu_id" class="form-control" value="<?php echo $result['stu_id']; ?>" placeholder="Enter your username" required>
                    <input type="text" name="Upd_Stu_name" class="form-control" value="<?php echo $result['stu_name']; ?>" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="Upd_Stu_email" class="form-control" value="<?php echo $result['stu_email']; ?>" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="Upd_Stu_phoneno" maxlength="10" class="form-control" value="<?php echo $result['stu_phoneno']; ?>" placeholder="Enter your phone number" required>
                </div>
                <div class="form-group">
                    <label>College Name</label>
                    <input type="text" name="Upd_Stu_clgname" class="form-control" value="<?php echo $result['stu_clgname']; ?>" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="Upd_Stu_password" class="form-control" value="<?php echo $result['stu_password']; ?>" placeholder="Enter your password" required>
                </div>
               
               
                <button type="submit" name="Update_Student_btn" class="btn btn-primary btn-block">Update Studnet</button>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html><br><br>

<?php
 include("Student_Footer.php");
?>