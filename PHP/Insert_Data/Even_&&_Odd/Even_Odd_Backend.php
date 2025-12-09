<?php

 if(isset($_POST['Check_btn']))
 {
   //  echo "skachiuashf9ha]sad";

   $check_number = $_POST['number_1'];

   echo "Number is: ",$check_number;echo "<br> <br>";
   
   if ($check_number%2==0) 
   {
      echo "Even Number";
   } 
   else 
   {
      echo "Odd Number";
   }
   

 }

?>