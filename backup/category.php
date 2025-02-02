<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
            <h3 class="fw-bold mb-3">Category Table</h3>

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
                    <a href="#">Category Tables</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Category List</a>
                </li>
            </ul>

            <!-- Report Button aligned to the right -->
            <form action="export_excel.php" method="POST" class="position-absolute" style="top: 0; right: 0;">
                <button type="submit" name="report_category" class="btn btn-primary">
                    Report
                </button>
            </form>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Category Management</h4>
                    </div>
                    <div class="card-body">
                        <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="pills-tableActive-tab" data-bs-toggle="pill"
                                    href="#pills-active" role="tab" aria-controls="pills-active"
                                    aria-selected="true">Location</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="pills-tableIssued-tab" data-bs-toggle="pill" href="#pills-home"
                                    role="tab" aria-controls="pills-home" aria-selected="true">Borrower's</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="pills-tableRole-tab" data-bs-toggle="pill"
                                    href="#pills-userRole" role="tab" aria-controls="pills-role"
                                    aria-selected="true">Role</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="pills-category_status-tab" data-bs-toggle="pill"
                                    href="#pills-category_status" role="tab" aria-controls="pills-status"
                                    aria-selected="true">Device</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="pills-category_department-tab" data-bs-toggle="pill"
                                    href="#pills-category_department" role="tab" aria-controls="pills-status"
                                    aria-selected="true">Department</a>
                            </li>
                        </ul>

                        <!-- TABLE LOCATION -->
                        <div class="tab-content mt-2 mb-3" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-active" role="tabpanel"
                                aria-labelledby="pills-active-tab">
                                <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                                    <li class="nav-item ms-auto">
                                        <a class="nav-link active" data-bs-toggle="modal"
                                            data-bs-target="#addLocationModal">
                                            <i class="fa fa-plus"></i> Location</a>
                                    </li>
                                </ul>

                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="tableLocation" class="display cell-border" cellspacing="0"
                                            width="100%">
                                            <thead>
                                                <tr>
                                                    <th>Building</th>
                                                    <th>Floor</th>
                                                    <th>Room</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Query to fetch locations
                                                $query = "SELECT * FROM table_location";
                                                $query_run = mysqli_query($conn, $query);

                                                // Check if query was successful and has rows
                                                if ($query_run && mysqli_num_rows($query_run) > 0) {
                                                    // Loop through the result set
                                                    while ($user = mysqli_fetch_assoc($query_run)) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($user['building']) ?></td>
                                                            <td><?= htmlspecialchars($user['floor']) ?></td>
                                                            <td><?= htmlspecialchars($user['room']) ?></td>
                                                            <td>
                                                                <label class="switch">
                                                                    <input type="checkbox" class="status-toggle"
                                                                        data-id="<?= htmlspecialchars($location['id']) ?>"
                                                                        data-type="location"
                                                                        <?= strtolower($user['status']) == 'active' ? 'checked' : '' ?>>
                                                                    <span class="slider"></span>
                                                                </label>
                                                            </td>

                                                            <td>
                                                                <button type="button" class="viewUserBtn btn btn-primary btn-sm"
                                                                    value="<?= htmlspecialchars($user['id']) ?>"><i class="fa fa-eye"></i></button>
                                                                <button type="button" class="editLocationBtn btn btn-success btn-sm"
                                                                    value="<?= htmlspecialchars($user['id']) ?>"><i class="fa fa-edit"></i></button>
                                                            </td>
                                                        </tr>
                                                <?php
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='5'>No data available</td></tr>"; // Optionally handle empty result set
                                                }
                                                ?>
                                            </tbody>

                                        </table>
                                    </div>
                                </div>

                            </div>

                            <!-- TABLE BARROWERS -->
                            <div class="tab-pane fade" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                <div class="table-responsive">
                                    <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                                        <li class="nav-item ms-auto">
                                            <a class="nav-link active" data-bs-toggle="modal"
                                                data-bs-target="#modalBorrowers">
                                                <i class="fa fa-plus"></i> Borrower's</a>
                                        </li>
                                    </ul>
                                    <table id="tableBarrower" class="display cell-border" width="100%">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Query to fetch borrowers users
                                            $query = "SELECT * FROM table_borrowers_users";
                                            $query_run = mysqli_query($conn, $query);

                                            // Check if query was successful and if it returned rows
                                            if ($query_run && mysqli_num_rows($query_run) > 0) {
                                                // Loop through the result set
                                                while ($user = mysqli_fetch_assoc($query_run)) {
                                            ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($user['id']) ?></td>
                                                        <td><?= htmlspecialchars($user['firstname']) . ' ' . htmlspecialchars($user['lastname']) ?></td>
                                                        <td><?= htmlspecialchars($user['email']) ?></td>
                                                        <td>
                                                            <label class="switch">
                                                                <input type="checkbox" class="status-toggle"
                                                                    data-id="<?= htmlspecialchars($user['id']) ?>"
                                                                    <?= strtolower($user['status']) == 'active' ? 'checked' : '' ?>>
                                                                <span class="slider"></span>
                                                            </label>
                                                        </td>
                                                        <td>
                                                            <button type="button" class="editBorrowersBtn btn btn-success btn-sm"
                                                                value="<?= htmlspecialchars($user['id']) ?>"><i class="fa fa-edit"></i></button>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            } else {
                                                // Handle case when no data is found
                                                echo "<tr><td colspan='5'>No borrowers found</td></tr>";
                                            }
                                            ?>
                                        </tbody>

                                    </table>
                                </div>
                            </div>

                            <!-- TABLE ROLE -->
                            <div class="tab-pane fade" id="pills-userRole" role="tabpanel"
                                aria-labelledby="pills-contact-tab">
                                <div class="table-responsive">
                                    <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                                        <li class="nav-item ms-auto">
                                            <a class="nav-link active" data-bs-toggle="modal"
                                                data-bs-target="#modalRole">
                                                <i class="fa fa-plus"></i> Role</a>
                                        </li>
                                    </ul>
                                    <table id="tableRole" class="display cell-border" width="100%">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Role</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Query to fetch user roles
                                            $query = "SELECT * FROM table_user_role";
                                            $query_run = mysqli_query($conn, $query);

                                            // Check if query was successful and if it returned rows
                                            if ($query_run && mysqli_num_rows($query_run) > 0) {
                                                // Loop through the result set
                                                while ($user = mysqli_fetch_assoc($query_run)) {
                                            ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($user['id']) ?></td>
                                                        <td><?= htmlspecialchars($user['role']) ?></td>
                                                        <td>
                                                            <label class="switch">
                                                                <input type="checkbox" class="status-toggle"
                                                                    data-id="<?= htmlspecialchars($user['id']) ?>"
                                                                    <?= strtolower($user['status']) == 'active' ? 'checked' : '' ?>>
                                                                <span class="slider"></span>
                                                            </label>
                                                        </td>
                                                        <td>
                                                            <button type="button" class="editRoleBtn btn btn-success btn-sm"
                                                                value="<?= htmlspecialchars($user['id']) ?>"><i class="fa fa-edit"></i></button>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            } else {
                                                // Handle case when no data is found
                                                echo "<tr><td colspan='4'>No user roles found</td></tr>";
                                            }
                                            ?>
                                        </tbody>

                                    </table>
                                </div>
                            </div>

                            <!-- TABLE Device -->
                            <div class="tab-pane fade" id="pills-category_status" role="tabpanel"
                                aria-labelledby="pills-contact-tab">
                                <div class="table-responsive">
                                    <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                                        <li class="nav-item ms-auto">
                                            <a class="nav-link active" data-bs-toggle="modal"
                                                data-bs-target="#modalDevice">Device</a>
                                        </li>
                                    </ul>
                                    <table id="tableDevice" class="display cell-border" width="100%">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Device</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Query to fetch device information
                                            $query = "SELECT * FROM table_devices";
                                            $query_run = mysqli_query($conn, $query);

                                            // Check if query was successful and if it returned rows
                                            if ($query_run && mysqli_num_rows($query_run) > 0) {
                                                // Loop through the result set
                                                while ($user = mysqli_fetch_assoc($query_run)) {
                                            ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($user['id']) ?></td>
                                                        <td><?= htmlspecialchars($user['device_name']) ?></td>
                                                        <!-- Location Toggle -->
                                                        <td>
                                                            <label class="switch">
                                                                <input type="checkbox" class="location-toggle" data-id="<?= htmlspecialchars($location['id']) ?>"
                                                                    <?= strtolower($user['status']) == 'active' ? 'checked' : '' ?>>
                                                                <span class="slider"></span>
                                                            </label>
                                                        </td>

                                                        <td>
                                                            <button type="button" class="editDeviceBtn btn btn-success btn-sm"
                                                                value="<?= htmlspecialchars($user['id']) ?>"><i class="fa fa-edit"></i></button>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            } else {
                                                // Handle case when no data is found
                                                echo "<tr><td colspan='4'>No devices found</td></tr>";
                                            }
                                            ?>
                                        </tbody>

                                    </table>
                                </div>
                            </div>

                            <!-- TABLE Department -->
                            <div class="tab-pane fade" id="pills-category_department" role="tabpanel"
                                aria-labelledby="pills-contact-tab">
                                <div class="table-responsive">
                                    <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                                        <li class="nav-item ms-auto">
                                            <a class="nav-link active" data-bs-toggle="modal" data-bs-target="#modalDepartment">
                                                <i class="fa fa-plus"></i> Department
                                            </a>
                                        </li>
                                    </ul>
                                    <table id="tableDepartment" class="display cell-border" width="100%">
                                        <thead>
                                            <tr>
                                                <th>IDs</th>
                                                <th>Department</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Query to fetch device information
                                            $query = "SELECT * FROM table_department";
                                            $query_run = mysqli_query($conn, $query);

                                            // Check if query was successful and if it returned rows
                                            if ($query_run && mysqli_num_rows($query_run) > 0) {
                                                // Loop through the result set
                                                while ($user = mysqli_fetch_assoc($query_run)) {
                                            ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($user['id']) ?></td>
                                                        <td><?= htmlspecialchars($user['department']) ?></td>
                                                        <!-- Location Toggle -->
                                                        <td>
                                                            <label class="switch">
                                                                <input type="checkbox" class="location-toggle" data-id="<?= htmlspecialchars($location['id']) ?>"
                                                                    <?= strtolower($user['status']) == 'active' ? 'checked' : '' ?>>
                                                                <span class="slider"></span>
                                                            </label>
                                                        </td>

                                                        <td>
                                                            <button type="button" class="editDepartmentBtn btn btn-success btn-sm"
                                                                value="<?= htmlspecialchars($user['id']) ?>"><i class="fa fa-edit"></i></button>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            } else {
                                                // Handle case when no data is found
                                                echo "<tr><td colspan='4'>No devices found</td></tr>";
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

        <!-- Modal Add -->

        <!-- Modal Location-->
        <div class="modal fade" id="addLocationModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Add New</span>
                            <span class="fw-light">Location</span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="formLocation">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <select class="form-select form-select-lg mb-3" name="building" aria-label=".form-select-lg example" required>
                                            <option selected>Open this select menu building</option>
                                            <option value="HED">HED</option>
                                            <option value="BED">BED</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <select class="form-select form-select-lg mb-3" name="floor" aria-label=".form-select-lg example">
                                            <option selected>Open this select Floor</option>
                                            <option value="1st">1st</option>
                                            <option value="2nd">2nd</option>
                                            <option value="3rd">3rd</option>
                                            <option value="4th">4th</option>
                                            <option value="5th">5th</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text" id="inputGroup-sizing-lg">Room</span>
                                        <input type="number" class="form-control" name="room">
                                    </div>
                                </div>
                                <hr style="color: white">
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <select class="form-select form-select-lg mb-3" name="status" aria-label=".form-select-lg example">
                                            <option selected>Open this select Menu Status</option>
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="submit" id="addLocationButton" class="btn btn-primary">
                                    Add
                                </button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal">
                                    Close
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Borrowers-->
        <div class="modal fade" id="modalBorrowers" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Add New</span>
                            <span class="fw-light"> Barrower's </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="addBorrowersForm">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group form-group-default">
                                        <label>Employee or Student ID</label>
                                        <input type="text" name="id" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6 pe-0">
                                    <div class="form-group form-group-default">
                                        <label>First name</label>
                                        <input type="text" name="firstname" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Last name</label>
                                        <input type="text" name="lastname" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Email Address</label>
                                        <input type="text" name="email" class="form-control" placeholder="" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Status</label>
                                        <input type="text" name="status" class="form-control" placeholder="" />
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        <button type="submit" id="addBorrowersBtn" class="btn btn-primary">Add</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Role-->
        <div class="modal fade" id="modalRole" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Add New</span>
                            <span class="fw-light"> Role </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="addRoleForm">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="row">
                                <div class="form-group">
                                    <div class="form-group form-group-default">
                                        <label>Role</label>
                                        <input type="text" name="role" class="form-control" placeholder="" required />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <?php
                                    // Query to fetch the current status from table_status
                                    $query = 'SELECT * FROM table_status ORDER BY id ASC LIMIT 1';
                                    $query_run = mysqli_query($conn, $query);

                                    // Fetch the current status if available
                                    $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';
                                    ?>
                                    <label for="status">Status</label>
                                    <select class="form-select" name="status" aria-label="Default select example" required>
                                        <option value="" disabled <?= $current_status == '' ? 'selected' : ''; ?>>Open this select menu</option>
                                        <option value="Active" <?= $current_status == 'Active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="Inactive" <?= $current_status == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>

                            </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        <button type="submit" id="addRoleBtn" class="btn btn-primary">Add</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Device -->
        <div class="modal fade" id="modalDevice" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Add new</span>
                            <span class="fw-light"> Device </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="AddCategoryDeviceForm">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="row">
                                <div class="form-group">
                                    <label>Device Name</label>
                                    <input type="text" name="device_name" id="add_device_name" class="form-control" required />
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                // Query to get the current status from table_devices
                                $query = 'SELECT status FROM table_devices ORDER BY id ASC LIMIT 1';
                                $query_run = mysqli_query($conn, $query);
                                $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';
                                ?>
                                <label for="status">Status</label>
                                <select class="form-select" name="status" id="add_device_name_status" aria-label="Default select example">
                                    <option value="" disabled <?= $current_status == '' ? 'selected' : ''; ?>>Open this select menu</option>
                                    <option value="Active" <?= $current_status == 'Active' ? 'selected' : ''; ?>>Available</option>
                                    <option value="Inactive" <?= $current_status == 'Inactive' ? 'selected' : ''; ?>>Not Available</option>
                                </select>
                            </div>

                            <div class="modal-footer border-0">
                                <button type="submit" id="submitAddDeviceBtn" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Department -->
        <div class="modal fade" id="modalDepartment" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Add new</span>
                            <span class="fw-light"> Department </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="AddCategoryDepartmentForm">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="row">
                                <div class="form-group">
                                    <label>Department</label>
                                    <input type="text" name="department" id="department" class="form-control" required />
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                // Query to get the current status from table_devices
                                $query = 'SELECT status FROM table_devices ORDER BY id ASC LIMIT 1';
                                $query_run = mysqli_query($conn, $query);
                                $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';
                                ?>
                                <label for="status">Status</label>
                                <select class="form-select" name="status" id="add_device_name_status" aria-label="Default select example">
                                    <option value="" disabled <?= $current_status == '' ? 'selected' : ''; ?>>Open this select menu</option>
                                    <option value="Active" <?= $current_status == 'Active' ? 'selected' : ''; ?>>Available</option>
                                    <option value="Inactive" <?= $current_status == 'Inactive' ? 'selected' : ''; ?>>Not Available</option>
                                </select>
                            </div>

                            <div class="modal-footer border-0">
                                <button type="submit" id="submitAddDepartmentBtn" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Update -->

        <!-- Update Location Modal-->
        <div class="modal fade" id="updateLocationModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Update</span>
                            <span class="fw-light">Location</span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="updateLocationForm">
                            <input type="text" id="location_id" name="id">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <select class="form-select form-select-lg mb-3" name="building"
                                            id="location_building" aria-label=".form-select-lg example" required>
                                            <option selected>Open this select menu building</option>
                                            <option value="HED">HED</option>
                                            <option value="BED">BED</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <select class="form-select form-select-lg mb-3" name="floor" id="location_floor"
                                            aria-label=".form-select-lg example">
                                            <option selected>Open this select Floor</option>
                                            <option value="1st">1st</option>
                                            <option value="2nd">2nd</option>
                                            <option value="3rd">3rd</option>
                                            <option value="4th">4th</option>
                                            <option value="5th">5th</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text" id="inputGroup-sizing-lg">Room</span>
                                        <input type="number" class="form-control" name="room" id="location_room">
                                    </div>
                                </div>
                                <hr style="color: white">
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <select class="form-select form-select-lg mb-3" name="status"
                                            id="location_status" aria-label=".form-select-lg example">
                                            <option selected>Open this select Menu Status</option>
                                            <option value="Active">Active</option>
                                            <option value="Inactive">Inactive</option>
                                            <option value="Repair">Repair</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="submit" id="updateLocationBtn" class="btn btn-primary">
                                    Update
                                </button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal">
                                    Close
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Role Modal -->
        <div class="modal fade" id="modalUpdateRole" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Update</span>
                            <span class="fw-light"> Role </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="updateRoleForm">
                            <input type="hidden" id="id" name="id">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="row">
                                <div class="form-group">
                                    <div class="form-group form-group-default">
                                        <label>Role</label>
                                        <input type="text" name="role" id="role" class="form-control" required />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <?php
                                    // Query to fetch the current status from table_status
                                    $query = 'SELECT * FROM table_status ORDER BY id ASC LIMIT 1';
                                    $query_run = mysqli_query($conn, $query);
                                    $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';
                                    ?>
                                    <label for="status">Status</label>
                                    <select class="form-select" name="status" id="status" required>
                                        <option value="" disabled <?= $current_status == '' ? 'selected' : ''; ?>>Open this select menu</option>
                                        <option value="Active" <?= $current_status == 'Active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="Inactive" <?= $current_status == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>

                            </div>
                            <div class="modal-footer border-0">
                                <button type="submit" id="submitUpdateBtn" class="btn btn-primary">Submit</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Borrower Modal -->
        <div class="modal fade" id="modalUpdateBorrowers" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Update </span>
                            <span class="fw-light"> Borrower's </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="updateBorrowersForm">
                            <input type="text" id="borrowers_id" name="id">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" id="borrowers_firstname" name="firstname" class="form-control" required />
                            </div>
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" id="borrowers_lastname" name="lastname" class="form-control" required />
                            </div>
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" id="borrowers_email" name="email" class="form-control" required />
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <input type="text" id="borrowers_status" name="status" class="form-control" required />
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                <button type="submit" id="updateBorrowersBtn" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Device Modal -->
        <div class="modal fade" id="modalUpdateDevice" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Add new</span>
                            <span class="fw-light"> Device </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="UpdateCategoryDeviceForm">
                            <input type="text" name="id" id="update_device_id">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="row">
                                <div class="form-group">
                                    <label>Device Name</label>
                                    <input type="text" name="device_name" id="update_device_name" class="form-control" required />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <?php
                                $query = "SELECT * FROM table_user_role";
                                $query_run = mysqli_query($conn, $query);

                                if (mysqli_num_rows($query_run) > 0) {
                                ?>
                                    <label for="user_role">User Role</label>
                                    <select class="form-select" name="user_role"
                                        aria-label="Default select example" required>
                                        <option value="" disabled selected>Open to select Role</option>
                                        <?php
                                        while ($row = mysqli_fetch_assoc($query_run)) {
                                        ?>
                                            <option value="<?= htmlspecialchars($row['role'], ENT_QUOTES, 'UTF-8') ?>">
                                                <?= htmlspecialchars($row['role'], ENT_QUOTES, 'UTF-8') ?>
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
                                <?php
                                // Query to fetch the current status from table_inventory
                                $query = 'SELECT status FROM table_inventory ORDER BY id ASC LIMIT 1';
                                $query_run = mysqli_query($conn, $query);
                                $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';
                                ?>
                                <label for="status">Status</label>
                                <select class="form-select" name="status" id="update_device_name_status" aria-label="Default select example">
                                    <option value="" disabled <?= $current_status == '' ? 'selected' : ''; ?>>Open this select menu</option>
                                    <option value="Active" <?= $current_status == 'Active' ? 'selected' : ''; ?>>Available</option>
                                    <option value="Inactive" <?= $current_status == 'Inactive' ? 'selected' : ''; ?>>Not Available</option>
                                </select>
                            </div>

                            <div class="modal-footer border-0">
                                <button type="submit" id="submitUpdateDeviceBtn" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Department Modal -->
        <div class="modal fade" id="modalUpdateDepartment" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Add new</span>
                            <span class="fw-light"> Device </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="UpdateCategoryDepartmentForm">
                            <input type="text" name="id" id="update_department_id">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="row">
                                <div class="form-group">
                                    <label>Device Name</label>
                                    <input type="text" name="department" id="update_department" class="form-control" required />
                                </div>
                            </div>

                            <div class="modal-footer border-0">
                                <button type="submit" id="submitUpdateDepartmentBtn" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>






    </div>

    <?php
    include 'query/ajax.php';
    include 'layouts/footer.php';
    include 'layouts/script.php';
    ?>