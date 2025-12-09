<?php

  include("connection.php");
  
  if (isset($_POST['Personal_Regi_btn']))
  {
    //  echo "ugcuif";

    $full_name =$_POST['full_name'];
    $address =$_POST['address'];
    $zip_code =$_POST['zip_code'];
    $city =$_POST['city'];
    $country =$_POST['country'];
    $place_of_birth =$_POST['place_of_birth'];
    $gender =$_POST['gender'];
    $dob =$_POST['dob'];
    $marital_status =$_POST['marital_status'];
    $present_state =$_POST['present_state'];
    $present_city =$_POST['present_city'];
    $present_zip_code =$_POST['present_zip_code'];
    $present_country =$_POST['present_country'];
    $present_phone =$_POST['present_phone'];
    $present_email =$_POST['present_email'];
    $permanent_state =$_POST['permanent_state'];
    $permanent_city =$_POST['permanent_city'];
    $permanent_zip_code =$_POST['permanent_zip_code'];
    $permanent_country =$_POST['permanent_country'];
    $permanent_phone =$_POST['permanent_phone'];
    $permanent_email =$_POST['permanent_email'];



    $Insert_process = "INSERT INTO `registration_st`(`st_regi_full_name`, `st_regi_address`, `st_regi_zip_code`, `st_regi_city`, `st_regi_country`, `st_regi_place_of_birth`, `st_regi_gender`, `st_regi_dob`, `st_regi_marital_status`, `st_regi_present_state`, `st_regi_present_city`, `st_regi_present_zip_code`, `st_regi_present_country`, `st_regi_present_phone`, `st_regi_present_email`, `st_regi_permanent_state`, `st_regi_permanent_city`, `st_regi_permanent_zip_code`, `st_regi_permanent_country`, `st_regi_`, `st_regi_permanent_phone`, `st_regi_permanent_email`) 
    VALUES ('$full_name','$address','$zip_code','$city',
    '$country','$place_of_birth','$gender','$dob',
    '$marital_status','$present_state','$present_state','$present_city','$present_zip_code',
    '$present_country','$present_phone','$present_email','$permanent_state','$permanent_city',
    '$permanent_zip_code','$permanent_country','$permanent_phone','$permanent_email')";


    $Insert_process_run = mysqli_query($conn,$Insert_process);

    if ($Insert_process_run) {
        echo "Data Added";
    }
    else
    {
        echo "erorr";
    }

  }
 
?>