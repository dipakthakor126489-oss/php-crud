<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Registration Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #d9d9d9;
        }
        .container {
            max-width: 800px;
        }
        .card {
            background-color: #f2f3ef;
            border-radius: 10px;
            padding: 30px;
        }
        h3 {
            font-weight: bold;
        }
        hr {
            border-top: 2px solid #000;
        }
        label {
            font-weight: bold;
        }
        .form-group input[type="radio"] {
            margin-left: 10px;
        }
        .signature {
            margin-top: 20px;
            text-align: right;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="card shadow-lg">
            <h3 class="text-center">REGISTRATION FORM</h3>
            <hr>
            <form action="Student_Backend.php" method="POST">
                <h5>Personal Information</h5>
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Zip Code</label>
                        <input type="text" name="zip_code" class="form-control">
                    </div>
                    <div class="form-group col-md-6">
                        <label>City</label>
                        <input type="text" name="city" class="form-control">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Country</label>
                        <input type="text" name="country" class="form-control">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Place of Birth</label>
                        <input type="text" name="place_of_birth" class="form-control">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Gender</label><br>
                    <input type="radio" name="gender" value="Male"> Male
                    <input type="radio" name="gender" value="Female"> Female
                    <input type="radio" name="gender" value="Transgender"> Transgender
                    <input type="radio" name="gender" value="Non-Binary"> Non-Binary
                </div>
                
                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" class="form-control">
                </div>
                
                <div class="form-group">
                    <label>Marital Status</label><br>
                    <input type="radio" name="marital_status" value="Single"> Single
                    <input type="radio" name="marital_status" value="Married"> Married
                    <input type="radio" name="marital_status" value="Divorced"> Divorced
                    <input type="radio" name="marital_status" value="Other"> Other
                </div>
                
                <h5>Present Address (Residence)</h5>
                <div class="form-group">
                    <label>State</label>
                    <input type="text" name="present_state" class="form-control">
                </div>
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="present_city" class="form-control">
                </div>
                <div class="form-group">
                    <label>Zip Code</label>
                    <input type="text" name="present_zip_code" class="form-control">
                </div>
                <div class="form-group">
                    <label>Country</label>
                    <input type="text" name="present_country" class="form-control">
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="present_phone" class="form-control">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="present_email" class="form-control">
                </div>
                
                <h5>Permanent Address (Residence)</h5>
                <div class="form-group">
                    <label>State</label>
                    <input type="text" name="permanent_state" class="form-control">
                </div>
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="permanent_city" class="form-control">
                </div>
                <div class="form-group">
                    <label>Zip Code</label>
                    <input type="text" name="permanent_zip_code" class="form-control">
                </div>
                <div class="form-group">
                    <label>Country</label>
                    <input type="text" name="permanent_country" class="form-control">
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="permanent_phone" class="form-control">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="permanent_email" class="form-control">
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Register</button>
            </form>
            <p class="signature">(Signature) ___________________</p>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
