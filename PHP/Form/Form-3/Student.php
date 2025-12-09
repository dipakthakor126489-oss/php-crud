<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <title>Hello, world!</title>
</head>

<body>

    <center>
        <br>
        <h2>Student Registration Form </h2>
        <hr width="300px">

        <form action="Student_Backend.php" method="POST">

            <label for="">First Name :- </label>
            <input type="text" name="f_name" id="" placeholder=""><br>

            <label for="">Middle Name :- </label>
            <input type="text" name="m_name" id="" placeholder=""><br>

            <label for="">Last Name :- </label>
            <input type="text" name="l_name" id="" placeholder=""><br>

            <label for="">Course :- </label>
            <select name="course" id="">
                <option value="BCA" name="course">BCA</option>
                <option value="BBA" name="course">BBA</option>
                <option value="BSC" name="course">BSC</option>
                <option value="B.Com" name="course">B.Com</option>
            </select><br>

            <label for="">Gender :- </label>
            <input type="radio" name="gender" id="" value="Male">Male
            <input type="radio" name="gender" id="" value="Female">Female
            <input type="radio" name="gender" id="" value="Other">Other <br>


            <label for="">Phone :- </label>
            <input type="number" name="phone" id="" placeholder="+91 "> <br>

            <label for="">Current Address :- </label>
            <textarea name="address" id="" cols="30" rows="3" placeholder="Current address"></textarea><br>

            <label for="">Email</label>
            <input type="email" name="email" id="" placeholder=""><br>

            <label for="">Password :- </label>
            <input type="password" name="password" id=""><br>

            <label for="">Re-Type Password</label>
            <input type="password" name="re-type_password"  id=""> <br>

            <button type="submit" name="Reg_btn">Register</button>

        </form>

    </center>




    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
        crossorigin="anonymous"></script>
</body>

</html>