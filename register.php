<?php
ob_start();
session_start();

if (isset($_SESSION["authenticated"])) {
    if ($_SESSION["authenticated"] == "1") {
        header("Location: index.php");
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Register</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- intl-tel-input CSS -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css" />

    <link rel="stylesheet" href="css/main.css">
</head>

<body class="bg-secondary">

    <div class="container py-5">
        <div class="row">
            <div class="col-md-12">
                <h2 class="text-center mb-5">Hotel Management System Registration</h2>

                <div class="row">
                    <div class="col-md-6 mx-auto card-holder">
                        <div class="card border-secondary">

                            <div class="card-header">
                                <h3 class="mb-0 my-2">Sign Up</h3>
                            </div>

                            <div class="card-body">

                                <form class="form" autocomplete="off"
                                    id="registration-form"
                                    method="post">

                                    <!-- Name -->
                                    <div class="form-group">
                                        <label for="registrationFullName">Name</label>
                                        <input type="text"
                                            class="form-control"
                                            id="registrationFullName"
                                            name="registrationFullName"
                                            placeholder="Full name"
                                            required>
                                    </div>

                                    <!-- Phone -->
                                    <div class="form-group">
                                        <label for="registrationPhoneNumber">Phone Number</label>
                                        <br>
                                        <input type="tel"
                                            class="form-control"
                                            id="registrationPhoneNumber"
                                            placeholder="Enter phone number"
                                            required>

                                        <!-- Hidden field for full number -->
                                        <input type="hidden"
                                            id="fullPhoneNumber"
                                            name="registrationPhoneNumber">
                                    </div>

                                    <!-- Email -->
                                    <div class="form-group">
                                        <label for="registrationEmail">Email</label>
                                        <span class="text-danger">*</span>
                                        <input type="email"
                                            class="form-control"
                                            id="registrationEmail"
                                            name="registrationEmail"
                                            placeholder="email@domain.com"
                                            required>
                                    </div>

                                    <!-- Password -->
                                    <div class="form-group">
                                        <label for="registrationPassword">Password</label>
                                        <span class="text-danger">*</span>
                                        <input type="password"
                                            class="form-control"
                                            id="registrationPassword"
                                            name="registrationPassword"
                                            placeholder="Password"
                                            required>
                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="form-group">
                                        <label for="registrationPassword2">Confirm Password</label>
                                        <span class="text-danger">*</span>
                                        <input type="password"
                                            class="form-control"
                                            id="registrationPassword2"
                                            name="registrationPassword2"
                                            placeholder="Retype Password"
                                            required>
                                    </div>

                                    <div class="form-group">
                                        <p>Already registered?
                                            <a href="sign-in.php">Sign in here.</a>
                                        </p>
                                    </div>

                                    <div class="form-group">
                                        <a href="index.php" class="btn btn-dark">Home</a>
                                        <input type="submit"
                                            class="btn btn-primary float-right"
                                            name="registerSubmitBtn"
                                            value="Submit">
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- intl-tel-input JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>

    <!-- utils script -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>

    <script>
        var input = document.querySelector("#registrationPhoneNumber");

        var iti = window.intlTelInput(input, {
            initialCountry: "in",
            separateDialCode: true,
            preferredCountries: ["in", "us", "gb"],
        });

        document.querySelector("#registration-form").addEventListener("submit", function (e) {

            if (!iti.isValidNumber()) {
                alert("Please enter a valid phone number");
                e.preventDefault();
                return false;
            }

            var fullNumber = iti.getNumber();
            document.querySelector("#fullPhoneNumber").value = fullNumber;
        });
    </script>

</body>
</html>