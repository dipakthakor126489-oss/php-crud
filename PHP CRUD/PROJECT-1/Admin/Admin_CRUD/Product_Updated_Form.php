<?php
 
 include("../Header.php");  
 include("../../Connection/connection.php");

 if (isset($_POST['Updated_btn'])) 
 {
    // echo "vsoidj";

    $Upadated_pro_id = $_POST['Upadated_pro_id'];

    $Update_process = "SELECT * FROM `pr_product` WHERE `pr_id`='$Upadated_pro_id'";

    $Update_process_run = mysqli_query($conn,$Update_process);

    $row = mysqli_fetch_assoc($Update_process_run);

 }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Product Updated</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="card shadow-lg p-4 " style="width: 400px;margin-top: 5%;">
            <h3 class="text-center">Product Updated</h3>
            <hr>
            <form action="Product_Update.php" method="POST">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="Pr_Upd_id" class="form-control" value="<?php echo $row['pr_id']?>" placeholder="Enter your product id" required>
                    <input type="text" name="Pr_Upd_name" class="form-control" value="<?php echo $row['pr_name']?>" placeholder="Enter your product name" required>
                </div>
                <div class="form-group">
                    <label>Price</label>
                    <input type="number" name="Pr_Upd_price" class="form-control" value="<?php echo $row['pr_price']?>" placeholder="Enter your price" required>
                </div>
                <div class="form-group">
                    <label>Discription</label>
                    <textarea name="Pr_Upd_descri" rows="2" cols="45" id="" placeholder="Enter your description"><?php echo $row['pr_descri']?></textarea>
                </div>
                <div class="form-group">
                    <label>Company</label>
                    <input type="text" name="Pr_Upd_company" class="form-control" value="<?php echo $row['pr_company']?>" placeholder="Enter your company" required>
                </div>
                <div class="form-group">
                    <label>Expiry date</label>
                    <input type="date" name="Pr_Upd_exdate" class="form-control" value="<?php echo $row['pr_exdate']?>" placeholder="Enter your expiry date" required>
                </div>
               
        
                <button type="submit" name="Upd_Product_btn" class="btn btn-primary btn-block">Updated Product</button>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html><br><br>