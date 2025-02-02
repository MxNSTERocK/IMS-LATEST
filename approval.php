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
    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 26px;
    }

    .switch input {
        display: none;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #d9534f;
        border-radius: 50px;
        transition: .4s;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        border-radius: 50%;
        transition: .4s;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    input:checked+.slider {
        background-color: #5cb85c;
    }

    input:checked+.slider:before {
        transform: translateX(24px);
    }
</style>

<div class="container">
    <div class="page-inner">
        <div class="page-header position-relative">
            <h3 class="fw-bold mb-3">Approval Borrowed Device</h3>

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
                    <a href="#">Tables</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Approval List</a>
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
                            <h4 class="card-title">Requested Devices History</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="approvalTable" class="cell-border" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Borrower's Email</th>
                                        <th>Borrower's Name</th>
                                        <th>Device Name</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial</th>
                                        <th>Borrow Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                <th>Borrower's Email</th>
                                        <th>Borrower's Name</th>
                                        <th>Device Name</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial</th>
                                        <th>Borrow Date</th>
                                        <th>Status</th>
                                </tfoot>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM table_clearance WHERE approval_status = 'disapproved' or approval_status = 'approved' AND gatepass = 'no'";
                                    $query_run = mysqli_query($conn, $query);

                                    if (mysqli_num_rows($query_run) > 0) {
                                        foreach ($query_run as $user) {
                                            ?>
                                            <tr>
                                                <td><?= htmlspecialchars($user['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($user['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($user['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($user['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($user['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($user['borrow_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($user['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal structure should be outside any other HTML structure -->
<div class="modal fade" id="editBorrowDeviceModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <span class="fw-mediumbold">Update</span>
                    <span class="fw-light">Borrow</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="updateBorrowDeviceForm">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <input type="hidden" name="id" id="id"> <!-- Hidden input for ID -->

                    <div class="row">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-select" name="status" id="status" required>
                                <option value="" disabled>Select status</option>
                                <option value="Returned">Returned</option>
                                <!-- <option value="Borrowed">Borrowed</option> -->
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn-primary">Submit</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>


<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>