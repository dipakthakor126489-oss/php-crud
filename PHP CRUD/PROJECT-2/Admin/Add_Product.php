<?php
 include("Header.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Product Added</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="card shadow-lg p-4 " style="width: 400px;margin-top: 5%;">
            <h3 class="text-center">Product Added</h3>
            <hr>
            <form action="Admin_CRUD/Product_Insert.php" method="POST">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="Pr_name" class="form-control" placeholder="Enter your product name" required>
                </div>
                <div class="form-group">
                    <label>Price</label>
                    <input type="number" name="Pr_price" class="form-control" placeholder="Enter your price" required>
                </div>
                <div class="form-group">
                    <label>Discription</label>
                    <textarea name="Pr_descri" rows="2" cols="45" id="" placeholder="Enter your description"></textarea>
                </div>
                <div class="form-group">
                    <label>Company</label>
                    <input type="text" name="Pr_company" class="form-control" placeholder="Enter your company" required>
                </div>
                <div class="form-group">
                    <label>Expiry date</label>
                    <input type="date" name="Pr_exdate" class="form-control" placeholder="Enter your expiry date" required>
                </div>
               
        
                <button type="submit" name="Add_Product_btn" class="btn btn-primary btn-block">Add Product</button>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html><br><br>

<?php
 include("Footer.php");
?>