<?php
 
    include("connection.php");
  
    if (isset($_POST['Regi_school_btn'])) {
        // echo "cgui";

        $student_name =$_POST['student_name'];
        $dob =$_POST['dob'];
        $genderr =$_POST['gender'];
        $grade =$_POST['grade'];
        $previous_school =$_POST['previous_school'];
        $allergies =$_POST['allergies'];
        $parent_name =$_POST['parent_name'];
        $relationship =$_POST['relationship'];
        $email =$_POST['email'];
        $contact =$_POST['contact'];
        $address =$_POST['address'];
        $city =$_POST['city'];
        $state =$_POST['state'];
        $zip =$_POST['zip'];
        $extracurricular =$_POST['extracurricular'];
        $emergency_name =$_POST['emergency_name'];
        $emergency_relationship =$_POST['emergency_relationship'];
        $emergency_phone =$_POST['emergency_phone'];


        $Insert_Process = "INSERT INTO `reg_school`(`reg_school_student_name`, `reg_school_dob`, 
        `reg_school_gender`, `reg_school_grade`, `reg_school_previous_school`, 
        `reg_school_allergies`, `reg_school_parent_name`, `reg_school_relationship`, 
        `reg_school_email`, `reg_school_contact`, `reg_school_address`, `reg_school_city`, 
        `reg_school_state`, `reg_school_zip`, `reg_school_extracurricular`, 
        `reg_school_emergency_name`, `reg_school_emergency_relationship`, `reg_school_emergency_phone`) 
        VALUES ('$student_name','$dob','$genderr','$grade','$previous_school',
        '$allergies','$parent_name','$relationship','$email','$contact','$address',
        '$city','$state','$zip','$extracurricular','$emergency_name','$emergency_relationship','$emergency_phone')";

        $Insert_Process_run = mysqli_query($conn,$Insert_Process);

        if($Insert_Process_run)
        {
            echo "Data Added";
        }
        else
        {
            echo "Error";
        }


    }

  
?>