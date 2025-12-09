<?php

  include("connection.php");
  
  if (isset($_POST['skyway_btn']))
  {
    //  echo "ugcuif";

    $skyway_name =$_POST['skyway_name'];
    $skyway_email =$_POST['skyway_email'];
    $skyway_phone =$_POST['skyway_phone'];
    $skyway_password =$_POST['skyway_password'];

    $Insert_process = "INSERT INTO `skyway`(`skyway_name`, `skyway_email`, `skyway_phone`, `skyway_password`) 
              VALUES ('$skyway_name','$skyway_email','$skyway_phone','$skyway_password')";


    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) {
        echo "Data Added";
    }
    else
    {
        echo "erorr";
    }

  }
 
?>