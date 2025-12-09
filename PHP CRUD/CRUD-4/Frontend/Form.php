<!DOCTYPE html>
<html>
<head>
  <title>Student Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    form {
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 300px;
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
  <form action="Form_Backend.php" method="post">
    <h2>Student Information Form</h2>
    <label for="name">Student Name:</label><br>
    <input type="text" id="name" name="student_name" required><br><br>
   
    <label for="subject">Email Address:</label><br>
    <input type="email" id="subject" name="student_email" required><br><br>

    <label for="address">Address:</label><br>
    <textarea id="address" name="student_address" rows="4" cols="30" required></textarea><br><br>

    <label for="subject">Subject:</label><br>
    <input type="text" id="subject" name="student_subject" required><br><br>

    <input type="submit" name="student_btn"  value="Submit">
  </form>
</body>
</html>
