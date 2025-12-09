<?php
 include("../Header.php");
 include("../../Connection/connection.php");

 if (isset($_POST['Updated_btn'])) 
 {
    // echo "sfh";

    $Updated_id =$_POST['Updated_id'];

    $Update_process = "SELECT * FROM `product_tbl` WHERE `pro_id`='$Updated_id'";

    $Update_process_run = mysqli_query($conn,$Update_process);

 }

?>
<!DOCTYPE html>
<html>
<head>
  <title>Product Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      height: 100vh;
    }
    form {
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 400px;
      margin-top: 5%;
      margin-bottom: 5%;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    label {
      font-weight: bold;
    }
    input[type="text"],
    input[type="number"],

    input[type="date"],

    textarea {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    input[type="submit"] {
      width: 100%;
      background-color: #4CAF50;
      color: white;
      padding: 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }
    input[type="submit"]:hover {
      background-color: #45a049;
    }
  </style>
</head>
<body>
  <center>

  <form action="Admin_Update_Product_Backend.php" method="post">
    <h2>Update Product Form</h2>
    <?php
     while( $result = mysqli_fetch_assoc($Update_process_run))
     {
    ?>
    <label for="name">Product Name:</label><br>
    <input type="text" name="Upd_Product_id" value="<?php echo $result['pro_id']; ?>" id="">
    <input type="text" id="name" name="Upd_Product_name" value="<?php echo $result['pro_name']; ?>"  required><br><br>
   
    <label for="Discription">Product Discription:</label><br>
    <textarea id="discription" name="Upd_Product_descri" rows="4" cols="30" required><?php echo $result['pro_descri']; ?> </textarea><br><br>

    <label for="price">Product Price:</label><br>
    <input type="number" id="subject" name="Upd_Product_price" value="<?php echo $result['pro_price']; ?>"  required><br><br>

    <label for="date">Product Date:</label><br>
    <input type="date" name="Upd_Product_date" id="" value="<?php echo $result['pro_date']; ?>"  required><br><br>

    <?php
     }
    ?>

    <input type="submit" name="Upd_Product_btn"  value="Update">
  </form>
</body>
</html>
</center>
<br>

<?php
 include("../Footer.php");
?>