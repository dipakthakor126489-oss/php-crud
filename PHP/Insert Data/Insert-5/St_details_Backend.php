<?php
 
  include("connection.php");

  if (isset($_POST['registration_btn'])) {
    // echo "slkhosncon";

    $registration_username =$_POST['registration_username'];
    $registration_email =$_POST['registration_email'];
    $registration_number =$_POST['registration_number'];
    $registration_password =$_POST['registration_password'];

    echo "$registration_username";echo"<br>";
    echo "$registration_email";echo"<br>";
    echo "$registration_number";echo"<br>";
    echo "$registration_password";echo"<br>";


    $Insert_process = "INSERT INTO `st_details`(`st_details_username`, `st_details_email`, `st_details_mob`, `st_details_password`) 
                            VALUES ('$registration_username','$registration_email','$registration_number','$registration_password')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) {
        echo "Data Added";
    }
    else
    {
        echo "Erorr";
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

  <center>
     <br>
    <table border="1" width="100%" >
        <tr>
            <th>Username</th>
            <th>Email</th>
            <th>Mobile Number</th>
            <th>Password</th>
        </tr>

        <tr>
            <td><?php echo"$registration_username" ?></td>
            <td><?php echo"$registration_email" ?></td>
            <td><?php echo"$registration_number" ?></td>
            <td><?php echo"$registration_password" ?></td>
        </tr>

    </table>

  </center>
    
</body>
</html>