<?php
 include("../Connection/connection.php");
 include("User_Header.php");

 
 $Select_process = "SELECT * FROM `product_tbl`";

 $Select_process_run = mysqli_query($conn,$Select_process);


?>


<div class="row" style="margin-top: 5%;margin-left: 5%;">
    <?php
         while($result = mysqli_fetch_assoc($Select_process_run))
         {    ?>
    <div class="col">
        <div class="card" style="width: 18rem;">


            <h5 class="card-title"><strong>Product Name:- </strong><?php echo $result['pro_name']; ?></h5>
            <img class="card-img-top" src="..." alt="Card image cap">
            <div class="card-body">
                <h5 class="card-title"><strong>Product Price:- </strong><?php echo $result['pro_price']; ?></h5>
                <p class="card-text"><strong>Product Description:- </strong><?php echo $result['pro_descri']; ?></p>
                <h5 class="card-title"><strong>Product Date:- </strong><?php echo $result['pro_date']; ?></h5>
                <a href="#" class="btn btn-primary">Go somewhere</a><br><br>

            </div>
        </div>
    </div>
    <?php
         }
        ?>

</div>




<?php
 include("User_Footer.php");
?>