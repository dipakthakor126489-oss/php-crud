<?php
  
  if(isset($_POST['Div_btn']))
  {
    // echo "scihshcihsahcih";

    $div_number_1 = $_POST['number_1'];
    $div_number_2 = $_POST['number_2'];

    echo "Value-1 is : ",$div_number_1;echo "<br> ";
    echo "Value-2 is : ",$div_number_2;echo "<br> <br> ";

    $div = $div_number_1 / $div_number_2;

    echo "Division is : ",$div;


  }

?>