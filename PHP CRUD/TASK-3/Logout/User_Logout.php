<?php
 session_start();
 session_destroy();
 header('location:../Login/User_Login.php');
?>