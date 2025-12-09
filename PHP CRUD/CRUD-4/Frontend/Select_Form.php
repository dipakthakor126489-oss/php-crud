<?php
 include("../Connection/connection.php");
 
 $Select_process = "SELECT * FROM `crud_sttt`";

 $Select_process_run = mysqli_query($conn,$Select_process);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Instagram Table</title>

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
            <th>Student Address</th>
            <th>Student Subject</th>

            <th>Update</th>
            <th>Delete</th>
        </tr>
        <?php
         while($result = mysqli_fetch_assoc($Select_process_run))
         {
        ?>
        <tr>
            <td><?php echo $result['st_id']; ?></td>
            <td><?php echo $result['st_name']; ?></td>
            <td><?php echo $result['st_email']; ?></td>
            <td><?php echo $result['st_address']; ?></td>
            <td><?php echo $result['st_subject']; ?></td>
            <td>
                <form action="Student_Update_Form.php" method="post">
                    <input type="hidden" name="Updated_id" value="<?php echo $result['st_id']; ?>">
                    <button type="submit" name="Updated_btn" class="btn btn-success">Update</button>
                </form>

            </td>
            <td>
                <form action="Student_Delete_Form.php" method="post">
                    <input type="hidden" name="Deleted_id" value="<?php echo $result['st_id']; ?>">
                    <button type="submit" name="Deleted_btn" class="btn btn-danger">Delete</button>
                </form>

            </td>
        </tr>
        <?php
         }
        ?>
    
</table>
<br>
<button type="submit" name="Home_page" value="" class="btn btn-danger"><a href="../Home_Page/home_page.php">Home Page</a></button>

</center>


</body>

</html>