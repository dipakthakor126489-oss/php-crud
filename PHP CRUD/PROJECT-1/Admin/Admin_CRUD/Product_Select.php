<?php
 
 include("../Header.php");  
 include("../../Connection/connection.php");

 $Select_process = "SELECT * FROM `pr_product` ";

 $Select_process_run = mysqli_query($conn,$Select_process);

//  $result = mysqli_fetch_assoc($Select_process_run);
// //  print_r($result);

?>

<center>
        <table class="table-primary" style="margin-top: 6%;">
        <table class="table text-center" style="width: 80%;">
                <thead>
                    <tr class="table-dark">
                        <th scope="table-primary">Product Id</th>
                        <th scope="table-primary">Product Name</th>
                        <th scope="table-primary">Product Price</th>
                        <th scope="table-primary">Product Description</th>
                        <th scope="table-primary">Product Company</th>
                        <th scope="table-primary">Product Expiry Date</th>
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
                            <th scope="result"><?php echo $result['pr_id']; ?></th>
                            <td><?php echo $result['pr_name']; ?></td>
                            <td><?php echo $result['pr_price']; ?></td>
                            <td><?php echo $result['pr_descri']; ?></td>
                            <td><?php echo $result['pr_company']; ?></td>
                            <td><?php echo $result['pr_exdate']; ?></td>

                            <td>
                                <form action="Product_Updated_Form.php" method="post">
                                    <input type="hidden" name="Upadated_pro_id" value="<?php echo $result['pr_id']; ?>">
                                    <button name="Updated_btn" class="btn btn-warning">Update</button>
                                </form> 
                            </td>
                            <td>
                                <form action="Product_Delete.php" method="post">
                                    <input type="hidden" name="Deleted_pro_id" value="<?php echo $result['pr_id']; ?>">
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
   include("../Footer.php");  
?>
