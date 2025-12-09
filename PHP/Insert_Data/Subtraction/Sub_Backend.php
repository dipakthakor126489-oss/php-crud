<?php
  
  if(isset($_POST['Sub_btn']))
  {
    // echo "scihshcihsahcih";

    $sub_number_1 = $_POST['number_1'];
    $sub_number_2 = $_POST['number_2'];

    echo "Value-1 is : ",$sub_number_1;echo "<br> ";
    echo "Value-2 is : ",$sub_number_2;echo "<br> <br> ";

    $sub = $sub_number_1 - $sub_number_2;

    echo "Subtraction is : ",$sub;


  }

?>