<?php
        session_start();
        include("../Connection/connection.php");
        include("../Home_Page\Header.php");

        $Student_id = $_SESSION['Student'];

        $Select_process = "SELECT * FROM `student_tbl` where `st_id`='$Student_id' ";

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
    <form action="Student_Profile_Update_Backend.php" method="post">

        <h2>Profile Details <?php echo $_SESSION['Student']; ?></h2>
        <?php
         while($result = mysqli_fetch_assoc($Select_process_run))
         {
        ?>
        <div class="profile-data">
            <p><strong>User ID:</strong> <input type="text" name="Upd_id" value="<?php echo $result['st_id']; ?> "id="">  </p>
            <p><strong>User Name:</strong> <input type="text" name="Upd_name" value="<?php echo $result['st_name']; ?>"  id=""> </p>
            <p><strong>User Email:</strong> <input type="text" name="Upd_email" value="<?php echo $result['st_email']; ?>" id=""> </p>
            <p><strong>User Password:</strong> <input type="text" name="Upd_password" value="<?php echo $result['st_password']; ?>" id=""> </p>
        </div>
        <?php
         }                              
        ?>
                <button type="submit" name="Upd_Profile" class="btn btn-danger">Update Profile</button>
            </form>
    </div>
</body>

</html>