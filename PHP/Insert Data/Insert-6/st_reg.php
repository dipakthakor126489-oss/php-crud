<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Student Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="card shadow-lg p-4" style="width: 400px;">
            <h3 class="text-center">Student Registration</h3>
            <hr>
            <form action="st_reg_Backend.php" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="registration_username" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="registration_email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="tel" name="registration_number" class="form-control" maxlength="10" placeholder="Enter your number"  required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="registration_password" class="form-control" placeholder="Enter your password" required>
                </div>
                <div class="form-group">
                    <label>Gender</label>
                    <input type="radio" name="registration_gender" value="Male"> Male
                    <input type="radio" name="registration_gender" value="Female"> Female
                    <input type="radio" name="registration_gender" value="Other"> Other
                </div>
                <div class="form-group">
                    <label>City</label>
                    <select name="registration_city" id="">
                        <option name="registration_city" value="Gandhinagar">Gandhinagar</option>
                        <option name="registration_city" value="Kalol">Kalol</option>
                        <option name="registration_city" value="Ahemedabad">Ahemedabad</option>
                        <option name="registration_city" value="Surat">Surat</option>
                    </select>
                </div>
                <button type="submit" name="registration_btn" class="btn btn-primary btn-block">Register</button>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html>