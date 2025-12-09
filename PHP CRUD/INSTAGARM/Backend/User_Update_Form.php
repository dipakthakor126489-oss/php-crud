<?php
 include("../Connection/connection.php");

 if (isset($_POST['Updated_btn'])) 
 {
    // echo "dsno";
    $Updated_id =$_POST['Updated_id'];

    $Update_process = "SELECT * FROM `instagram` WHERE `user_id`='$Updated_id'";

    $Update_process_run = mysqli_query($conn,$Update_process);

 }
 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Instagram Signup</title>
  <style>
    body {
      background-color: #fafafa;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .signup-container {
      background: #fff;
      border: 1px solid #dbdbdb;
      padding: 40px;
      width: 350px;
      text-align: center;
    }

    .logo {
      font-size: 36px;
      font-weight: bold;
      margin-bottom: 30px;
      color: #262626;
    }

    input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      background: #fafafa;
      border: 1px solid #dbdbdb;
      border-radius: 3px;
    }

    button {
      width: 100%;
      padding: 10px;
      background-color: #3897f0;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 3px;
      margin-top: 10px;
      cursor: pointer;
    }

    .login-link {
      margin-top: 20px;
      font-size: 14px;
    }

    .login-link a {
      color: #3897f0;
      text-decoration: none;
    }
  </style>
</head>
<body>

<div class="signup-container">
  <div class="logo">Instagram</div>
  <form action="User_Update_Form_Backend.php" method="POST">
    <?php
     while ($row = mysqli_fetch_assoc($Update_process_run))
     {
    ?>
    <input type="hidden" name="Update_id" value="<?php echo $row['user_id']; ?>" placeholder="id" required>
    <input type="text" name="Update_username" value="<?php echo $row['user_name']; ?>" placeholder="Username" required>
    <input type="email" name="Update_email" value="<?php echo $row['user_email']; ?>" placeholder="Email" required>
    <input type="password" name="Update_password" value="<?php echo $row['user_password']; ?>" placeholder="Password" required>
    <?php 
     }
    ?>
    <button type="submit" name="Updated_btn">Update</button>
  </form>
  <div class="login-link">
    Have an account? <a href="#">Log in</a>
  </div>
</div>

</body>
</html>

