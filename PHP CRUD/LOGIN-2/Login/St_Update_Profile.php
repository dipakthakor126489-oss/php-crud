<?php
  session_start();
  include("../Connection/connection.php");
  include("../Home_Page/Header.php");

  $Update = $_SESSION['Student'];

  $Update_process = "SELECT * FROM `login_st_reg` where `st_name`='$Update'";

  $Update_process_run = mysqli_query($conn,$Update_process);
 
  $result = mysqli_fetch_assoc($Update_process_run);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;

            background-color: #f4f4f4;
            text-align: center;
        }
        .container {
            max-width: 500px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin: auto;
        }
        .profile-data {
            margin-top: 20px;
            padding: 15px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .profile-data p {
            font-size: 16px;
            color: #333;
            border-bottom: 1px solid #ddd;
            padding: 8px 0;
        }
        .profile-data p:last-child {
            border-bottom: none;
        }
    </style>

</head>
<body>
    <div class="container">
    <form action="St_Update_Profile_Backend.php" method="post">

        <h2>Profile Details <?php echo $_SESSION['Student']; ?></h2>
        
        
        <div class="profile-data">
            <p><strong>Student ID:</strong> <input type="text" name="Upd_id" value="<?php echo $result['st_id']; ?>" id=""> </p>
            <p><strong>Name:</strong> <input type="text" name="Upd_name" value="<?php echo $result['st_name']; ?>" id="">  </p>
            <p><strong>Email:</strong> <input type="text" name="Upd_email" value="<?php echo $result['st_email']; ?>" id=""> </p>
            <p><strong>Mobile Number:</strong> <input type="text" name="Upd_mobno" value="<?php echo $result['st_mobno']; ?>" id=""> </p>
            <p><strong>Address:</strong> <input type="text" name="Upd_address" value="<?php echo $result['st_address']; ?>" id=""> </p>
            <p><strong>City:</strong> <input type="text" name="Upd_city" value="<?php echo $result['st_city']; ?>" id=""> </p>
            <p><strong>College Name:</strong> <input type="text" name="Upd_clgname" value="<?php echo $result['st_clgname']; ?>" id=""> </p>
            <p><strong>Password:</strong> <input type="text" name="Upd_password" value="<?php echo $result['st_password']; ?>" id=""> </p>
        </div>
        <button type="submit" name="Update_btn" class="btn btn-success">Updated</button>
    </form>

    </div>

<?php include("../Home_Page/Footer.php"); ?>
</body>
</html>