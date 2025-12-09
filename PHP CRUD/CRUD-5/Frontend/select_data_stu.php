<?php
 include("../Connection/connection.php");
 
 $select_process = "SELECT * FROM `stu_registration`";

 $select_process_run = mysqli_query($conn,$select_process);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Table</title>

    <!-- Bootstrap CDN link yahan add karo -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<style>
table {
    border-collapse: collapse;
    width: 80%;
    margin-top: 100px;
    text-align: center;
}

th,
td {
    border: 1px solid #dbdbdb;
    padding: 10px;
    text-align: left;
}

th {
    background-color: #f0f0f0;
}
</style>
<center>
    <table>
        <tr>
            <th>Student Id</th>
            <th>Student Name</th>
            <th>Student Email</th>
            <th>Student Password</th>
            <th>Student Address</th>
            <th>Student Pincode</th>


            <th>Update</th>
            <th>Delete</th>
        </tr>
        <?php
         while($result = mysqli_fetch_assoc($select_process_run))
         {
        ?>
        <tr>
            <td><?php echo $result['stu_id']; ?></td>
            <td><?php echo $result['stu_name']; ?></td>
            <td><?php echo $result['stu_email']; ?></td>
            <td><?php echo $result['stu_password']; ?></td>
            <td><?php echo $result['stu_address']; ?></td>
            <td><?php echo $result['stu_pincode']; ?></td>

            <td>
                <form action="Student_Update_Form.php" method="post">
                    <input type="hidden" name="Updated_id" value="<?php echo $result['stu_id']; ?>">
                    <button type="submit" name="Updated_btn" class="btn btn-success">Update</button>
                </form>

            </td>
            <td>
                <form action="Student_Delete_Form.php" method="post">
                    <input type="hidden" name="Deleted_id" value="<?php echo $result['stu_id']; ?>">
                    <button type="submit" name="Deleted_btn" class="btn btn-danger">Delete</button>
                </form>

            </td>
        </tr>
        <?php
         }
        ?>
    
</table>
<br>

</center>


</body>

</html>