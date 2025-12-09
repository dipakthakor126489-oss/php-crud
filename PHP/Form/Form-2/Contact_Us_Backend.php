<?php

  if(isset($_POST['Sub_btn']))
  {
    // echo "ohsiuhiuhhcih";

    $F_name =$_POST['first_name'];
    $L_name =$_POST['last_name'];
    $E_Mail =$_POST['email'];
    $Phone =$_POST['phone'];
    $Address =$_POST['address'];
    $City =$_POST['city'];
    $State =$_POST['state'];
    $Zip_Code =$_POST['zipcode'];
    $Website =$_POST['website'];
    $Hosting =$_POST['host'];
    $Project  =$_POST['project'];

    echo "First Name is : ",$F_name ; echo"<br>";
    echo "Last Name is : ",$L_name ; echo"<br>";
    echo "E-Mail is : ",$E_Mail ; echo"<br>";
    echo "Phone Number is : ",$Phone ; echo"<br>";
    echo "Address is : ",$Address ; echo"<br>";
    echo "City is : ",$City ; echo"<br>";
    echo "State is : ",$State ; echo"<br>";
    echo "Zip Code is : ",$Zip_Code ; echo"<br>";
    echo "Website or Domain name is : ",$Website ; echo"<br>";
    echo "Hosting is : ",$Hosting ; echo"<br>";
    echo "Project Description is : ",$Project ; echo"<br>";




  }

?>