<?php 

 include("Principal_Header.php");  
 include("../Connection/Connection.php");

 if (isset($_POST['Updated_btn'])) 
 {
   //  echo "dojoidf";

   $Upadated_pri_id = $_POST['Upadated_pri_id'];

   $Select_process = "SELECT * FROM `reg_principal` WHERE `pri_id`='$Upadated_pri_id'";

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
    <title>Principal Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="card shadow-lg p-4 " style="width: 400px;margin-top: 5%;">
            <h3 class="text-center">Principal Registration</h3>
            <hr>
            <form action="Principal_Update_Backend.php" method="POST">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="Upd_Prin_id" class="form-control" value="<?php echo $result['pri_id']; ?>" placeholder="Enter your id" required>
                    <input type="text" name="Upd_Prin_name" class="form-control" value="<?php echo $result['pri_name']; ?>" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="Upd_Prin_email" class="form-control" value="<?php echo $result['pri_email']; ?>" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="Upd_Prin_phoneno" maxlength="10" class="form-control" value="<?php echo $result['pri_phoneno']; ?>" placeholder="Enter your phone number" required>
                </div>
                <div class="form-group">
                    <label>College Name</label>
                    <input type="text" name="Upd_Prin_clgname" class="form-control" value="<?php echo $result['pri_clgname']; ?>" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="Upd_Prin_password" class="form-control" value="<?php echo $result['pri_password']; ?>" placeholder="Enter your password" required>
                </div>
               
               
                <button type="submit" name="Upd_Principal_btn" class="btn btn-primary btn-block">Add Principal</button>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html><br><br>

<?php
 include("Principal_Footer.php");
?>