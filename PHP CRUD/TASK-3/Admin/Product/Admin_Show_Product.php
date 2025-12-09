<?php
 include("../../Connection/connection.php");
 include("../Header.php");

 
 $Select_process = "SELECT * FROM `product_tbl`";

 $Select_process_run = mysqli_query($conn,$Select_process);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Table</title>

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
            <th>Product Id</th>
            <th>Product Name</th>
            <th>Product Description</th>
            <th>Product Price</th>
            <th>Product Date</th>

            <th>Update</th>
            <th>Delete</th>
        </tr>
        <?php
         while($result = mysqli_fetch_assoc($Select_process_run))
         {
        ?>
        <tr>
            <td><?php echo $result['pro_id']; ?></td>
            <td><?php echo $result['pro_name']; ?></td>
            <td><?php echo $result['pro_descri']; ?></td>
            <td><?php echo $result['pro_price']; ?></td>
            <td><?php echo $result['pro_date']; ?></td>
            <td>
                <form action="Admin_Update_Product.php" method="post">
                    <input type="hidden" name="Updated_id" value="<?php echo $result['pro_id']; ?>">
                    <button type="submit" name="Updated_btn" class="btn btn-success">Update</button>
                </form>

            </td>
            <td>
                <form action="Admin_Delete_Product.php" method="post">
                    <input type="hidden" name="Deleted_id" value="<?php echo $result['pro_id']; ?>">
                    <button type="submit" name="Deleted_btn" class="btn btn-danger">Delete</button>
                </form>

            </td>
        </tr>
        <?php
         }
        ?>

    </table>
    <!-- <br>
<button type="submit" name="Home_page" value="" class="btn btn-danger"><a href="../Home_Page/home_page.php">Home Page</a></button> -->

</center>


</body>

</html>
<?php
 include("../Footer.php");
?>