<?php
 
  if(isset($_POST['Reg_btn']))
  {
    // echo "sfahhfhahf";

    $f_name =$_POST['f_name'];
    $m_name =$_POST['m_name'];
    $l_name =$_POST['l_name'];
    $course =$_POST['course'];
    $gender =$_POST['gender'];
    $phone =$_POST['phone'];
    $address =$_POST['address'];
    $email =$_POST['email'];
    $password =$_POST['password'];
    $re_type_password =$_POST['re-type_password'];

    echo "First Name is : ",$f_name ; echo"<br>";
    echo "Middle Name is : ",$m_name ; echo"<br>";
    echo "Last Name is : ",$l_name ; echo"<br>";
    echo "Course is : ",$course ; echo"<br>";
    echo "Gender is : ",$gender ; echo"<br>";
    echo "Phone Number is : ",$phone ; echo"<br>";
    echo "Current Address is : ",$address ; echo"<br>";
    echo "Email is : ",$email ; echo"<br>";
    echo "Password is : ",$password ; echo"<br>";
    echo "Re-Type Password is : ",$re_type_password ; echo"<br>";


  }
  

?>
<br>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

<center>

    <table border="1" >
        <tr>
            <th>First Name</th>
            <th>Middle Name</th>
            <th>Last Name</th>
            <th>Course </th>
            <th>Gender</th>
            <th>Phone Number</th>
            <th>Current Address</th>
            <th>Email</th>
            <th>Password</th>
            <th>Re-Type Password</th>
        </tr>
        <tr>
            <td><?php echo"$f_name";?></td>
            <td><?php echo"$m_name";?></td>
            <td><?php echo"$l_name";?></td>
            <td><?php echo"$course";?></td>
            <td><?php echo"$gender";?></td>
            <td><?php echo"$phone";?></td>
            <td><?php echo"$address";?></td>
            <td><?php echo"$email";?></td>
            <td><?php echo"$password";?></td>
            <td><?php echo"$re_type_password";?></td>


           

        </tr>

    </table>
    </center>

</body>

</html>