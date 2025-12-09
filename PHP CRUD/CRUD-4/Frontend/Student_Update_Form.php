<?php
 
  include("../Connection/connection.php");
 
  if (isset($_POST['Updated_btn'])) 
  {
    // echo "sdhc";

    $Update_process = "SELECT * FROM `crud_sttt`";

    $Update_process_run = mysqli_query($conn,$Update_process);

  }

?>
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
  <form action="Student_Update_Form_Backend.php" method="post">
    <h2>Update Student Information Form</h2>

    <?php
     while($result = mysqli_fetch_assoc($Update_process_run))
     {
    ?>


    <label for="name">Student Name:</label><br>
    <input type="text" name="Upd_student_id" id="" value="<?php echo $result['st_id']; ?>"  >
    <input type="text" id="name" name="Upd_student_name" value="<?php echo $result['st_name']; ?>" required><br><br>
   
    <label for="subject">Email Address:</label><br>
    <input type="email" id="subject" name="Upd_student_email" value="<?php echo $result['st_email']; ?>" required><br><br>

    <label for="address">Address:</label><br>
    <textarea id="address" name="Upd_student_address" rows="4" cols="30"  required><?php echo $result['st_address']; ?></textarea><br><br>

    <label for="subject">Subject:</label><br>
    <input type="text" id="subject" name="Upd_student_subject" value="<?php echo $result['st_subject']; ?>" required><br><br>

    <input type="submit" name="Upd_student_btn"  value="Submit">
    <?php
     }
    ?>
  </form>
</body>
</html>
