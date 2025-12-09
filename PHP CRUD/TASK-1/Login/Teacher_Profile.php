<?php
  session_start();
  include("../Connection/connection.php");
  include("../Home_Page/Header.php");

  $Login_name = $_SESSION['Teacher'];
  
  $Select_process = "SELECT * FROM `teacher_reg` WHERE `tea_name`='$Login_name' ";

  $Select_process_run = mysqli_query($conn,$Select_process);

  $result = mysqli_fetch_assoc($Select_process_run);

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
        <h2>Profile Details <?php echo $_SESSION['Teacher']; ?></h2>
        <div class="profile-data">
            <p><strong>Student ID:</strong> <?php echo $result['tea_id']; ?></p>
            <p><strong>Name:</strong> <?php echo $result['tea_name']; ?></p>
            <p><strong>Email:</strong> <?php echo $result['tea_email']; ?></p>
            <p><strong>Mobile Number:</strong> <?php echo $result['tea_phoneno']; ?></p>
            <p><strong>Education:</strong> <?php echo $result['tea_edu']; ?></p>
            <p><strong>Subject:</strong> <?php echo $result['tea_sub']; ?></p>
            <p><strong>Class:</strong> <?php echo $result['tea_class']; ?></p>
            <p><strong>College Name:</strong> <?php echo $result['tea_clgname']; ?></p>
            <p><strong>College Address:</strong> <?php echo $result['tea_clgaddress']; ?></p>
            <p><strong>Teacher Address:</strong> <?php echo $result['tea_address']; ?></p>
            <p><strong>Password:</strong> <?php echo $result['tea_password']; ?></p>


        </div>
    </div>
<?php include("../Home_Page/Footer.php"); ?>
</body>
</html>