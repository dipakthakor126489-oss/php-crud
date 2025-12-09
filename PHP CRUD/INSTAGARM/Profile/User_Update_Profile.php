<?php
        session_start();
        include("../Connection/connection.php");

        $User_id = $_SESSION['User'];

        $Select_process = "SELECT * FROM `instagram` where `user_id`='$User_id' ";

        $Select_process_run = mysqli_query($conn,$Select_process);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Profile</title>

    <!-- Bootstrap CDN link yahan add karo -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Arial', sans-serif;
}

@keyframes gradientAnimation {
    0% {
        background-position: 0% 50%;
    }

    50% {
        background-position: 100% 50%;
    }

    100% {
        background-position: 0% 50%;
    }
}

body {
    text-align: center;
    background: linear-gradient(135deg, #00bcd4, #8e2de2, #ff9800, #4caf50, #f44336, #3f51b5, #9c27b0);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    color: #333;
    background-size: 400% 400%;
    animation: gradientAnimation 15s ease infinite;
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

.buttons {
    margin-top: 20px;
}

.btn {
    display: inline-block;
    padding: 12px 25px;
    margin: 5px;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.3s ease;
    text-align: center;
}

.btn.active {
    background-color: #4CAF50;
    color: white;
}

.btn.active:hover {
    background-color: #45a049;
}

.btn.inactive {
    background-color: #f44336;
    color: white;
}

.btn.inactive:hover {
    background-color: #e53935;
}

.btn:hover {
    transform: translateY(-3px);
}
.btn-group-form {
    margin-left: 32%;
      display: flex;
      gap: 5px;
      margin-top: 15px;
    }
</style>

</head>

<body>
    <div class="container">

        <h2>User Profile <?php echo $_SESSION['User']; ?></h2>
        <?php
         while ($result = mysqli_fetch_assoc($Select_process_run)) 
         {
        ?>
        <div class="profile-data">
        <form action="User_Update_Profile_Backend.php" method="post">
    
            <p><strong>User ID:</strong> <input type="text" name="Upd_Pro_id" value="<?php echo $result['user_id']; ?>" > </p>
            <p><strong>User Name:</strong> <input type="text" name="Upd_Pro_name" value="<?php echo $result['user_name']; ?>" > </p>
            <p><strong>User Email:</strong> <input type="text" name="Upd_Pro_email" value="<?php echo $result['user_email']; ?>" > </p>
            <p><strong>User Password:</strong> <input type="text" name="Upd_Pro_password" value="<?php echo $result['user_password']; ?>" > </p>
        </div>
        <div class="btn-group-form">
          <button type="submit" name="Update_Profile_btn" class="btn btn-success">Update Profile</button>
        </form>
      </div>
        <?php 
         } 
        ?>

    </div>