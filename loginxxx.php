<?php
session_start();
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="login/fonts/icomoon/style.css">
  <link rel="stylesheet" href="login/css/bootstrap.min.css">
  <title>Login</title>

  <style>
    body {
      margin: 0;
      font-family: 'Roboto', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background: linear-gradient(-45deg, #ff9a9e, #fad0c4, #fbc2eb, #a1c4fd);
      background-size: 400% 400%;
      animation: gradientBG 8s ease infinite;
    }

    @keyframes gradientBG {
      0% {
        background-position: 0% 50%;
      }
      50% {
        background-position: 100% 50%;
      }
      100% {
        background-position: 0% 50%;
      }
    }

    .form-block {
      width: 100%;
      max-width: 420px;
      background: #ffffff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
      animation: fadeInScale 1s ease-in-out;
    }

    @keyframes fadeInScale {
      from {
        opacity: 0;
        transform: scale(0.9);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    .form-block h3 {
      margin-bottom: 20px;
      font-weight: 500;
      text-align: center;
    }

    .form-block img {
      display: block;
      margin: 0 auto 20px;
      max-width: 50%;
    }

    .btn-warning {
      background-color: #f8c146;
      color: white;
      font-weight: 500;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .btn-warning:hover {
      background-color: #f39c12;
      transform: scale(1.05);
      box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.2);
    }

    .department-buttons .btn-success {
      background-color: #28a745;
      color: white;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .department-buttons .btn-success:hover {
      transform: scale(1.05);
      box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.2);
    }

    .forgot-pass {
      color: #6c757d;
      text-decoration: none;
      font-size: 14px;
    }

    .forgot-pass:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .form-block {
        width: 90%;
      }
    }
  </style>
</head>

<body>
  <div class="form-block">
    <div class="text-center">
      <h5>Login to <strong>IMS</strong></h5>
      <img src="assets/img/feu-logo.png" alt="FEU Logo" width="15%">
    </div>
    <form id="loginForm">
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" class="form-control" name="password" id="password" placeholder="Your Password">
      </div>

      <div class="d-flex justify-content-between align-items-center mb-4">
        <label class="control control--checkbox">
          <input type="checkbox" checked>
          <span>Remember me</span>
        </label>
        <a href="forgot_password.php" class="forgot-pass">Forgot Password?</a>
      </div>

      <button type="submit" class="btn btn-warning btn-block">Log In</button>
    </form>

    <hr>

    <div class="text-center department-buttons">
      <div class="row">
        <div class="col-6 col-md-4 mb-3">
          <a href="choices.php?department=ITS" class="btn btn-success btn-block">ITS</a>
        </div>
        <div class="col-6 col-md-4 mb-3">
          <a href="choices.php?department=FTS" class="btn btn-success btn-block">FTS</a>
        </div>
        <div class="col-6 col-md-4 mb-3">
          <a href="choices.php?department=EAO" class="btn btn-success btn-block">EAO</a>
        </div>
        <div class="col-6 col-md-4 mb-3">
          <a href="choices.php?department=HRM" class="btn btn-success btn-block">HRM</a>
        </div>
        <div class="col-6 col-md-4 mb-3">
          <a href="choices.php?department=Nursing" class="btn btn-success btn-block">Nursing</a>
        </div>
        <div class="col-6 col-md-4 mb-3">
          <a href="choices.php?department=Deans" class="btn btn-success btn-block">Deans</a>
        </div>
      </div>
    </div>
  </div>

  <script src="login/js/jquery-3.3.1.min.js"></script>
  <script src="login/js/popper.min.js"></script>
  <script src="login/js/bootstrap.min.js"></script>
</body>

</html>
