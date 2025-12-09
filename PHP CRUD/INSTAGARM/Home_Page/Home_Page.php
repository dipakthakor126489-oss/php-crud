<?php
 session_start();
 include("Header.php");
?>
<center>
<div class="main-container">
  <div class="feed">
    <div class="post">
      <div class="post-header">
        <span class="post-user"><?php echo $_SESSION['User']?></span>
      </div>
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRaLMAFKOSQzCFFg8rQT8hdHkQOXfV9YGF-XfTurF_5oh5CVlsRwCFAI-RUfnYlE9OUrZk&usqp=CAU" class="post-img" alt="Post image">
      <div class="post-footer">
        <p><strong><?php echo $_SESSION['User']?></strong> Loving the vibes! 🌞</p>
      </div>
    </div>
    <div class="btn-group-form">
      <form action="../Frontend/User_Reg_Page.php" method="post">
          <button type="submit" name="Update_Profile_btn" class="btn btn-success">Log in</button>
        </form>
  </div>
</div>

</center>


</body>
</html>