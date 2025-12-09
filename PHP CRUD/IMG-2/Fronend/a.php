<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload Social Links</title>
  <!-- Font Awesome CDN for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      background-color: #1e1e1e;
      font-family: Arial, sans-serif;
      color: #fff;
    }
    .form-container {
      background-color: #2b2b2b;
      padding: 25px;
      width: 400px;
      border-radius: 10px;
      margin: 100px auto;
      border: 1px solid #ffbf00;
    }
    h2 {
      margin-top: 0;
      color: #ffbf00;
    }
    label {
      display: block;
      margin: 15px 0 5px;
      font-size: 14px;
      font-weight: bold;
    }
    .icon-instagram {
      color: #E1306C;
      margin-right: 8px;
    }
    .icon-facebook {
      color: #1877F2;
      margin-right: 8px;
    }
    .icon-youtube {
      color: #FF0000;
      margin-right: 8px;
    }
    input[type="url"] {
      width: 94%;
      padding: 10px;
      background-color: #1e1e1e;
      border: 1px solid #ffbf00;
      color: #fff;
      border-radius: 5px;
      font-size: 14px;
    }
    .submit-btn {
      margin-top: 20px;
      background-color: #ffbf00;
      color: #000;
      padding: 10px 15px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      width: 100%;
      font-size: 16px;
    }
  </style>
</head>
<body>



<div class="form-container">
  <h2>Upload Social Links</h2>
  
  <form action="#" method="POST" enctype="multipart/form-data">
    <label for="instagram"><i class="fab fa-instagram icon-instagram"></i>Instagram Link</label>
    <input type="url" id="instagram" name="instagram" placeholder="https://instagram.com/username" required>

    <label for="facebook"><i class="fab fa-facebook icon-facebook"></i>Facebook Link</label>
    <input type="url" id="facebook" name="facebook" placeholder="https://facebook.com/username" required>

    <label for="youtube"><i class="fab fa-youtube icon-youtube"></i>YouTube Link</label>
    <input type="url" id="youtube" name="youtube" placeholder="https://youtube.com/channel/xyz" required>

    <button type="submit" class="submit-btn">Submit Details</button>
  </form>
</div>

</body>
</html>
