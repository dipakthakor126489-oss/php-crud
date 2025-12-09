<?php

 if(isset($_POST['Sub_btn']))
 {
    // echo "fiogsiugfu";

    $Prefix = $_POST['Prefix_name'];
    $Name = $_POST['first_name'];
    $lName = $_POST['last_name'];
    $Preferred_Pronouns= $_POST['Preferred'];
    $Email = $_POST['email'];
    $Work = $_POST['work'];
    $Cell = $_POST['cell'];
    $Job = $_POST['job'];
    $Company = $_POST['company'];
    $Full_Bussiness_Address= $_POST['full_business'];
    $Company_Website= $_POST['website'];
    $Company_Description = $_POST['description'];
    $Company_Facebook_Page= $_POST['facebook'];
    $Company_Twitter_Handle= $_POST['twitter'];
    $Company_LinkedIn_Handle= $_POST['linkedIn'];
    $Sponsorship_Level = $_POST['sponser'];
    $Additional_Guests = $_POST['additional'];

    
    echo "Prefix is : ",$Prefix;echo "<br>";
    echo "First name is : ",$Name ;echo "<br>";
    echo "Last name is : ",$lName ;echo "<br>";
    echo "Preferred Pronouns is : ",$Preferred_Pronouns; echo "<br>";
    echo "Email is : ",$Email ;echo "<br>";
    echo "Work Phone is : ",$Work ;echo "<br>";
    echo "Cell Phone is : ",$Cell ;echo "<br>";
    echo "Job Title is : ",$Job ;echo "<br>";
    echo "Company is : ",$Company ;echo "<br>";
    echo "Full Bussiness Address is : ",$Full_Bussiness_Address ;echo "<br>";
    echo "Company Website is : ",$Company_Website ;echo "<br>";
    echo "Company Description is : ",$Company_Description ;echo "<br>";
    echo "Company Facebook Page is : ",$Company_Facebook_Page ;echo "<br>";
    echo "Company Twitter Handle is : ",$Company_Twitter_Handle ;echo "<br>";
    echo "Company LinkedIn Handle is : ",$Company_LinkedIn_Handle ;echo "<br>";
    echo "Sponsorship Level is : ",$Sponsorship_Level ;echo "<br>";
    echo "Additional Guests : ",$Additional_Guests ;echo "<br>";

    

 }

?>