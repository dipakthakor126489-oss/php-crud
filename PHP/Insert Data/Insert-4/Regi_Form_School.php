<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Registration Form</title>
</head>
<body>

    <center>

    <h2>Registration Form School</h2>

    <h3>Student Information</h3>
    <form action="Regi_Form_School_Backend.php" method="POST">
        <label>Student's Full Name:</label>
        <input type="text" name="student_name"><br><br>

        <label>Date of Birth:</label>
        <input type="text" name="dob" placeholder="DD/MM/YYYY"><br><br>

        <label>Gender:</label>
        <input type="radio" name="gender" value="Male"> Male
        <input type="radio" name="gender" value="Female"> Female
        <input type="radio" name="gender" value="Prefer not to say"> Prefer not to say<br><br>

        <label>Grade Applying For:</label>
        <input type="text" name="grade"><br><br>

        <label>Previous School:</label>
        <input type="text" name="previous_school"><br><br>

        <label>Special Needs/Allergies:</label>
        <input type="text" name="allergies"><br><br>

        <h3>Parent/Guardian Information</h3>
        <label>Parent/Guardian Full Name:</label>
        <input type="text" name="parent_name"><br><br>

        <label>Relationship to Student:</label>
        <input type="text" name="relationship"><br><br>

        <label>Email Address:</label>
        <input type="email" name="email"><br><br>

        <label>Contact Number:</label>
        <input type="text" name="contact"><br><br>

        <label>Address:</label>
        <input type="text" name="address"><br><br>

        <label>City:</label>
        <input type="text" name="city"><br><br>

        <label>State:</label>
        <input type="text" name="state"><br><br>

        <label>Zip Code:</label>
        <input type="text" name="zip"><br><br>

        <h3>Academic Information</h3>
        <label>Subjects of Interest:</label>
        <input type="text" name="subjects"><br><br>

        <label>Extracurricular Interests:</label>
        <input type="text" name="extracurricular"><br><br>

        <h3>Emergency Contact Information</h3>
        <label>Name:</label>
        <input type="text" name="emergency_name"><br><br>

        <label>Relationship:</label>
        <input type="text" name="emergency_relationship"><br><br>

        <label>Phone Number:</label>
        <input type="text" name="emergency_phone"><br><br>

        <input type="submit" name="Regi_school_btn" value="Submit">
    </form>
    </center>

</body>
</html>
