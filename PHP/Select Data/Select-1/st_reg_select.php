<?php
  
  include("connection.php");

  $Select ="SELECT * FROM `st_reg`";

  $Select_run = mysqli_query($conn,$Select);

//    $row=mysqli_fetch_assoc($Select_run);
//    print_r($row);

?>
<center>
   <table border="1px" width="100%">
        <tr style="text-align: center;">
            <th>Id</th>
            <th>Username</th>
            <th>Email</th>
            <th>Mobile Number</th>
            <th>Password</th>
            <th>Gender</th>
            <th>City</th>
        </tr>
        <?php 
          while($row=mysqli_fetch_assoc($Select_run)) 
          {
        ?>
        <tr style="text-align: center;">
            <td><?php echo $row['st_reg_id']  ?></td>
            <td><?php echo $row['st_reg_username']  ?></td>
            <td><?php echo $row['st_reg_email']  ?></td>
            <td><?php echo $row['st_reg_mob']  ?></td>
            <td><?php echo $row['st_reg_password']  ?></td>
            <td><?php echo $row['st_reg_gender']  ?></td>
            <td><?php echo $row['st_reg_city']  ?></td>
        </tr>
        <?php
          }
        ?>

   </table>

</center>