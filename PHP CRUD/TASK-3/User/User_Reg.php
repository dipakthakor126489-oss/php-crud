<?php
 include("User_Header.php");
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

  <form action="User_Reg_Backend.php" method="post">
    <h2>User Registration</h2>
    <label for="name">User Name:</label><br>
    <input type="text" id="name" name="User_name" required><br><br>
   
    <label for="subject">Email Address:</label><br>
    <input type="email" id="subject" name="User_email" required><br><br>

    <label for="password">Password:</label><br>
    <input type="password" name="User_password" id="" required><br><br>

    <label for="address">Address:</label><br>
    <textarea id="address" name="User_address" rows="4" cols="30" required></textarea><br><br>


    <input type="submit" name="User_btn"  value="Submit">
  </form>
</body>
</html>
</center>
<br>

<?php
 include("User_Footer.php");
?>