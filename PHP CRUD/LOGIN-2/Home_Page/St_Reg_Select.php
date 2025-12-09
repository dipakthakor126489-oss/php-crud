<?php
  session_start();
  include("Header.php");   
  include("../Connection/Connection.php");

  $Select_process = "SELECT * FROM `login_st_reg` ";

  $Select_process_run = mysqli_query($conn,$Select_process);

  // $result = mysqli_fetch_assoc($Select_process_run);
  // print_r($result);
  
?>

<center>
        <table class="table-primary" style="margin-top: 6%;">
        <table class="table text-center" style="width: 80%;">
                <thead>
                    <tr class="table-dark">
                        <th scope="table-primary">Id</th>
                        <th scope="table-primary">Name</th>
                        <th scope="table-primary">Email</th>
                        <th scope="table-primary">Phone Number</th>
                        <th scope="table-primary">Address</th>
                        <th scope="table-primary">City</th>
                        <th scope="table-primary">College Name</th>
                        <th scope="table-primary">Password</th>
                        <th scope="table-primary">Update</th>
                        <th scope="table-primary">Delete</th>
                    </tr>
                </thead>
                <?php
                  while($result = mysqli_fetch_assoc($Select_process_run)) 
                  {
                ?>
                <tbody>
                        <tr class="table-primary">
                            <th scope="result"><?php echo $result['st_id']; ?></th>
                            <td><?php echo $result['st_name']; ?></td>
                            <td><?php echo $result['st_email']; ?></td>
                            <td><?php echo $result['st_mobno']; ?></td>
                            <td><?php echo $result['st_address']; ?></td>
                            <td><?php echo $result['st_city']; ?></td>
                            <td><?php echo $result['st_clgname']; ?></td>
                            <td><?php echo $result['st_password']; ?></td>


                            <td>
                                <form action="Contact_Update.php" method="post">
                                    <input type="hidden" name="Upadated_con_id" value="<?php echo $result['st_id']; ?>">
                                    <button name="Updated_btn" class="btn btn-success">Update</button>
                                </form> 
                            </td>
                            <td>
                                <form action="Contact_Delete.php" method="post">
                                    <input type="hidden" name="Deleted_con_id" value="<?php echo $result['st_id']; ?>">
                                    <button name="Deleted_btn" class="btn btn-danger">Delete</button>
                                </form> 
                            </td>

                        </tr>
                </tbody>
                <?php
                  }
                ?>
        </table>
        </table>

</center>        

<?php
   include("Footer.php");  
?>

