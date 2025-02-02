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
    <form method="POST" action="../generate_excel.php">
        <div class="form-header">
            <h3>FAR EASTERN COLLEGE-SILANG, INC</h3>
            <!-- <h3>PROPERTY DEPARTMENT</h3> -->
            <h5>REQUEST FOR PROPERTY TRANSFER & GATE PASS</h5>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">RPTGP #: <input type="text" name="rptgp" class="form-control" placeholder="Enter RPTGP Number"></div>
            <div class="col-md-6 text-end">Date: <input type="date" name="date" class="form-control"></div>
        </div>
        <p>We request the transfer/gate pass of the items listed below:</p>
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
                <tr>
                    <td><input type="number" name="items[0][qty]" class="form-control"></td>
                    <td><input type="text" name="items[0][unit]" class="form-control"></td>
                    <td><input type="text" name="items[0][prop_no]" class="form-control"></td>
                    <td><input type="text" name="items[0][description]" class="form-control"></td>
                    <td><input type="text" name="items[0][return]" class="form-control"></td>
                    <td><input type="date" name="items[0][date]" class="form-control"></td>
                    <td><input type="text" name="items[0][signature]" class="form-control"></td>
                </tr>

                <tr>
                    <td><input type="number" name="items[0][qty]" class="form-control"></td>
                    <td><input type="text" name="items[0][unit]" class="form-control"></td>
                    <td><input type="text" name="items[0][prop_no]" class="form-control"></td>
                    <td><input type="text" name="items[0][description]" class="form-control"></td>
                    <td><input type="text" name="items[0][return]" class="form-control"></td>
                    <td><input type="date" name="items[0][date]" class="form-control"></td>
                    <td><input type="text" name="items[0][signature]" class="form-control"></td>
                </tr>

            </tbody>
        </table>
        <h5>Purpose</h5>
        <td><input type="text" name="purpose" class="form-control" placeholder="Purpose"></td><br>
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th colspan="1">LOCATION OF ASSET</th>
                    <td><input type="text" class="form-control" placeholder="Location"></td>
                    <th colspan="1">DESTINATION OF ASSET</th>
                    <td><input type="text" class="form-control" placeholder="Destination"></td>
                </tr>
                <tr>
                    <td>From:</td>
                    <td><input type="text" class="form-control" placeholder="Dept./Ins./Office"></td>
                    <td>To:</td>
                    <td><input type="text" class="form-control" placeholder="Dept./Ins./Office"></td>
                </tr>
                <tr>
                    <td>Focal Person/Printed Name & Signature:</td>
                    <td><input type="text" class="form-control" placeholder="Name & Signature"></td>
                    <td>Requestor/Office Printed Name & Signature:</td>
                    <td><input type="text" class="form-control" placeholder="Name & Signature"></td>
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
                    <td><input type="text" class="form-control" placeholder="Department Head"></td>
                    <td>Property Custodian:</td>
                    <td><input type="text" class="form-control" placeholder="Custodian Name"></td>
                </tr>
                <tr>
                    <td>Witness by:</td>
                    <td><input type="text" class="form-control" placeholder="Guard on Duty"></td>
                    <td>Approved by:</td>
                    <td><input type="text" class="form-control" placeholder="Veeps"></td>
                </tr>
            </tbody>
        </table>
        <div class="text-end text-small">Applicant's Copy | Version 2024</div>
        <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</body>

</html>