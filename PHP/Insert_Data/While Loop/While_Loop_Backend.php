<?php

 if(isset($_POST['while_loop_btn']))
 {
   //  echo "skachiuashf9ha]sad";

   $check_number1 = $_POST['number_1'];
   $check_number2 = $_POST['number_2'];

   echo "Number-1 is: ",$check_number1;echo "<br>";
   echo "Number-2 is: ",$check_number2;echo "<br> <br>";

   $i = $check_number1;
   while ($i < $check_number2)
   {
      echo "Number is : $i <br>";
      $i++;
   }
//    for($a=$check_number1;$a<=$check_number2;$a++)
//    {
//       echo "Number is : $a <br>";
//    }
 
 }

?>