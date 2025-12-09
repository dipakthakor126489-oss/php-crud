<?php

 if(isset($_POST['Do_while_loop_btn']))
 {
   //  echo "skachiuashf9ha]sad";

   $check_number1 = $_POST['number_1'];
   $check_number2 = $_POST['number_2'];

   echo "Number-1 is: ",$check_number1;echo "<br>";
   echo "Number-2 is: ",$check_number2;echo "<br> <br>";

   $i = $check_number1;
   do
   {
      echo "Number is : $i <br>";
      $i++;
   } while ($i < $check_number2);

 
 }

?>