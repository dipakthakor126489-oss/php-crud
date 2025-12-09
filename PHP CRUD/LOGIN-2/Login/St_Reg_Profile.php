<?php
        session_start();
        include("../Home_Page/Header.php");
        include("../Connection/connection.php");

        $Student_id = $_SESSION['Student'];

        $Select_process = "SELECT * FROM `login_st_reg` where `st_name`='$Student_id' ";

        $Select_process_run = mysqli_query($conn,$Select_process);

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

        <h2>Profile Details <?php echo $_SESSION['Student']; ?></h2>
            <?php
         while ($result = mysqli_fetch_assoc($Select_process_run)) 
         {
        ?>
        <div class="profile-data">
            <p><strong>Student ID:</strong> <?php echo $result['st_id']; ?></p>
            <p><strong>Name:</strong> <?php echo $result['st_name']; ?></p>
            <p><strong>Email:</strong> <?php echo $result['st_email']; ?></p>
            <p><strong>Mobile Number:</strong> <?php echo $result['st_mobno']; ?></p>
            <p><strong>Address:</strong> <?php echo $result['st_address']; ?></p>
            <p><strong>City:</strong> <?php echo $result['st_city']; ?></p>
            <p><strong>College Name:</strong> <?php echo $result['st_clgname']; ?></p>
            <p><strong>Password:</strong> <?php echo $result['st_password']; ?></p>
        </div>
        <form action="St_Update_Profile.php" method="post">
        <button type="submit" class="btn btn-success">Update Profile</button>
    </form>
    <?php } ?>

    </div>


<?php include("../Home_Page/Footer.php"); ?>
