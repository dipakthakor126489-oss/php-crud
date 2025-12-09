<?php
  session_start();
  include("../Connection/Connection.php");

  if (isset($_POST['Login_btn'])) 
  {
    // echo "sopcj";
    
    $Login_email = $_POST['Login_email'];
    $Login_password = $_POST['Login_password'];

   
    $Principal_Login_process = "SELECT * FROM `reg_principal` WHERE `pri_email`='$Login_email' && `pri_password`='$Login_password'";
    
    $Teacher_Login_process = "SELECT * FROM `reg_teacher` WHERE `tea_email`='$Login_email' && `tea_password`='$Login_password'";

    $Student_Login_process = "SELECT * FROM `reg_student` WHERE `stu_email`='$Login_email' && `stu_password`='$Login_password'";


    $Login_Principal_run = mysqli_query($conn, $Principal_Login_process);
    $login_Principal = mysqli_fetch_assoc($Login_Principal_run);

    if($login_Principal)
    {
        header('location:../Principal/Principal_Home_page.php');
        exit();
    }

    $Login_Teacher_run = mysqli_query($conn, $Teacher_Login_process);
    $login_Teacher = mysqli_fetch_assoc($Login_Teacher_run);

    if($login_Teacher)
    {
        header('location:../Teacher/Teacher_Home_page.php');
        exit();
    }

    $Login_Student_run = mysqli_query($conn, $Student_Login_process);
    $login_Student = mysqli_fetch_assoc($Login_Student_run);

    if($login_Student)
    {
        header('location:../Student/Student_Home_page.php');
        exit();
    }
    else
    {
        echo "Erorrrr";
    }


    
  }
 
 
?>