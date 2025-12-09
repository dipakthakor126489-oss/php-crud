<?php
  include("../Home_Page/Header.php");   
  include("../Connection/Connection.php");

  if (isset($_POST['Updated_btn'])) 
  {
    // echo "svcko";
    $Upadated_con_id = $_POST['Upadated_con_id'];

    $Select_process = "SELECT * FROM `contact_reg` where `con_id`='$Upadated_con_id' ";

    $Select_process_run = mysqli_query($conn,$Select_process);

    $row = mysqli_fetch_assoc($Select_process_run);
  // print_r($row);

  }
  
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Contact Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="card shadow-lg p-4" style="width: 400px;">
            <h3 class="text-center">Contact Update </h3>
            <hr>
            <form action="../Backend/Contact_Update_Backend.php" method="POST">
                <div class="form-group">
                    <label>Name</label>
                    <input type="hidden" name="Upd_id" value="<?php echo $row['con_id']; ?>">
                    <input type="text" name="Upd_name" class="form-control" value="<?php echo $row['con_name']; ?>" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="Upd_email" class="form-control" value="<?php echo $row['con_email']; ?>" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="Upd_phoneno" maxlength="10" class="form-control" value="<?php echo $row['con_phoneno']; ?>" placeholder="Enter your phone number" required>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="Upd_address" class="form-control" value="<?php echo $row['con_address']; ?>" placeholder="Enter your address" required>
                </div>
               
               
                <button type="submit" name="Add_Update_btn" class="btn btn-primary btn-block">Update Contact</button>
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