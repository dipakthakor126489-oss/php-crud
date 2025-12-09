<?php
  include("Principal_Header.php");   
  include("../Connection/Connection.php");

  $Select_process = "SELECT * FROM `teacher_reg` ";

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
                        <th scope="table-primary">Education</th>
                        <th scope="table-primary">Subject</th>
                        <th scope="table-primary">Class</th>
                        <th scope="table-primary">College Name</th>
                        <th scope="table-primary">Teacher Address</th>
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
                            <th scope="result"><?php echo $result['tea_id']; ?></th>
                            <td><?php echo $result['tea_name']; ?></td>
                            <td><?php echo $result['tea_email']; ?></td>
                            <td><?php echo $result['tea_phoneno']; ?></td>
                            <td><?php echo $result['tea_edu']; ?></td>
                            <td><?php echo $result['tea_sub']; ?></td>
                            <td><?php echo $result['tea_class']; ?></td>
                            <td><?php echo $result['tea_clgaddress']; ?></td>
                            <td><?php echo $result['tea_address']; ?></td>
                            <td><?php echo $result['tea_password']; ?></td>
                            <td>
                                <form action="Teacher_Update_Form.php" method="post">
                                    <input type="hidden" name="Upadated_tea_id" value="<?php echo $result['tea_id']; ?>">
                                    <button name="Updated_btn" class="btn btn-success">Update</button>
                                </form> 
                            </td>
                            <td>
                                <form action="Teacher_Delete.php" method="post">
                                    <input type="hidden" name="Deleted_tea_id" value="<?php echo $result['tea_id']; ?>">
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
   include("Principal_Footer.php");  
?>

