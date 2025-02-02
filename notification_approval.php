<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<!-- swal.fire || toast notification -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- switch -->
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css"
    rel="stylesheet">
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.jqueryui.css">

<style>
    .modal-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-footer button {
        margin: 0 10px;
    }

    .modal-footer .approveRequestBtn {
        background-color: #28a745;
        color: white;
    }

    .modal-footer .disapproveRequestBtn {
        background-color: #dc3545;
        color: white;
    }

    .modal-footer button:hover {
        opacity: 0.8;
    }
</style>

<?php
$id = $_GET['id'];
$device_name = $_GET['device_name'];
$borrowers_name = $_GET['borrowers_name'];
$borrowers_email = $_GET['borrowers_email'];
$borrow_date = $_GET['borrow_date'];
$returned_date = $_GET['returned_date'];
$serial = $_GET['serial'];
$brand = $_GET['brand'];
$model = $_GET['model'];

// Assuming $id is set from the form
$query = "SELECT gatepass FROM table_clearance WHERE id = '$id'";
$query_run = mysqli_query($conn, $query);

if ($query_run) {
    $row = mysqli_fetch_assoc($query_run);
    $gatepass = $row['gatepass'];
    $input_label = ($gatepass == 'yes') ? 'Gatepass' : 'Borrow';
} else {
    die("Query failed: " . mysqli_error($conn));
}
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header position-relative">
            <h3 class="fw-bold mb-3">Notification Approval</h3>

            <!-- Breadcrumbs -->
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
                    <a href="#">Notification</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Notification List</a>
                </li>
            </ul>

            <!-- Report Button aligned to the right -->
            <form action="export_excel.php" method="POST" class="position-absolute" style="top: 0; right: 0;">
                <button type="submit" name="report_users" class="btn btn-primary">
                    Report
                </button>
            </form>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Notification Management</h4>
                        </div>
                    </div>

                    <?php if ($_SESSION['user_role'] !== 'property custodian'): ?>
                        <div class="card-body">
                            <form id="approvalRequestDevicesForm" method="POST">
                                <input type="hidden" class="form-control" id="id" name="id"
                                    value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                <input type="hidden" id="its_device" name="its_device"
                                    value="<?php echo htmlspecialchars($device_name, ENT_QUOTES, 'UTF-8'); ?>">

                                <div class="form-group">
                                    <label for="gatepassInput">Requested Type</label>
                                    <input type="text" class="form-control" id="gatepassInput" name="gatepassInput"
                                        value="<?php echo htmlspecialchars($input_label, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="device">Device</label>
                                    <input type="text" class="form-control" id="device" name="device_name"
                                        value="<?php echo htmlspecialchars($device_name, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="borrower_name">Borrower Name</label>
                                    <input type="text" class="form-control" name="emp_name"
                                        value="<?php echo htmlspecialchars($borrowers_name, ENT_QUOTES, 'UTF-8'); ?>"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label for="borrower_email">Borrower Email</label>
                                    <input type="email" class="form-control" name="emp_email"
                                        value="<?php echo htmlspecialchars($borrowers_email, ENT_QUOTES, 'UTF-8'); ?>"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label for="borrower_email">Date Borrow</label>
                                    <input type="text" class="form-control" name="date_deployed"
                                        value="<?php echo htmlspecialchars($borrow_date, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="borrower_email">Expected Return Date</label>
                                    <input type="text" class="form-control" name="returned_date"
                                        value="<?php echo htmlspecialchars($returned_date, ENT_QUOTES, 'UTF-8'); ?>"
                                        readonly>
                                </div>

                                <?php
                                $query = "SELECT * FROM table_inventory WHERE its_device = '$device_name' AND status = 'Active'";
                                $query_run = mysqli_query($conn, $query);

                                if (!$query_run) {
                                    die("Query failed: " . mysqli_error($conn));
                                }
                                ?>

                                <div class="form-group">
                                    <label for="deviceSelect">Select Device</label>
                                    <select id="deviceSelect" class="form-select" name="device_value" aria-label="Default select example" required>
                                        <option value="" disabled selected>Select Devices</option>
                                        <?php while ($row = mysqli_fetch_assoc($query_run)) { ?>
                                            <option value="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') ?>|<?= htmlspecialchars($row['serial'], ENT_QUOTES, 'UTF-8') ?>|<?= htmlspecialchars($row['model'], ENT_QUOTES, 'UTF-8') ?>|<?= htmlspecialchars($row['brand'], ENT_QUOTES, 'UTF-8') ?>">
                                                <?= htmlspecialchars($row['its_device'], ENT_QUOTES, 'UTF-8') ?> -
                                                <?= htmlspecialchars($row['serial'], ENT_QUOTES, 'UTF-8') ?> -
                                                <?= htmlspecialchars($row['brand'], ENT_QUOTES, 'UTF-8') ?> -
                                                <?= htmlspecialchars($row['model'], ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <!-- Submit Button -->
                                <div class="modal-footer">
                                    <button type="button" class="approveRequestBtn btn btn-success btn-sm"
                                        value="' . htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8') . '"
                                        data-status="approve">
                                        <i class="fa fa-check"></i> Approve
                                    </button>
                                    <button type="button" class="disapproveRequestBtn btn btn-danger btn-sm"
                                        value="' . htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8') . '"
                                        data-status="disapprove">
                                        <i class="fas fa-times-circle" style="font-size:14px"></i> Disapprove
                                    </button>
                                </div>
                            </form>
                        </div>









                        <!-- Property custodian viewing -->
                    <?php elseif ($_SESSION['user_role'] == 'property custodian'): ?>
                        <div class="card-body">
                            <form id="approvalRequestDevicesForm" method="POST">
                                <input type="text" class="form-control" id="id" name="id"
                                    value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                <input type="hidden" id="its_device" name="its_device"
                                    value="<?php echo htmlspecialchars($device_name, ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="form-group">
                                    <label for="device">Device</label>
                                    <input type="text" class="form-control" id="device" name="device_name"
                                        value="<?php echo htmlspecialchars($device_name, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="borrower_name">Borrower Name</label>
                                    <input type="text" class="form-control" name="emp_name"
                                        value="<?php echo htmlspecialchars($borrowers_name, ENT_QUOTES, 'UTF-8'); ?>"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label for="borrower_email">Borrower Email</label>
                                    <input type="email" class="form-control" name="emp_email"
                                        value="<?php echo htmlspecialchars($borrowers_email, ENT_QUOTES, 'UTF-8'); ?>"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label for="borrower_name">Serial</label>
                                    <input type="text" class="form-control" name="serial"
                                        value="<?php echo htmlspecialchars($serial, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="borrower_name">Brand</label>
                                    <input type="text" class="form-control" name="brand"
                                        value="<?php echo htmlspecialchars($brand, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="borrower_name">Model</label>
                                    <input type="text" class="form-control" name="model"
                                        value="<?php echo htmlspecialchars($model, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="borrower_email">Date Borrow</label>
                                    <input type="datetime" class="form-control" name="date_deployed"
                                        value="<?php echo htmlspecialchars($borrow_date, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="borrower_email">Expected Return Date</label>
                                    <input type="text" class="form-control" name="returned_date"
                                        value="<?php echo htmlspecialchars($returned_date, ENT_QUOTES, 'UTF-8'); ?>"
                                        readonly>
                                </div>

                                <!-- Submit Button -->
                                <div class="modal-footer">
                                    <button type="button" class="approveGatePassBtn btn btn-success btn-sm"
                                        value="' . htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8') . '"
                                        data-status="approve">
                                        <i class="fa fa-check"></i> Approve
                                    </button>
                                    <button type="button" class="disapproveGatePassRequestBtn btn btn-danger btn-sm"
                                        value="' . htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8') . '"
                                        data-status="disapprove">
                                        <i class="fas fa-times-circle" style="font-size:14px"></i> Disapprove
                                    </button>
                                </div>
                            </form>
                        </div>

                    <?php else: ?>
                        <h2>General User Dashboard</h2>
                        <!-- General user content goes here -->
                        <p>Welcome to the user portal. Access your information here.</p>

                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'query/approval_ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>