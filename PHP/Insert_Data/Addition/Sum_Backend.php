<?php

 if (isset($_POST['Sum_btn']))
 {
    // echo "safjkhiashd";

    $sum_number_1 = $_POST['number_1'];
    $sum_number_2 = $_POST['number_2'];

    echo "Value-1 is : ",$sum_number_1;echo "<br> ";
    echo "Value-2 is : ",$sum_number_2;echo "<br> <br> ";

    $sum = $sum_number_1 + $sum_number_2;

    echo "Addition is : ",$sum;


 }


?>