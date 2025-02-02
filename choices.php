<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choices</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(-45deg, #ff9a9e, #fad0c4, #fbc2eb, #a1c4fd);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
        }

        .container {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            max-width: 1200px;
            width: 90%;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
            padding: 20px;
        }

        .left-content {
            flex: 1;
            padding: 20px;
        }

        .left-content .alert {
            margin-bottom: 15px;
        }

        .center-line {
            width: 1px;
            background: #ccc;
            height: 100%;
            margin: 0 20px;
        }

        .right-content {
            flex: 1;
            text-align: center;
        }

        .right-content .button-container {
            animation: fadeInScale 1s ease-in-out;
        }

        .button-container a {
            display: inline-block;
            margin: 15px 10px;
            padding: 15px 30px;
            font-size: 16px;
            font-weight: bold;
            color: #fff;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .button-container a:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.3);
        }

        .btn-info {
            background-color: #17a2b8;
        }

        .btn-dark {
            background-color: #343a40;
        }

        .btn-warning {
            background-color: #ffc107;
        }

        .btn-success {
            background-color: #28a745;
        }

        .btn-danger {
            background-color: #dc3545;
        }

        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.8);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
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

        .text-danger {
            font-size: 18px;
            font-weight: bold;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                text-align: center;
            }

            .center-line {
                width: 100%;
                height: 1px;
                margin: 20px 0;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Left Section -->
        <div class="left-content">
            <div class="alert alert-danger">Borrow if you will use within a day and return within that day</div>
            <div class="alert alert-danger">Gatepass if you use the device outside the building</div>
        </div>

        <!-- Vertical Line -->
        <div class="center-line"></div>

        <!-- Right Section -->
        <div class="right-content">
            <?php
            // Get the department from the URL parameter
            $department = isset($_GET['department']) ? $_GET['department'] : null;

            // Define buttons for each department
            $buttons = [
                'ITS' => '
                    <div class="button-container">
                        <div class="alert alert-danger">You are requesting in ITS department</div>
                        <a href="its_borrow.php" class="btn btn-info">ITS Borrow</a>
                        <a href="its_viewing_request.php" class="btn btn-info">ITS Gatepass</a>
                    </div>
                ',
                'FTS' => '
                    <div class="button-container">
                        <div class="alert alert-danger">You are requesting in FTS department</div>
                        <a href="fts_borrow.php" class="btn btn-dark">FTS Borrow</a>
                        <a href="fts_viewing_request.php" class="btn btn-dark">FTS Gatepass</a>
                    </div>
                ',
                'EAO' => '
                    <div class="button-container">
                        <div class="alert alert-danger">You are requesting in EAO department</div>
                        <a href="eao_borrow.php" class="btn btn-warning">EAO Borrow</a>
                        <a href="eao_viewing_request.php" class="btn btn-warning">EAO Gatepass</a>
                    </div>
                ',
                'HRM' => '
                    <div class="button-container">
                        <div class="alert alert-danger">You are requesting in HRM department</div>
                        <a href="hrm_borrow.php" class="btn btn-success">HRM Borrow</a>
                        <a href="hrm_viewing_request.php" class="btn btn-success">HRM Gatepass</a>
                    </div>
                ',
                'Nursing' => '
                    <div class="button-container">
                        <div class="alert alert-danger">You are requesting in Nursing department</div>
                        <a href="nursing_borrow.php" class="btn btn-danger">Nursing Borrow</a>
                        <a href="nursing_viewing_request.php" class="btn btn-danger">Nursing Gatepass</a>
                    </div>
                ',
                'Deans' => '
                    <div class="button-container">
                        <div class="alert alert-danger">You are requesting in Deans department</div>
                        <a href="dean_borrow.php" class="btn btn-info">Deans Borrow</a>
                        <a href="dean_viewing_request.php" class="btn btn-info">Deans Gatepass</a>
                    </div>
                '
            ];

            // Display the buttons for the selected department
            if ($department && isset($buttons[$department])) {
                echo $buttons[$department];
            } else {
                echo '<p class="text-danger">Invalid department or no department selected.</p>';
            }
            ?>
        </div>
    </div>
</body>

</html>