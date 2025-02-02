<?php
session_start();
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="login/fonts/icomoon/style.css">
    <link rel="stylesheet" href="login/css/owl.carousel.min.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="login/css/bootstrap.min.css">
    
    <!-- Style -->
    <link rel="stylesheet" href="login/css/style.css">
    
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    <title>Login #4</title>
  </head>
  <body>


  <div class="d-md-flex half">
    <div class="bg" style="background-image: url('assets/img/feu-background-1.jpg');"></div>
    <div class="contents">

      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-md-12">
            <div class="form-block mx-auto">
              <div class="text-center mb-5">
                <h3>Forgot Password<strong></strong></h3>
              </div>
              <form id="forgotPasswordForm">
                <!-- Step 1: Enter Email -->
                <div class="form-group" id="emailGroup">
                  <label for="email">Email</label>
                  <input type="text" name="email" id="forgot_email" class="form-control" required>
                  &nbsp;
                  <button type="button" id="sendOtpBtn" class="btn btn-block btn-primary">Send OTP</button>
                </div>

                <!-- Step 2: Enter OTP -->
                <div class="form-group" id="otpGroup" style="display:none;">
                  <label for="otp">Enter OTP</label>
                  <input type="text" name="otp" id="otp" class="form-control" required maxlength="4">
                  &nbsp;
                  <button type="button" id="verifyOtpBtn" class="btn btn-block btn-primary">Verify OTP</button>
                </div>

                <!-- Step 3: Set New Password -->
                <div class="form-group" id="passwordGroup" style="display:none;">
                  <label for="password">New Password</label>
                  <input type="password" name="password" id="forgot_password" class="form-control" required>
                </div>
                <div class="form-group" id="confirmPasswordGroup" style="display:none;">
                  <label for="confirm_password">Confirm Password</label>
                  <input type="password" name="confirm_password" id="forgot_confirm_password" class="form-control" required>
                </div>

                <div class="container" id="passwordIndicators" style="display:none;">
                  <ul>
                    <li id="lengthIndicator" class="invalid">Minimum 8 characters</li>
                    <li id="uppercaseIndicator" class="invalid">At least one uppercase letter</li>
                    <li id="lowercaseIndicator" class="invalid">At least one lowercase letter</li>
                    <li id="numberIndicator" class="invalid">At least one number</li>
                    <li id="specialIndicator" class="invalid">At least one special character</li>
                  </ul>
                </div>

                <button type="submit" class="forgotBtn btn btn-block btn-primary" style="display:none;">Submit</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>


  </div>



  <script src="login/js/jquery-3.3.1.min.js"></script>
  <script src="login/js/popper.min.js"></script>
  <script src="login/js/bootstrap.min.js"></script>
  <script src="login/js/main.js"></script>
</body>

</html>

<style>
    #passwordIndicators {
        list-style-type: none;
        padding: 0;
    }

    #passwordIndicators li {
        color: red;
    }

    #passwordIndicators li.valid {
        color: green;
    }
</style>


<?php
include 'query/password_ajax.php';
include 'layouts/script.php';
?>