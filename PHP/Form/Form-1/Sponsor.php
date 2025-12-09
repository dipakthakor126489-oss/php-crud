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

        <h2>Sponsor Registration</h2><br>

        <form action="Sponsor_Backend.php" method="POST">
            <div class="row ">
                <div class="col-6  ">
                    <div class="row">
                        <div class="col-4">
                            <label for="">Prefix</label>

                        </div>
                        <div class="col-4">
                            <input type="text" name="Prefix_name" id="">

                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <label for="">Name</label>

                        </div>
                        <div class="col-4">
                            <input type="text" name="first_name" id="" placeholder="First Name">

                        </div>
                        <div class="col-4">
                            <input type="text" name="last_name" id="" placeholder="Last Name">

                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <label for="">Preferred Pronouns</label>

                        </div>
                        <div class="col-4">
                            <input type="text" name="Preferred" id="">

                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <label for="">Email</label>
                        </div>
                        <div class="col-4">
                            <input type="email" name="email" id="">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <label for="">Work Phone</label>
                        </div>
                        <div class="col-4">
                            <input type="text" name="work" id="">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <label for="">Cell Phone</label>
                        </div>
                        <div class="col-4">
                            <input type="text" name="cell" id="">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <label for="">Job Title</label>
                        </div>
                        <div class="col-4">
                            <input type="text" name="job" id="">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <label for="">Company</label>
                        </div>
                        <div class="col-4">
                            <input type="text" name="company" id="">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <label for="">Full Bussiness Address</label>
                        </div>
                        <div class="col-4">
                            <input type="text" name="full_business" id="">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <label for="">Company Website</label>
                        </div>
                        <div class="col-4">
                            <input type="text" name="website" id="">
                        </div>
                    </div>

                </div>
                <div class="col-6">

                    <div class="row">
                        <div class="col-4">
                            <label for="">Company Description</label>
                        </div>
                        <div class="col-4">
                            <input type="text" name="description" id="">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <label for="">Company Facebook Page</label>
                        </div>
                        <div class="col-4">
                            <input type="text" name="facebook" id="">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <label for="">Company Twitter Handle</label>
                        </div>
                        <div class="col-4">
                            <input type="text" name="twitter" id="">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <label for="">Company LinkedIn Handle</label>
                        </div>
                        <div class="col-4">
                            <input type="text" name="linkedIn" id="">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <label for="">Sponsorship Level</label>
                        </div>
                        <div class="col-4">
                            <input type="radio" name="sponser" value="Gold" id="">Gold <br>
                            <input type="radio" name="sponser" value="Diamond" id="" checked>Diamond <br>
                            <input type="radio" name="sponser" value="Platinum" id="">Platinum

                        </div>

                    </div>

                    <div class="row">
                        <div class="col-4">
                            <label for="">Additional Guests (Name,Email)</label>
                        </div>
                        <div class="col-4">
                            <input type="text" name="additional" id="">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" name="Sub_btn"> Send </button>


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