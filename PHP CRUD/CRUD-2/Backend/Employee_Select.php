<?php
   include("../Home_Page/Header.php");  
   include("../Connection/connection.php");

   $Select_process = "SELECT * FROM `employee`";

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
                        <th scope="table-primary">Designation</th>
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
                            <th scope="row"><?php echo $row['employee_id']; ?></th>
                            <td><?php echo $row['employee_name']; ?></td>
                            <td><?php echo $row['employee_email']; ?></td>
                            <td><?php echo $row['employee_design']; ?></td>
                            <td><?php echo $row['employee_salary']; ?></td>
                            <td><?php echo $row['employee_depart']; ?></td>
                            <td>
                                <form action="Employee_Update.php" method="post">
                                    <input type="hidden" name="Upadated_emp_id" value="<?php echo $row['employee_id']; ?>">
                                    <button name="Updated_btn" class="btn btn-success">Update</button>
                                </form> 
                            </td>
                            <td>
                                <form action="Employee_Delete.php" method="post">
                                    <input type="hidden" name="Deleted_emp_id" value="<?php echo $row['employee_id']; ?>">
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
