<?php

 if(isset($_POST['Checkk_btn']))
 {
    // echo "fhsaiidsahc";

    $checkk_number = $_POST['number_1'];

    echo "Number is : ",$checkk_number; echo "<br>";


    if ($checkk_number > 0) {
        echo "Positive Number";
    } 
    else if($checkk_number < 0)
    {
        echo "Nagative Number";
    }
    else
    {
        echo "0 Number";
    }
    

 }


?>