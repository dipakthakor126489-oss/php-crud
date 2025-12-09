<?php
 
 // and &&
  $age=108;

  if ($age>=18 && $age<=60)
  {
    echo"18+ eligible";
  } 
  else
  {
    echo"18+ not eligible";
  }
  echo "<br>";

//   or ||
  $a=10;
  $b=20;
  if ($a>=10 || $b<30) 
  {
    echo "Yes";
  } 
  else 
  {
    echo "No";
  }
  echo "<br>";

// not !
  $a1=100;
  $b1=200;

  if (!($a1>=100 and $b1<200)) 
  {
   echo "Yes";
  } 
  else 
  {
    echo "No";  
  }



  
  



?>