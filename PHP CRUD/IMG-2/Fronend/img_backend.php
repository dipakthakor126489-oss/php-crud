<?php

include("../Connection\connection.php");

if(isset($_POST['submit_btn']))
{
    // echo "iofh9i";
    
    $img = $_FILES['pro_image']['name'];
    $tmp_img = $_FILES['pro_image']['tmp_name'];
    $location = "img/$img";

    $Insert_process = "INSERT INTO `img2`(`img_image`) VALUES ('$img')";

    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if($Insert_process_run)
    {
        move_uploaded_file($tmp_img,$location);
        echo "Success";
    }else
    {
        echo "swdjh";
    }

}
?>