<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <title>Hello, world!</title>
  </head>
  <body>
    
    <h2>Contact Us Today!</h2>

    <center>
        <form action="Contact_Us_Backend.php" method="POST">

            <label for="">First Name :- </label>
            <input type="text" name="first_name" id="" placeholder="First Name"><br>

            <label for="">Last Name :- </label>
            <input type="text" name="last_name" id="" placeholder="Last Name"><br>

            <label for="">E-Mail :- </label>
            <input type="text" name="email" id="" placeholder="E-Mail id"><br>

            <label for="">Phone #:- </label>
            <input type="text" name="phone" id="" placeholder="Phone Number"><br>

            <label for="">Address</label>
            <input type="text" name="address" id=""placeholder="Address"><br>

            <label for="">City :- </label>
            <input type="text" name="city" id=""placeholder="City"><br>

            <label for="">State :- </label>
            <select name="state" id="" placeholder="Please Select your State ">
                <option value="Gujrat" name="state">Gujrat</option>
                <option value="Mumbai" name="state">Mumbai</option>
                <option value="Rajasthan" name="state">Rajasthan</option>
            </select><br>


            <label for="">Zip Code :- </label>
            <input type="text" name="zipcode" id="" placeholder="Zip Code"><br>

            <label for="">Website or domain name :- </label>
            <input type="text" name="website" id="" placeholder="Website or domain name"><br>

            <label for="">Do you have Hosting?</label>
            <input type="radio" name="host" id="" value="Yes" checked>Yes
            <input type="radio" name="host" id="" value="No">No<br>


            <label for="">Project Description :- </label>
            <textarea name="project" cols="35" rows="3" id="" placeholder="Project Description"></textarea><br>

            <button type="submit" name="Sub_btn">Send</button>
        </form>
    </center>
   
    

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
  </body>
</html>