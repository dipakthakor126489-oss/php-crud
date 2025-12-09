<?php

 if(isset($_POST['Checkkk_btn']))
 {
   //  echo "skachiuashf9ha]sad";

   $check_number = $_POST['number_1'];

   echo "Number is: ",$check_number;echo "<br> <br>";

   $colors = array("red", "green", "blue", "yellow");

  foreach ($colors as $check_number) 
  {
   
     echo "$check_number <br>";

  }
   
 

 }

?>