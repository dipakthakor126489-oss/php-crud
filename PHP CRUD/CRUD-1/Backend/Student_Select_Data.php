<?php

   include("../Home_Page/Header.php");
   include("../Connection/connection.php");

   $Select_process = "SELECT * FROM `student_data`";

   $Select_process_run = mysqli_query($conn,$Select_process);

//    $row = mysqli_fetch_assoc($Select_process_run);
//    print_r($row);
  
?>

<center>
        <table class="table-primary" style="margin-top: 6%;">
        <table class="table text-center" style="width: 80%;">
                <thead>
                    <tr class="table-primary">
                        <th scope="table-primary">Id</th>
                        <th scope="table-primary">Name</th>
                        <th scope="table-primary">Email</th>
                        <th scope="table-primary">Mobile Number</th>
                        <th scope="table-primary">Subject</th>
                        <th scope="table-primary">Password</th>
                        <th scope="table-primary">Update</th>
                        <th scope="table-primary">Delete</th>
                    </tr>
                </thead>
                <?php
                  while($row = mysqli_fetch_assoc($Select_process_run)) 
                  {
                ?>
                <tbody>
                        <tr class="table-primary">
                            <th scope="row"><?php echo $row['st_id']; ?></th>
                            <td><?php echo $row['st_name']; ?></td>
                            <td><?php echo $row['st_email']; ?></td>
                            <td><?php echo $row['st_mob']; ?></td>
                            <td><?php echo $row['st_subject']; ?></td>
                            <td><?php echo $row['st_password']; ?></td>
                            <td>
                                <form action="Updated_Form.php" method="post">
                                    <input type="hidden" name="Upadated_stu_id" value="<?php echo $row['st_id']; ?>">
                                    <button name="Updated_btn" class="btn btn-success">Update</button>
                                </form> 
                            </td>
                            <td>
                                <form action="Student_Delete_Backend.php" method="post">
                                    <input type="hidden" name="Deleted_stu_id" value="<?php echo $row['st_id']; ?>">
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
   include("../Home_Page/Footer.php");  
?>