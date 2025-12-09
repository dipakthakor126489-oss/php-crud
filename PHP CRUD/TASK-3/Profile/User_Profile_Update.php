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
            <form action="User_Update_Profile_Backend.php" method="post">
                <p><strong>User ID:</strong> <input type="text" name="Upd_id" value="<?php echo $result['user_id']; ?>"
                        id=""> </p>
                <p><strong>User Name:</strong> <input type="text" name="Upd_name"
                        value="<?php echo $result['user_name']; ?>" id=""> </p>
                <p><strong>User Email:</strong> <input type="text" name="Upd_email"
                        value="<?php echo $result['user_email']; ?>" id=""> </p>
                <p><strong>User Password:</strong> <input type="text" name="Upd_password"
                        value="<?php echo $result['user_password']; ?>" id=""></p>
                <p><strong>User Address:</strong> <input type="text" name="Upd_address"
                        value="<?php echo $result['user_address']; ?>" id=""> </p>
                
                        <button type="submit" name="Upd_Profile_btn" class="btn btn-danger">Update Profile</button>

        </div>

        <?php
         }                              
        ?>

    </div>
    </form>

    <?php include("../User/User_Footer.php"); ?>
</body>

</html>