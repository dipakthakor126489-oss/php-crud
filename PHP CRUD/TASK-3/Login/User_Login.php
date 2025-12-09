
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Login</title>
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
  <div class="logo">User Login</div>
  <form action="User_Login_Backend.php" method="POST">
    <input type="text" name="Login_username" placeholder="Username" required>
   
    <input type="password" name="Login_password" placeholder="password" required>
    <button type="submit" name="User_Login_btn">Log in</button>
  </form>
  <div class="login-link">
    Have an account? <a href="../Frontend/User_Reg_Page.php">Sign up</a>
  </div>
</div>

</body>
</html>
