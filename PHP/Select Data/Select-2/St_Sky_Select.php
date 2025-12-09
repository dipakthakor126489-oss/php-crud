<?php
 
  include("connection.php");

  $Select_process = "SELECT * FROM `st_sky`";

  $Select_process_run = mysqli_query($conn,$Select_process);

//   $row=mysqli_fetch_assoc($Select_process_run);
//   print_r($row);

?>

<center>
    <table border="1px" width="100%">
        <tr style="text-align: center;">
            <th>Id</th>
            <th>Username</th>
            <th>Email</th>
            <th>Password</th>
        </tr>
        <?php
         while($row=mysqli_fetch_assoc($Select_process_run))
         {
        ?>
        <tr style="text-align: center;" >
            <td><?php echo $row['st_sky_id'] ?></td>
            <td><?php echo $row['st_sky_username'] ?></td>
            <td><?php echo $row['st_sky_email'] ?></td>
            <td><?php echo $row['st_sky_password'] ?></td>
        </tr>
        <?php
         }
        ?>
    </table>
</center>