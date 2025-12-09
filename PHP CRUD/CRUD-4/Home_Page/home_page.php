<?php
 session_start();
 include("Header.php");
?>

<!-- main -->
  <div class="main">
     <div class="container">
         <h2 style="text-align: center;margin-top: 18%;">WELCOME TO <?php echo $_SESSION['Student']; ?> LOGIN MANAGEMENT SYSTEM </h2>
     </div><br>
     <center>
     <form action="../Logout/Student_Logout.php" method="post">
     <button type="submit" name="Logout_btn" value="Logout" class="btn btn-danger">Logout</button>
     </form>
     </center>
     
  </div>
<!-- main -->

<?php
 include("Footer.php");
?>

