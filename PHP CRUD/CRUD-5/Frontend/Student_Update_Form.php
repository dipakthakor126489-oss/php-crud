<?php
  include("../Connection/connection.php");
  
  if (isset($_POST['Updated_btn'])) 
  {
    // echo"dhsua";
    $Updated_id =$_POST['Updated_id'];

    $Update_process = "SELECT * FROM `stu_registration` WHERE `stu_id`='$Updated_id'";

    $Update_process_run = mysqli_query($conn,$Update_process);

  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f1f8e9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .form-container {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            text-align: center;
            color: #33691e;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #558b2f;
        }

        input,
        textarea {
            padding: 12px;
            border: 2px solid #c5e1a5;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #7cb342;
            box-shadow: 0 0 5px rgba(124, 179, 66, 0.5);
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background-color: #558b2f;
            color: white;
            font-weight: bold;
            font-size: 1.1rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #33691e;
        }

        @media (max-width: 600px) {
            .form-container {
                padding: 20px;
            }

            h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
   <?php
    while( $result = mysqli_fetch_assoc($Update_process_run))
    {
   ?>
    <div class="form-container">
        <h2>Student Registration</h2>
        <form action="Student_Update_Backend.php" method="POST">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="Upd_stu_id" value="<?php echo $result['stu_id']?>">
                <input type="text" id="name" name="Upd_stu_name" value="<?php echo $result['stu_name']?>" placeholder="Enter full name" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="Upd_stu_email" value="<?php echo $result['stu_email']?>" placeholder="Enter email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="Upd_stu_password" value="<?php echo $result['stu_password']?>" placeholder="Enter password" required>
            </div>

            <div class="form-group">
                <label for="address">Full Address</label>
                <textarea id="address" name="Upd_stu_address" value="" placeholder="Enter address" rows="3" required><?php echo $result['stu_address']?></textarea>
            </div>

            <div class="form-group">
                <label for="pincode">Pincode</label>
                <input type="text" id="pincode" name="Upd_stu_pincode" value="<?php echo $result['stu_pincode']?>" placeholder="6-digit pincode" required>
            </div>

            <button type="submit" name="Update_btn" class="submit-btn">Update</button>
        </form>
    </div>
    <?php
    }
    ?>

</body>
</html>
