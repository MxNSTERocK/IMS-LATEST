<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<!-- swal.fire || toast notification -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>

<div class="container">
    <div class="page-inner">
        <div class="page-header position-relative">
            <h3 class="fw-bold mb-3">Request Table</h3>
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
                    <a href="#">Request</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Request List</a>
                </li>
            </ul>

            <!-- Report Button aligned to the right -->
            <form action="export_excel.php" method="POST" class="position-absolute" style="top: 0; right: 0;">
                <button type="submit" name="report_request_device" class="btn btn-primary">
                    Report
                </button>
            </form>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Request Management</h4>
                    </div>
                    <div class="card-body">
                        <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="pills-tableActive-tab" data-bs-toggle="pill"
                                    href="#pills-active" role="tab" aria-controls="pills-active"
                                    aria-selected="true">Available</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="pills-tableIssued-tab" data-bs-toggle="pill" href="#pills-home"
                                    role="tab" aria-controls="pills-home" aria-selected="true">Issued</a>
                            </li>
                            <!-- <li class="nav-item">
                                <a class="nav-link" id="pills-tableReturned-tab" data-bs-toggle="pill"
                                    href="#pills-profile" role="tab" aria-controls="pills-profile"
                                    aria-selected="false">Returned</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="pills-tableDeployed-tab" data-bs-toggle="pill"
                                    href="#pills-contact" role="tab" aria-controls="pills-contact"
                                    aria-selected="false">Deployed</a>
                            </li> -->
                        </ul>

                        <div class="tab-content mt-2 mb-3" id="pills-tabContent">
                            <!-- ACTIVE TABLE -->
                            <div class="tab-pane fade show active" id="pills-active" role="tabpanel"
                                aria-labelledby="pills-active-tab">
                                <table id="tableActive" class="cell-border">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Device</th>
                                            <th>Brand</th>
                                            <th>S/N</th>
                                            <th>Location</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_inventory WHERE status = 'Active' AND user_role = 'admin'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $req) {
                                        ?>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" data-bs-toggle="offcanvas"
                                                            data-bs-target="#offcanvasRight" data-id="<?= $req['id'] ?>"
                                                            data-its_device="<?= $req['its_device'] ?>"
                                                            data-serial="<?= $req['serial'] ?>"
                                                            data-location="<?= $req['location'] ?>"
                                                            data-borrowers_name="<?= $req['borrowers_name'] ?>"
                                                            data-borrowers_date="<?= $req['borrowers_date'] ?>"
                                                            onclick="showDeviceDetails(this)">
                                                    </td>

                                                    <td><?= $req['its_device'] ?></td>
                                                    <td><?= $req['brand'] ?></td>
                                                    <td><?= $req['serial'] ?></td>
                                                    <td><?= $req['location'] ?></td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- TABLE ISSUED -->
                            <div class="tab-pane fade" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                <div class="table-responsive">
                                    <table id="tableIssued" class="cell-border">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Device</th>
                                                <th>Brand</th>
                                                <th>S/N</th>
                                                <th>Location</th>
                                                <th>Assigned</th>
                                                <th>Date Borrow</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query = "SELECT * FROM table_inventory WHERE status = 'Issued' AND user_role = 'admin'";
                                            $query_run = mysqli_query($conn, $query);

                                            if (mysqli_num_rows($query_run) > 0) {
                                                foreach ($query_run as $req) {
                                            ?>
                                                    <tr>
                                                        <td>
                                                            <input type="checkbox" data-bs-toggle="offcanvas"
                                                                data-bs-target="#offcanvasIssuedLabel"
                                                                data-id="<?= $req['id'] ?>"
                                                                data-its_device="<?= $req['its_device'] ?>"
                                                                data-serial="<?= $req['serial'] ?>"
                                                                data-status="<?= $req['status'] ?>"
                                                                data-model="<?= $req['model'] ?>"
                                                                data-borrowers_date="<?= $req['borrowers_returned_date'] ?>"
                                                                onclick="showIssuedDeviceDetails(this)">
                                                        </td>
                                                        <td><?= $req['its_device'] ?></td>
                                                        <td><?= $req['brand'] ?></td>
                                                        <td><?= $req['serial'] ?></td>
                                                        <td><?= $req['location'] ?></td>
                                                        <td><?= $req['borrowers_name'] ?></td>
                                                        <td><?= $req['borrowers_date'] ?></td>
                                                    </tr>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- RETURNED TABLE -->
                            <!-- <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                                aria-labelledby="pills-profile-tab">
                                <table id="tableReturned" class="cell-border">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Device</th>
                                            <th>Brand</th>
                                            <th>Device Status</th>
                                            <th>Type</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_inventory WHERE status = 'Returned'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $req) {
                                        ?>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" data-bs-toggle="offcanvas"
                                                            data-bs-target="#offcanvasRight" data-id="<?= $req['id'] ?>"
                                                            data-its_device="<?= $req['its_device'] ?>"
                                                            data-serial="<?= $req['serial'] ?>"
                                                            data-location="<?= $req['location'] ?>"
                                                            data-borrowers_name="<?= $req['borrowers_name'] ?>"
                                                            data-borrowers_date="<?= $req['borrowers_date'] ?>"
                                                            onclick="showReturnedDeviceDetails(this)">
                                                    </td>
                                                    <td><?= $req['its_device'] ?></td>
                                                    <td><?= $req['brand'] ?></td>
                                                    <td><?= $req['status'] ?></td>
                                                    <td><?= $req['location'] ?></td>
                                                    <td>
                                                        <div class="form-button-action">
                                                            <button class="btn btn-link btn-primary btn-lg"
                                                                data-id="<?= $req['id'] ?>"
                                                                onclick="editActiveDevice(this.dataset.id)">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <?php
                                            }
                                        }
                                                ?>
                                    </tbody>
                                </table>
                            </div> -->

                            <!-- DEPLOY TABLE -->
                            <div class="tab-pane fade" id="pills-contact" role="tabpanel"
                                aria-labelledby="pills-contact-tab">
                                <table id="tableDeploy" class="cell-border">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Device</th>
                                            <th>Brand</th>
                                            <th>S/N</th>
                                            <th>Location</th>
                                            <th>Assigned</th>
                                            <th>Data Borrow</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_inventory WHERE status = 'Active'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $req) {
                                        ?>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" data-bs-toggle="offcanvas"
                                                            data-bs-target="#offcanvasIssuedLabel" data-id="<?= $req['id'] ?>"
                                                            data-its_device="
                                                            <?= htmlspecialchars($user['its_device'], ENT_QUOTES, 'UTF-8'); ?>
                                                            data-serial="
                                                            <?= htmlspecialchars($user['serial'], ENT_QUOTES, 'UTF-8'); ?>
                                                            data-location="
                                                            <?= htmlspecialchars($user['location'], ENT_QUOTES, 'UTF-8'); ?>
                                                            data-status="
                                                            <?= htmlspecialchars($user['status'], ENT_QUOTES, 'UTF-8'); ?>
                                                            data-model="
                                                            <?= htmlspecialchars($user['model'], ENT_QUOTES, 'UTF-8'); ?>
                                                            data-borrowers_name="
                                                            <?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8'); ?>
                                                            data-borrowers_date="
                                                            <?= htmlspecialchars($user['borrowers_date'], ENT_QUOTES, 'UTF-8'); ?>
                                                            onclick=" showIssuedDeviceDetails(this)">
                                                    </td>

                                                    <td><?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                    <td><?= htmlspecialchars($user['brand'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                    <td><?= htmlspecialchars($user['serial'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                    <td><?= htmlspecialchars($user['location'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                    <td><?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                    <td><?= htmlspecialchars($user['borrowers_date'], ENT_QUOTES, 'UTF-8'); ?></td>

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

        <!-- Modal for bulk request-->
        <!-- <div class="modal fade" id="bulkRequest" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> New</span>
                            <span class="fw-light"> Bulk Request </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group form-group-default">
                                        <label>Employee ID</label>
                                        <input id="empID" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6 pe-0">
                                    <div class="form-group form-group-default">
                                        <label>First name</label>
                                        <input id="name" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Last name</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Email Address</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Password</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Confirm Password</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>User Role</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" id="addRowButton" class="btn btn-primary">
                            Add
                        </button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div> -->

        <!-- Modal for request-->
        <!-- <div class="modal fade" id="request" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Make</span>
                            <span class="fw-light"> Request </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group form-group-default">
                                        <label>Employee ID</label>
                                        <input id="empID" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6 pe-0">
                                    <div class="form-group form-group-default">
                                        <label>First name</label>
                                        <input id="name" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Last name</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Email Address</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Password</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Confirm Password</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>User Role</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" id="addRowButton" class="btn btn-primary">
                            Add
                        </button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div> -->

        <!-- Modal for deploy-->
        <!-- <div class="modal fade" id="deploy" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> </span>
                            <span class="fw-light"> Deploy </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group form-group-default">
                                        <label>Employee ID</label>
                                        <input id="empID" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6 pe-0">
                                    <div class="form-group form-group-default">
                                        <label>First name</label>
                                        <input id="name" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Last name</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Email Address</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Password</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Confirm Password</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>User Role</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" id="addRowButton" class="btn btn-primary">
                            Add
                        </button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div> -->

        <!-- Modal for pullout-->
        <!-- <div class="modal fade" id="pullout" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> </span>
                            <span class="fw-light"> Pullout </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group form-group-default">
                                        <label>Employee ID</label>
                                        <input id="empID" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6 pe-0">
                                    <div class="form-group form-group-default">
                                        <label>First name</label>
                                        <input id="name" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Last name</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Email Address</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Password</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Confirm Password</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>User Role</label>
                                        <input id="addOffice" type="text" class="form-control" placeholder="" />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" id="addRowButton" class="btn btn-primary">
                            Add
                        </button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div> -->
    </div>

    <!-- Offcanvas for Active -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasRightLabel">Active Device Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <form id="devUpdateRequestForm">
                <input type="hidden" id="device_id" name="id">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="form-group form-group-default">
                    <label>Device</label>
                    <input type="text" name="its_device" id="its_device" class="form-control" readonly>
                </div>
                <div class="form-group form-group-default">
                    <label>Serial Number</label>
                    <input type="text" name="serial" id="serial" class="form-control" readonly>
                </div>

                <div class="form-group">
                    <?php
                    $query = "SELECT * FROM table_borrowers_users";
                    $query_run = mysqli_query($conn, $query);

                    if (mysqli_num_rows($query_run) > 0) {
                    ?>
                        <label for="its_device">Email</label>
                        <select class="form-select" name="borrowers_email" id="borrowers_email" aria-label="Default select example" required>
                            <option value="" disabled selected></option>
                            <?php
                            while ($row = mysqli_fetch_assoc($query_run)) {
                            ?>
                                <option value="<?= htmlspecialchars($row['email']) ?>"
                                    data-firstname="<?= htmlspecialchars($row['firstname']) ?>"
                                    data-lastname="<?= htmlspecialchars($row['lastname']) ?>">
                                    <?= htmlspecialchars($row['email']) ?>
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    <?php
                    } else {
                        echo "No records found.";
                    }
                    ?>
                </div>

                <div class="form-group">
                    <label for="borrowers_name">Borrower Name</label>
                    <input type="text" id="borrowers_name" name="borrowers_name" class="form-control" readonly>
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <select class="form-select" name="location" id="location" required>
                        <option value="" disabled>Select a location</option>
                        <?php
                        $location_query = 'SELECT * FROM table_location';
                        $location_query_run = mysqli_query($conn, $location_query);

                        if (mysqli_num_rows($location_query_run) > 0) {
                            while ($location = mysqli_fetch_assoc($location_query_run)) {
                                $building = $location['building'];
                                $floor = $location['floor'];
                                $room = $location['room'];
                                echo "<option value=\"" . htmlspecialchars($building . ' ' . $floor . ' ' . $room) . "\" 
                                      data-building=\"" . htmlspecialchars($building) . "\" 
                                      data-floor=\"" . htmlspecialchars($floor) . "\" 
                                      data-room=\"" . htmlspecialchars($room) . "\">" .
                                    htmlspecialchars($building) . " - " . htmlspecialchars($floor) . " - " . htmlspecialchars($room) . "</option>";
                            }
                        } else {
                            echo '<option disabled>No locations found</option>';
                        }
                        ?>
                    </select>
                </div>


                <div class="form-group form-group-default">
                    <label>Borrow Date</label>
                    <input type="date" name="borrowers_date" id="borrowers_date" class="form-control" required>
                </div>
                <div class="card-action float-end">
                    <button type="submit" class="btn btn-primary" id="submitUpdateRequest">Assign</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Offcanvas for Issued -->
    <!-- <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasIssuedLabel" aria-labelledby="offcanvasIssuedLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasIssuedLabel">Issued Device Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <form id="deviceIssuedUpdateRequestForm">
                <input type="hidden" id="issued_device_id" name="id">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="form-group form-group-default">
                    <label>Device</label>
                    <input type="text" name="its_device" id="issued_its_device" class="form-control" readonly>
                </div>
                <div class="form-group form-group-default">
                    <label>Model</label>
                    <input type="text" name="model" id="issued_model" class="form-control" readonly>
                </div>
                <div class="form-group form-group-default">
                    <label>Serial Number</label>
                    <input type="text" name="serial" id="issued_serial" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="issued_status">Status</label>
                    <select class="form-select" name="status" id="issued_status" required>
                        <option value="" disabled>Select a status</option>
                        <?php
                        $status_query = 'SELECT * FROM table_status';
                        $status_query_run = mysqli_query($conn, $status_query);

                        if (mysqli_num_rows($status_query_run) > 0) {
                            while ($status = mysqli_fetch_assoc($status_query_run)) {
                                $status_name = $status['status_name'];
                                echo "<option value=\"" . htmlspecialchars($status_name) . "\">" . htmlspecialchars($status_name) . "</option>";
                            }
                        } else {
                            echo '<option disabled>No status found</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group form-group-default">
                    <label for="issued_borrowers_returned_date">Date Returned</label>
                    <input type="date" name="borrowers_returned_date" id="issued_borrowers_returned_date"
                        class="form-control">
                </div>
                <div class="card-action float-end">
                    <button type="submit" class="btn btn-primary" id="submitIssuedUpdateRequestBtn">Assign</button>
                </div>
            </form>
        </div>
    </div> -->

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasIssuedLabel" aria-labelledby="offcanvasIssuedLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasIssuedLabel">Issued Device Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <form id="deviceIssuedUpdateRequestForm">
                <input type="hidden" id="issued_device_id" name="id">
                <div class="form-group form-group-default">
                    <label>Device</label>
                    <input type="text" name="its_device" id="issued_its_device" class="form-control" readonly>
                </div>
                <div class="form-group form-group-default">
                    <label>Model</label>
                    <input type="text" name="model" id="issued_model" class="form-control" readonly>
                </div>
                <div class="form-group form-group-default">
                    <label>Serial Number</label>
                    <input type="text" name="serial" id="issued_serial" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="issued_status">Status</label>
                    <select class="form-select" name="status" id="issued_status" required>
                        <option value="" disabled>Select a status</option>
                        <?php
                        $status_query = 'SELECT * FROM table_status';
                        $status_query_run = mysqli_query($conn, $status_query);

                        if (mysqli_num_rows($status_query_run) > 0) {
                            while ($status = mysqli_fetch_assoc($status_query_run)) {
                                $status_name = $status['status_name'];
                                echo "<option value=\"" . htmlspecialchars($status_name) . "\">" . htmlspecialchars($status_name) . "</option>";
                            }
                        } else {
                            echo '<option disabled>No status found</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group form-group-default">
                    <label for="issued_borrowers_returned_date">Date Returned</label>
                    <input type="date" name="borrowers_returned_date" id="issued_borrowers_returned_date"
                        class="form-control">
                </div>
                <div class="card-action float-end">
                    <button type="submit" class="btn btn-primary" id="submitIssuedUpdateRequestBtn">Assign</button>
                </div>
            </form>
        </div>
    </div>


    <!-- Active -->
    <!-- Active -->
    <script>
        function showDeviceDetails(checkbox) {
            const deviceId = checkbox.getAttribute('data-id');
            const its_device = checkbox.getAttribute('data-its_device');
            const serial = checkbox.getAttribute('data-serial');
            const location = checkbox.getAttribute('data-location');
            const borrowersName = checkbox.getAttribute('data-borrowers_name');
            const borrowersEmail = checkbox.getAttribute('data-borrowers_email');
            const borrowersDate = checkbox.getAttribute('data-borrowers_date');

            document.getElementById('device_id').value = deviceId;
            document.getElementById('its_device').value = its_device;
            document.getElementById('serial').value = serial;
            document.getElementById('location').value = location;
            document.getElementById('borrowers_name').value = borrowersName || '';
            document.getElementById('borrowers_email').value = borrowersEmail || '';
            document.getElementById('borrowers_date').value = borrowersDate || '';
        }
    </script>

    <!-- Issued -->
    <!-- <script>
        function showIssuedDeviceDetails(checkbox) {
            const deviceId = checkbox.getAttribute('data-id');
            const its_device = checkbox.getAttribute('data-its_device');
            const serial = checkbox.getAttribute('data-serial');
            const status = checkbox.getAttribute('data-status');
            const model = checkbox.getAttribute('data-model');
            const borrowersReturnedDate = checkbox.getAttribute('data-borrowers_returned_date'); // Fix here

            document.getElementById('issued_device_id').value = deviceId || '';
            document.getElementById('issued_its_device').value = its_device || '';
            document.getElementById('issued_serial').value = serial || '';
            document.getElementById('issued_status').value = status || '';
            document.getElementById('issued_model').value = model || '';
            document.getElementById('issued_borrowers_returned_date').value = borrowersReturnedDate || ''; // Fix here
        }
    </script> -->

    <script>
        function showIssuedDeviceDetails(checkbox) {
            const deviceId = checkbox.getAttribute('data-id');
            const its_device = checkbox.getAttribute('data-its_device');
            const serial = checkbox.getAttribute('data-serial');
            const status = checkbox.getAttribute('data-status');
            const model = checkbox.getAttribute('data-model');
            const borrowersReturnedDate = checkbox.getAttribute('data-borrowers_returned_date'); // Fix here

            document.getElementById('issued_device_id').value = deviceId || '';
            document.getElementById('issued_its_device').value = its_device || '';
            document.getElementById('issued_serial').value = serial || '';
            document.getElementById('issued_status').value = status || '';
            document.getElementById('issued_model').value = model || '';
            document.getElementById('issued_borrowers_returned_date').value = borrowersReturnedDate || ''; // Fix here
        }
    </script>

    <!-- Script for initializing Chosen and filling name on email select -->
    <script>
        var $j = jQuery.noConflict();
        $j(document).ready(function() {
            // Initialize Chosen plugin for email and location selects
            $j('#borrowers_email').chosen({
                placeholder_text_single: "Select a borrower email",
                no_results_text: "No results found"
            });

            $j('#location').chosen({
                placeholder_text_single: "Select a location",
                no_results_text: "No results found"
            });

            // Listen for change event on Chosen-enhanced select element
            $j('#borrowers_email').on('change', function() {
                var selectedOption = $j(this).find('option:selected'); // Get the selected option using jQuery
                var firstName = selectedOption.data('firstname');
                var lastName = selectedOption.data('lastname');

                // Fill in the borrower name input field
                $j('#borrowers_name').val(firstName + ' ' + lastName);
            });
        });
    </script>

    <?php
    include 'query/ajax.php';
    include 'layouts/footer.php';
    include 'layouts/script.php';
    ?>