<?php
        session_start();
        include("../Connection/connection.php");
        include("../User/User_Header.php");

        $User_id = $_SESSION['User'];

        $Select_process = "SELECT * FROM `user_tbl` where `user_id`='$User_id' ";

        $Select_process_run = mysqli_query($conn,$Select_process);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        text-align: center;
    }

    .container {
        margin-top: 5%;
        max-width: 500px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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
        <h2>Profile Details <?php echo $_SESSION['User']; ?></h2>
        <?php
         while($result = mysqli_fetch_assoc($Select_process_run))
         {
        ?>
        <div class="profile-data">
            <p><strong>User ID:</strong> <?php echo $result['user_id']; ?></p>
            <p><strong>User Name:</strong> <?php echo $result['user_name']; ?></p>
            <p><strong>User Email:</strong> <?php echo $result['user_email']; ?></p>
            <p><strong>User Password:</strong> <?php echo $result['user_password']; ?></p>
            <p><strong>User Address:</strong> <?php echo $result['user_address']; ?></p>
        </div>
        <?php
         }                              
        ?>
                <form action="User_Profile_Update.php" method="post">
                <button type="submit" class="btn btn-danger">Update Profile</button>
            </form>
    </div>
    <?php include("../User/User_Footer.php"); ?>
</body>

</html>