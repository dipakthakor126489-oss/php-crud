<?php

  include("connection.php");
 
  if (isset($_POST['registration_btn'])) {
    // echo "sioachioh";

    $registration_username =$_POST['registration_username'];
    $registration_email =$_POST['registration_email'];
    $registration_number =$_POST['registration_number'];
    $registration_password =$_POST['registration_password'];
    $registration_gender =$_POST['registration_gender'];
    $registration_city =$_POST['registration_city'];

    echo"$registration_username","<br>";
    echo"$registration_email","<br>";
    echo"$registration_number","<br>";
    echo"$registration_password","<br>";
    echo"$registration_gender","<br>";
    echo"$registration_city","<br>";


    $Insert_process = "INSERT INTO `st_reg`(`st_reg_username`, `st_reg_email`, `st_reg_mob`, `st_reg_password`, `st_reg_gender`, `st_reg_city`) 
           VALUES ('$registration_username','$registration_email','$registration_number',
           '$registration_password','$registration_gender','$registration_city')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);
    
    echo"<br>";

    if ($Insert_process_run) 
    {
      header('location: st_reg_select.php');
    }
    else
    {
        echo "Error";
    }


  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  
  <center><br>
    <table border="1" width="100%">
        <tr style="text-align: center;">
            <th>Username</th>
            <th>Email</th>
            <th>Mobile Number</th>
            <th>Password</th>
            <th>Gender</th>
            <th>City</th>
        </tr>
        <tr style="text-align: center;">
            <td><?php echo"$registration_username"; ?></td>
            <td><?php echo"$registration_email"; ?></td>
            <td><?php echo"$registration_number"; ?></td>
            <td><?php echo"$registration_password"; ?></td>
            <td><?php echo"$registration_gender"; ?></td>
            <td><?php echo"$registration_city"; ?></td>
        </tr>
    </table>
  </center>
    
</body>
</html>