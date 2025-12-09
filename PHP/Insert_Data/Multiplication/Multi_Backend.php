<?php
  
  if(isset($_POST['Multi_btn']))
  {
    // echo "scihshcihsahcih";

    $multi_number_1 = $_POST['number_1'];
    $multi_number_2 = $_POST['number_2'];

    echo "Value-1 is : ",$multi_number_1;echo "<br> ";
    echo "Value-2 is : ",$multi_number_2;echo "<br> <br> ";

    $multi = $multi_number_1 * $multi_number_2;

    echo "Multiplication is : ",$multi;


  }

?>