<?php
 include("../Connection/connection.php");
 include("User_Header.php");

 if (isset($_POST['Updated_btn'])) 
 {
    // echo "sajis";
    $Updated_id =$_POST['Updated_id'];

    $Update_process = "SELECT * FROM `user_tbl` where `user_id`='$Updated_id'";

    $Update_process_run = mysqli_query($conn,$Update_process);
   
 }
 


?>
<!DOCTYPE html>
<html>
<head>
  <title>User Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      height: 100vh;
    }
    form {
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 400px;
      margin-top: 5%;
      margin-bottom: 5%;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    label {
      font-weight: bold;
    }
    input[type="text"],
    input[type="email"],
    input[type="password"],

    textarea {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    input[type="submit"] {
      width: 100%;
      background-color: #4CAF50;
      color: white;
      padding: 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }
    input[type="submit"]:hover {
      background-color: #45a049;
    }
  </style>
</head>
<body>
  <center>

  <form action="User_Update_Backend_Form.php" method="post">
    <h2>Update User Form</h2>
    <?php
     while($result = mysqli_fetch_assoc($Update_process_run))
     {
    ?>
    <label for="name">User Name:</label><br>
    <input type="text" name="Upd_User_id" value="<?php echo $result['user_id']; ?>" id="">
    <input type="text" id="name" name="Upd_User_name" value="<?php echo $result['user_name']; ?>" required><br><br>
   
    <label for="subject">Email Address:</label><br>
    <input type="email" id="subject" name="Upd_User_email" value="<?php echo $result['user_email']; ?>" required><br><br>

    <label for="password">Password:</label><br>
    <input type="password" name="Upd_User_password" id="" value="<?php echo $result['user_password']; ?>" required><br><br>

    <label for="address">Address:</label><br>
    <textarea id="address" name="Upd_User_address" rows="4" cols="30" required><?php echo $result['user_address']; ?></textarea><br><br>


    <input type="submit" name="Upd_User_btn"  value="Update">
    <?php
     }
    ?>
  </form>
</body>
</html>
</center>
<br>

<?php
 include("User_Footer.php");
?> 