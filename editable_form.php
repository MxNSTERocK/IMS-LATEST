<?php
include 'query/auth.php';
include 'database.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Transfer & Gate Pass</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }

        .form-container {
            border: 2px solid black;
            padding: 20px;
            background: white;
        }

        .form-header {
            text-align: center;
            margin-bottom: 10px;
        }

        .form-header h1,
        .form-header h3 {
            margin: 0;
        }

        .table-bordered td,
        .table-bordered th {
            border: 1px solid black !important;
        }

        .signature-line {
            border-bottom: 1px solid black;
            display: inline-block;
            width: 100%;
        }

        .text-small {
            font-size: 0.85em;
        }
    </style>
</head>

<body>
    <div class="container form-container">
        <form method="POST" action="print_gatepass.php">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($_GET['id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        <!-- <form method="GET" action="print_gatepass.php"> -->
            <div class="form-header">
                <h3>FAR EASTERN COLLEGE-SILANG, INC</h3>
                <!-- <h3>PROPERTY DEPARTMENT</h3> -->
                <h5>REQUEST FOR PROPERTY TRANSFER & GATE PASS</h5>
            </div>
            <br>

            <div class="row mb-3">
                <div class="col-md-6 text-end">
                    RPTGP #: <input type="text" name="rptgp" class="form-control" placeholder="Enter RPTGP Number">
                </div>
                <div class="col-md-6 text-end">
                    Date: <input type="date" name="date" class="form-control">
                </div>
            </div>


            <p>We request the transfer/gate pass of the items listed below:</p>
            <?php
            $id = $_GET['id']; // Get the ID from the URL

            $borrowerQuery = "
    SELECT 
        clearance.device_name, 
        clearance.serial, 
        inventory.brand, 
        inventory.model
    FROM 
        table_clearance AS clearance
    INNER JOIN 
        table_inventory AS inventory 
    ON 
        clearance.device_id = inventory.id
    WHERE 
        clearance.id = $id
";

            $borrowerResult = $conn->query($borrowerQuery);

            $deviceName = '';
            $serialNumber = '';

            if ($borrowerResult && $borrowerData = $borrowerResult->fetch_assoc()) {
                // $borrowersName = $borrowerData['borrowers_name'];
                $deviceName = $borrowerData['device_name'];
                $serialNumber = $borrowerData['serial'];
                $brand = $borrowerData['brand'];
                $model = $borrowerData['model'];
            } else {
                $borrowersName = 'No Data'; // Fallback text if no data is found
            }
            ?>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Qty</th>
                        <th>Unit</th>
                        <th>Prop No.</th>
                        <th>Item & Description</th>
                        <th>Return</th>
                        <th>Date</th>
                        <th>Printed Name & Signature</th>
                    </tr>
                </thead>

                <tbody>
                    <!-- First row -->
                    <tr>
                        <td><input type="number" name="items[0][qty]" class="form-control"></td>
                        <td><input type="text" name="items[0][unit]" class="form-control"></td>
                        <td><input type="text" name="items[0][prop_no]" class="form-control"></td>
                        <td class="text-center">
                            <?php echo $deviceName; ?><br>
                            <?php echo $brand; ?><br>
                            <?php echo $model; ?><br>
                            <?php echo $serialNumber; ?>
                        </td>
                        <td><input type="text" name="items[0][return]" class="form-control"></td>
                        <td><input type="date" name="items[0][date]" class="form-control"></td>
                        <td><input type="text" name="items[0][signature]" class="form-control"></td>
                    </tr>

                    <!-- Second row -->
                    <tr>
                        <td><input type="number" name="items[1][qty]" class="form-control"></td>
                        <td><input type="text" name="items[1][unit]" class="form-control"></td>
                        <td><input type="text" name="items[1][prop_no]" class="form-control"></td>
                        <td><input type="text" name="items[1][description]" class="form-control"></td>
                        <td><input type="text" name="items[1][return]" class="form-control"></td>
                        <td><input type="date" name="items[1][date]" class="form-control"></td>
                        <td><input type="text" name="items[1][signature]" class="form-control"></td>
                    </tr>
                </tbody>

            </table>

            <h5>Purpose</h5>
            <td><input type="text" name="purpose" class="form-control" placeholder="Purpose"></td><br>

            <div class="row mb-3">
                <div class="col text-center">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="gatepass" name="gatepass">
                        <label class="form-check-label" for="checkbox1">Gate Pass</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="borrow" name="borrow">
                        <label class="form-check-label" for="checkbox2">Borrow</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="transfer" name="transfer">
                        <label class="form-check-label" for="checkbox3">Transfer</label>
                    </div>
                </div>
            </div>


            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th colspan="1">LOCATION OF ASSET</th>
                        <td><input type="hidden" class="form-control" placeholder="Location"></td>
                        <th colspan="1">DESTINATION OF ASSET</th>
                        <td><input type="hidden" class="form-control" placeholder="Destination"></td>
                    </tr>
                    <tr>
                        <td>From:</td>
                        <td><input type="text" class="form-control" name="from" placeholder="Current Place"></td>
                        <td>To:</td>
                        <td><input type="text" class="form-control" name="to" placeholder="Destination Place"></td>
                    </tr>
                    <tr>
                        <td>Focal Person/Printed Name & Signature:</td>
                        <td><input type="text" class="form-control" name="focal" placeholder="Enter Focal Person Name"></td>
                        <td>Requestor/Office Printed Name & Signature:</td>
                        <td><input type="text" class="form-control" placeholder="Enter Requestor Name"></td>
                    </tr>
                </tbody>
            </table>
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <td>Requested by:</td>
                        <td><input type="hidden" class="form-control" placeholder="Name"></td>
                        <td>Noted by:</td>
                        <td><input type="hidden" class="form-control" placeholder="Name"></td>
                    </tr>
                    <tr>
                        <td>Dept./Ins./Office:</td>
                        <td><input type="text" class="form-control" name="head" placeholder="Department Head"></td>
                        <td>Property Custodian:</td>
                        <td><input type="text" class="form-control" name="custodian" placeholder="Property Custodian Name"></td>
                    </tr>
                    <tr>
                        <td>Witness by:</td>
                        <td><input type="text" class="form-control" name="guard" placeholder="Guard on Duty"></td>
                        <td>Approved by:</td>
                        <td><input type="text" class="form-control" name="veeps" placeholder="Veeps"></td>
                    </tr>
                </tbody>
            </table>
            <div class="text-end text-small">Applicant's Copy | Version 2024</div>

            <hr>

            <!-- <div class="text-end py-1">
                <a href="print_gatepass.php?id=<?php echo $id; ?>" class="btn btn-primary">Download</a>
            </div> -->

            <div class="text-end py-1"> 
            <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>

    </div>
</body>

</html>