<?php
 session_start();
 include("User_Header.php");
?>

<!-- main -->
  <div class="main">
     <div class="container">
         <h2 style="text-align: center;margin-top: 18%;">WELCOME TO USER <strong><?php echo $_SESSION['User']; ?></strong></h2>
     </div>
  </div>
  <br>
  <center>
     <form action="../Logout/User_Logout.php" method="post">
     <button type="submit" name="Logout_btn" value="Logout" class="btn btn-danger">Logout</button>
     </form>
     </center>
<!-- main -->

<?php
 include("User_Footer.php");
?>

