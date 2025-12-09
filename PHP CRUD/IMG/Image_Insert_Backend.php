<?php
include("./Connection/connection.php"); // ✅ Corrected path slash

if (isset($_POST['Img_btn'])) {
  //  echo "daishd";
  
  $Img_name = $_POST['Img_name'];

  $img = $_FILES['Img_image']['name'];
  $tmp_img = $_FILES['Img_image']['tmp_name'];
  $location = "img/$img";

  $Insert_process = "INSERT INTO `image`(`img_name`, `img_image`) VALUES ('$Img_name','$img')";

  $Insert_process_run = mysqli_query($conn,$Insert_process);

  if($Insert_process_run)
  {
    move_uploaded_file($tmp_img,$location);
    echo "Success";
  }
  else
  {
    echo "Eroorrrrr";
  }
}
?>