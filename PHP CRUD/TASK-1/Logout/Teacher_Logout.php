<?php
 session_start();
 session_destroy();
 header('location:../Login/Teacher_login.php');
?>