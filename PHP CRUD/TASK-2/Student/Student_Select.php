<?php
  include("Student_Header.php");  
  include("../Connection/Connection.php");

  $Select_process = "SELECT * FROM `reg_student` ";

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
                            <th scope="result"><?php echo $result['stu_id']; ?></th>
                            <td><?php echo $result['stu_name']; ?></td>
                            <td><?php echo $result['stu_email']; ?></td>
                            <td><?php echo $result['stu_phoneno']; ?></td>
                            <td><?php echo $result['stu_clgname']; ?></td>
                            <td><?php echo $result['stu_password']; ?></td>

                            <td>
                                <form action="Student_Update_Form.php" method="post">
                                    <input type="hidden" name="Upadated_stu_id" value="<?php echo $result['stu_id']; ?>">
                                    <button name="Updated_btn" class="btn btn-success">Update</button>
                                </form> 
                            </td>
                            <td>
                                <form action="Student_Delete.php" method="post">
                                    <input type="hidden" name="Deleted_stu_id" value="<?php echo $result['stu_id']; ?>">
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
   include("Student_Footer.php");  
?>

