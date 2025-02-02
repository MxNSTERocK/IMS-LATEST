<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.dataTables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.dataTables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/select/3.0.0/css/select.dataTables.css">

<!-- Done -->
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.dataTables.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.html5.min.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/select/3.0.0/js/dataTables.select.js"></script>
<script src="https://cdn.datatables.net/select/3.0.0/js/select.dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.colVis.min.js"></script>

<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Generate Report</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="#">
                        <i class="icon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Report</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Generate Report</a>
                </li>
            </ul>
        </div>

        <div class="row">

            <!-- INVENTORY MANAGEMENT REPORT -->

            <?php if ($user_role !== 'property custodian'): ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="card-title">Inventory Management Report</div>
                                <button type="button" id="downloadButton" class="btn btn-primary" style="display: none;">Download</button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <!-- ADMIN AND ITS CUSTODIAN -->
                                    <?php if ($user_role == 'admin' or $user_role == 'its custodian'): ?>
                                        <table id="reportInventoryTable" class="table table-striped" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>DEVICE</th>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <tr>
                                                    <th>Device</th>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                </tr>
                                            </tfoot>
                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_inventory WHERE user_role = 'admin' OR user_role = 'its custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>

                                                            <td style="background-color: 
                                                                <?=
                                                                ($inv['status'] == 'active' || $inv['status'] == 'Active') ? 'green' : 
                                                                (($inv['status'] == 'defective' || $inv['status'] == 'Defective') ? 'orange' : 
                                                                (($inv['status'] == 'borrowed' || $inv['status'] == 'Borrowed') ? 'blue' : 
                                                                (($inv['status'] == 'dispose' || $inv['status'] == 'Dispose') ? 'red' : 'black'))); ?>;">
                                                                <?=
                                                                ($inv['status'] == 'active' || $inv['status'] == 'Active') ? 'Available' : 
                                                                (($inv['status'] == 'defective' || $inv['status'] == 'Defective') ? 'Defective' : 
                                                                (($inv['status'] == 'borrowed' || $inv['status'] == 'Borrowed') ? 'Not Available' : 
                                                                (($inv['status'] == 'dispose' || $inv['status'] == 'Dispose') ? 'Dispose' : $inv['status']))); ?>
                                                            </td>

                                                            <td><?= htmlspecialchars($inv['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>

                                    <?php endif; ?>
                                    <!-- FTS CUSTODIAN -->
                                    <?php if ($user_role == 'fts custodian'): ?>
                                        <table id="reportInventoryTable" class="table table-striped" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>DEVICE</th>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <tr>
                                                    <th>Device</th>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                </tr>
                                            </tfoot>
                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_inventory WHERE user_role = 'fts custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>

                                    <?php endif; ?>
                                    <!-- EAO CUSTODIAN -->
                                    <?php if ($user_role == 'eao custodian'): ?>
                                        <table id="reportInventoryTable" class="table table-striped" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>DEVICE</th>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <tr>
                                                    <th>Device</th>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                </tr>
                                            </tfoot>
                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_inventory WHERE user_role = 'eao custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>

                                    <?php endif; ?>
                                    <!-- HRM CUSTODIAN -->
                                    <?php if ($user_role == 'hrm custodian'): ?>
                                        <table id="reportInventoryTable" class="table table-striped" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>DEVICE</th>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <tr>
                                                    <th>Device</th>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                </tr>
                                            </tfoot>
                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_inventory WHERE user_role = 'hrm custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>

                                    <?php endif; ?>
                                    <!-- NURSING CUSTODIAN -->
                                    <?php if ($user_role == 'nursing custodian'): ?>
                                        <table id="reportInventoryTable" class="table table-striped" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>DEVICE</th>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <tr>
                                                    <th>Device</th>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                </tr>
                                            </tfoot>
                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_inventory WHERE user_role = 'nursing custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>

                                    <?php endif; ?>
                                    <!-- DEANS CUSTODIAN -->
                                    <?php if ($user_role == 'deans custodian'): ?>
                                        <table id="reportInventoryTable" class="table table-striped" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>DEVICE</th>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <tr>
                                                    <th>Device</th>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                </tr>
                                            </tfoot>
                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_inventory WHERE user_role = 'deans custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>

                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- REQUEST MANAGEMENT REPORT -->

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="card-title">Request Management Report</div>
                                <button type="button" id="downloadButton" class="btn btn-primary" style="display: none;">Download</button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <!-- ADMIN AND ITS CUSTODIAN -->
                                    <?php if ($user_role == 'admin' or $user_role == 'its custodian'): ?>
                                        <table id="reportRequestTable" class="table table-striped" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Borrower's Email</th>
                                                    <th>Borrower's Name</th>
                                                    <th>Device name</th>
                                                    <th>Brand</th>
                                                    <th>Serial</th>
                                                    <th>Request Type</th>
                                                    <th>Borrow Date</th>
                                                    <th>Returned Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>

                                            <tfoot>
                                                <th>Borrower's Email</th>
                                                <th>Borrower's Name</th>
                                                <th>Device name</th>
                                                <th>Brand</th>
                                                <th>Serial</th>
                                                <th>Request Type</th>
                                                <th>Borrow Date</th>
                                                <th>Returned Date</th>
                                                <th>Status</th>
                                            </tfoot>

                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_clearance WHERE user_role  = 'admin' OR user_role = 'its custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>

                                                            <?php
                                                            $backgroundColor = '';
                                                            $content = '';

                                                            if ($inv['gatepass'] === 'no') {
                                                                $backgroundColor = 'orange';
                                                                $content = 'Borrow';
                                                            } elseif (in_array($inv['gatepass'], ['app', 'dis', 'yes'])) {
                                                                $backgroundColor = 'yellow';
                                                                $content = 'Gatepass';
                                                            } else {
                                                                $content = htmlspecialchars($inv['gatepass'], ENT_QUOTES, 'UTF-8');
                                                            }
                                                            ?>
                                                            <td style="background-color: <?= htmlspecialchars($backgroundColor, ENT_QUOTES, 'UTF-8') ?>;">
                                                                <?= $content ?>
                                                            </td>

                                                            <td><?= htmlspecialchars($inv['borrow_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['returned_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>

                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>


                                        </table>
                                    <?php endif; ?>
                                    <!-- FTS CUSTODIAN -->
                                    <?php if ($user_role == 'fts custodian'): ?>
                                        <table id="reportRequestTable" class="table table-striped" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Borrower's Email</th>
                                                    <th>Borrower's Name</th>
                                                    <th>Device name</th>
                                                    <th>Brand</th>
                                                    <th>Serial</th>
                                                    <th>Request Type</th>
                                                    <th>Borrow Date</th>
                                                    <th>Returned Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>

                                            <tfoot>
                                                <th>Borrower's Email</th>
                                                <th>Borrower's Name</th>
                                                <th>Device name</th>
                                                <th>Brand</th>
                                                <th>Serial</th>
                                                <th>Request Type</th>
                                                <th>Borrow Date</th>
                                                <th>Returned Date</th>
                                                <th>Status</th>
                                            </tfoot>

                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_clearance WHERE user_role  = 'fts custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>

                                                            <?php
                                                            $backgroundColor = '';
                                                            $content = '';

                                                            if ($inv['gatepass'] === 'no') {
                                                                $backgroundColor = 'orange';
                                                                $content = 'Borrow';
                                                            } elseif (in_array($inv['gatepass'], ['app', 'dis', 'yes'])) {
                                                                $backgroundColor = 'yellow';
                                                                $content = 'Gatepass';
                                                            } else {
                                                                $content = htmlspecialchars($inv['gatepass'], ENT_QUOTES, 'UTF-8');
                                                            }
                                                            ?>
                                                            <td style="background-color: <?= htmlspecialchars($backgroundColor, ENT_QUOTES, 'UTF-8') ?>;">
                                                                <?= $content ?>
                                                            </td>

                                                            <td><?= htmlspecialchars($inv['borrow_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['returned_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>

                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>


                                        </table>
                                    <?php endif; ?>
                                    <!-- EAO CUSTODIAN -->
                                    <?php if ($user_role == 'eao custodian'): ?>
                                        <table id="reportRequestTable" class="table table-striped" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Borrower's Email</th>
                                                    <th>Borrower's Name</th>
                                                    <th>Device name</th>
                                                    <th>Brand</th>
                                                    <th>Serial</th>
                                                    <th>Request Type</th>
                                                    <th>Borrow Date</th>
                                                    <th>Returned Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>

                                            <tfoot>
                                                <th>Borrower's Email</th>
                                                <th>Borrower's Name</th>
                                                <th>Device name</th>
                                                <th>Brand</th>
                                                <th>Serial</th>
                                                <th>Request Type</th>
                                                <th>Borrow Date</th>
                                                <th>Returned Date</th>
                                                <th>Status</th>
                                            </tfoot>

                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_clearance WHERE user_role  = 'eao custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>

                                                            <?php
                                                            $backgroundColor = '';
                                                            $content = '';

                                                            if ($inv['gatepass'] === 'no') {
                                                                $backgroundColor = 'orange';
                                                                $content = 'Borrow';
                                                            } elseif (in_array($inv['gatepass'], ['app', 'dis', 'yes'])) {
                                                                $backgroundColor = 'yellow';
                                                                $content = 'Gatepass';
                                                            } else {
                                                                $content = htmlspecialchars($inv['gatepass'], ENT_QUOTES, 'UTF-8');
                                                            }
                                                            ?>
                                                            <td style="background-color: <?= htmlspecialchars($backgroundColor, ENT_QUOTES, 'UTF-8') ?>;">
                                                                <?= $content ?>
                                                            </td>

                                                            <td><?= htmlspecialchars($inv['borrow_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['returned_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>

                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>


                                        </table>
                                    <?php endif; ?>
                                    <!-- NURSING CUSTODIAN -->
                                    <?php if ($user_role == 'nursing custodian'): ?>
                                        <table id="reportRequestTable" class="table table-striped" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Borrower's Email</th>
                                                    <th>Borrower's Name</th>
                                                    <th>Device name</th>
                                                    <th>Brand</th>
                                                    <th>Serial</th>
                                                    <th>Request Type</th>
                                                    <th>Borrow Date</th>
                                                    <th>Returned Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>

                                            <tfoot>
                                                <th>Borrower's Email</th>
                                                <th>Borrower's Name</th>
                                                <th>Device name</th>
                                                <th>Brand</th>
                                                <th>Serial</th>
                                                <th>Request Type</th>
                                                <th>Borrow Date</th>
                                                <th>Returned Date</th>
                                                <th>Status</th>
                                            </tfoot>

                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_clearance WHERE user_role  = 'nursing custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>

                                                            <?php
                                                            $backgroundColor = '';
                                                            $content = '';

                                                            if ($inv['gatepass'] === 'no') {
                                                                $backgroundColor = 'orange';
                                                                $content = 'Borrow';
                                                            } elseif (in_array($inv['gatepass'], ['app', 'dis', 'yes'])) {
                                                                $backgroundColor = 'yellow';
                                                                $content = 'Gatepass';
                                                            } else {
                                                                $content = htmlspecialchars($inv['gatepass'], ENT_QUOTES, 'UTF-8');
                                                            }
                                                            ?>
                                                            <td style="background-color: <?= htmlspecialchars($backgroundColor, ENT_QUOTES, 'UTF-8') ?>;">
                                                                <?= $content ?>
                                                            </td>

                                                            <td><?= htmlspecialchars($inv['borrow_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['returned_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>

                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>


                                        </table>
                                    <?php endif; ?>
                                    <!-- DEANS CUSTODIAN -->
                                    <?php if ($user_role == 'deans custodian'): ?>
                                        <table id="reportRequestTable" class="table table-striped" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Borrower's Email</th>
                                                    <th>Borrower's Name</th>
                                                    <th>Device name</th>
                                                    <th>Brand</th>
                                                    <th>Serial</th>
                                                    <th>Request Type</th>
                                                    <th>Borrow Date</th>
                                                    <th>Returned Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>

                                            <tfoot>
                                                <th>Borrower's Email</th>
                                                <th>Borrower's Name</th>
                                                <th>Device name</th>
                                                <th>Brand</th>
                                                <th>Serial</th>
                                                <th>Request Type</th>
                                                <th>Borrow Date</th>
                                                <th>Returned Date</th>
                                                <th>Status</th>
                                            </tfoot>

                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_clearance WHERE user_role  = 'deans custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>

                                                            <?php
                                                            $backgroundColor = '';
                                                            $content = '';

                                                            if ($inv['gatepass'] === 'no') {
                                                                $backgroundColor = 'orange';
                                                                $content = 'Borrow';
                                                            } elseif (in_array($inv['gatepass'], ['app', 'dis', 'yes'])) {
                                                                $backgroundColor = 'yellow';
                                                                $content = 'Gatepass';
                                                            } else {
                                                                $content = htmlspecialchars($inv['gatepass'], ENT_QUOTES, 'UTF-8');
                                                            }
                                                            ?>
                                                            <td style="background-color: <?= htmlspecialchars($backgroundColor, ENT_QUOTES, 'UTF-8') ?>;">
                                                                <?= $content ?>
                                                            </td>

                                                            <td><?= htmlspecialchars($inv['borrow_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['returned_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>

                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>


                                        </table>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

            <!-- INVENTORY MANAGEMENT FOR PROPERTY -->
            <?php if ($user_role == 'property custodian'): ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="card-title">Inventory Management Report</div>
                                <button type="button" id="downloadButton" class="btn btn-primary" style="display: none;">Download</button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <?php if ($user_role == 'property custodian'): ?>
                                        <table id="reportInventoryTable" class="table table-striped" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>DEVICE</th>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <tr>
                                                    <th>Device</th>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Serial No.</th>
                                                    <th>Status</th>
                                                    <th>Location</th>
                                                </tr>
                                            </tfoot>
                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_inventory";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>

                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- REQUEST MANAGEMENT FOR PROPERTY -->

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="card-title">Request Management Report</div>
                                <button type="button" id="downloadButton" class="btn btn-primary" style="display: none;">Download</button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <?php if ($user_role == 'property custodian'): ?>
                                        <table id="reportRequestTable" class="table table-striped" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Borrower's Email</th>
                                                    <th>Borrower's Name</th>
                                                    <th>Device name</th>
                                                    <th>Brand</th>
                                                    <th>Serial</th>
                                                    <th>Request Type</th>
                                                    <th>Borrow Date</th>
                                                    <th>Returned Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>

                                            <tfoot>
                                                <th>Borrower's Email</th>
                                                <th>Borrower's Name</th>
                                                <th>Device name</th>
                                                <th>Brand</th>
                                                <th>Serial</th>
                                                <th>Request Type</th>
                                                <th>Borrow Date</th>
                                                <th>Returned Date</th>
                                                <th>Status</th>
                                            </tfoot>

                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_clearance";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>

                                                            <?php
                                                            $backgroundColor = '';
                                                            $content = '';

                                                            if ($inv['gatepass'] === 'no') {
                                                                $backgroundColor = 'orange';
                                                                $content = 'Borrow';
                                                            } elseif (in_array($inv['gatepass'], ['app', 'dis', 'yes'])) {
                                                                $backgroundColor = 'yellow';
                                                                $content = 'Gatepass';
                                                            } else {
                                                                $content = htmlspecialchars($inv['gatepass'], ENT_QUOTES, 'UTF-8');
                                                            }
                                                            ?>
                                                            <td style="background-color: <?= htmlspecialchars($backgroundColor, ENT_QUOTES, 'UTF-8') ?>;">
                                                                <?= $content ?>
                                                            </td>

                                                            <td><?= htmlspecialchars($inv['borrow_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['returned_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>

                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>


                                        </table>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>
</div>

<script>
    let table = new DataTable('#reportInventoryTable', {
        layout: {
            topStart: {
                buttons: [{
                        extend: 'copy',
                        className: 'btn btn-secondary', // Adds Bootstrap secondary color
                        text: 'Copy' // Custom button text
                    },
                    {
                        extend: 'csv',
                        className: 'btn btn-info', // Adds Bootstrap info color
                        text: 'CSV'
                    },
                    {
                        extend: 'excelHtml5',
                        className: 'btn btn-success', // Adds Bootstrap success color
                        text: 'Excel',
                        autoFilter: true,
                        sheetName: 'Exported data',
                        exportOptions: {
                            columns: ':visible:not(:last-child)',
                            footer: false
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        className: 'btn btn-danger', // Adds Bootstrap danger color
                        text: 'PDF',
                        exportOptions: {
                            columns: ':visible:not(:last-child)',
                            footer: false
                        }
                    },
                    {
                        extend: 'print',
                        className: 'btn btn-warning', // Adds Bootstrap warning color
                        text: 'Print all',
                        exportOptions: {
                            columns: ':visible:not(:last-child)',
                            footer: false,
                            modifier: {
                                selected: null
                            }
                        }
                    },
                    {
                        extend: 'colvis',
                        className: 'btn btn-primary', // Adds Bootstrap primary color
                        text: 'Column Visibility'
                    }
                ]
            }
        },
        select: true,
        initComplete: function() {
            // Add styled dropdown filters to each footer cell except the last one (Action column)
            this.api()
                .columns()
                .every(function() {
                    let column = this;

                    // Skip the Action column
                    if (column.index() === 6) {
                        return;
                    }

                    let select = document.createElement('select');
                    select.className = 'form-select form-select-sm'; // Add Bootstrap styling
                    select.style.width = '100%';
                    select.innerHTML = `<option value="">All</option>`; // Default option

                    // Populate the dropdown with unique column values
                    column
                        .data()
                        .unique()
                        .sort()
                        .each(function(d) {
                            select.innerHTML += `<option value="${d}">${d}</option>`;
                        });

                    // Append the dropdown to the footer cell
                    column.footer().appendChild(select);

                    // Filter the column when a value is selected
                    select.addEventListener('change', function() {
                        column.search(this.value).draw();
                    });
                });
        }
    });

    let requestTabletable = new DataTable('#reportRequestTable', {
        layout: {
            topStart: {
                buttons: [{
                        extend: 'copy',
                        className: 'btn btn-secondary', // Adds Bootstrap secondary color
                        text: 'Copy' // Custom button text
                    },
                    {
                        extend: 'csv',
                        className: 'btn btn-info', // Adds Bootstrap info color
                        text: 'CSV'
                    },
                    {
                        extend: 'excelHtml5',
                        className: 'btn btn-success', // Adds Bootstrap success color
                        text: 'Excel',
                        autoFilter: true,
                        sheetName: 'Exported data',
                        exportOptions: {
                            columns: ':visible:not(:last-child)',
                            footer: false
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        className: 'btn btn-danger', // Adds Bootstrap danger color
                        text: 'PDF',
                        exportOptions: {
                            columns: ':visible:not(:last-child)',
                            footer: false
                        }
                    },
                    {
                        extend: 'print',
                        className: 'btn btn-warning', // Adds Bootstrap warning color
                        text: 'Print all',
                        exportOptions: {
                            columns: ':visible:not(:last-child)',
                            footer: false,
                            modifier: {
                                selected: null
                            }
                        }
                    },
                    {
                        extend: 'colvis',
                        className: 'btn btn-primary', // Adds Bootstrap primary color
                        text: 'Column Visibility'
                    }
                ]
            }
        },
        select: true,
        initComplete: function() {
            // Add styled dropdown filters to each footer cell except the last one (Action column)
            this.api()
                .columns()
                .every(function() {
                    let column = this;

                    // Skip the Action column (adjust index as needed)
                    if (column.index() === 6) {
                        return;
                    }

                    let select = document.createElement('select');
                    select.className = 'form-select form-select-sm'; // Add Bootstrap styling
                    select.style.width = '100%';
                    select.innerHTML = `<option value="">All</option>`; // Default option

                    // Populate the dropdown with unique column values
                    column
                        .data()
                        .unique()
                        .sort()
                        .each(function(d) {
                            select.innerHTML += `<option value="${d}">${d}</option>`;
                        });

                    // Append the dropdown to the footer cell
                    column.footer().appendChild(select);

                    // Filter the column when a value is selected
                    select.addEventListener('change', function() {
                        column.search(this.value).draw();
                    });
                });
        }
    });
</script>

<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>