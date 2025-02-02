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
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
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
            <h3 class="fw-bold mb-3">User Table</h3>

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
                    <a href="#">User List</a>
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
                            <h4 class="card-title">Account Management</h4>
                            <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal"
                                data-bs-target="#addUserModal">
                                <i class="fa fa-plus"></i> New User
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Add User Modal -->
                        <div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold"> New</span>
                                            <span class="fw-light"> User </span>
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="addUserForm">
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group form-group-default">
                                                        <label>Employee ID</label>
                                                        <input type="text" name="employee_id" placeholder="Employee ID"
                                                            class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 pe-0">
                                                    <div class="form-group form-group-default">
                                                        <label>First name</label>
                                                        <input type="text" name="firstname" placeholder="First name"
                                                            class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Last name</label>
                                                        <input type="text" name="lastname" placeholder="Last name"
                                                            class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group form-group-default">
                                                        <label>Email Address</label>
                                                        <input type="text" name="email" placeholder="Email"
                                                            class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Password</label>
                                                        <input type="password" name="password" placeholder="Password"
                                                            class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Confirm Password</label>
                                                        <input type="password" name="confirm_password"
                                                            placeholder="Confirm Password" class="form-control"
                                                            required>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <?php
                                                    $query = "SELECT * FROM table_user_role";
                                                    $query_run = mysqli_query($conn, $query);

                                                    if (mysqli_num_rows($query_run) > 0) {
                                                    ?>
                                                        <label for="its_device">User Role</label>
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

                                                <div class="col-md-6">
                                                    <label for="status">Status</label>
                                                    <select class="form-select" name="status"
                                                        aria-label="Default select example" required>
                                                        <option value="" disabled selected>Open to select status</option>
                                                        <option value="active">Active</option>
                                                        <option value="inactive">Deactivate</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="submit" class="btn btn-primary">
                                                    Submit
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="userEditModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold"> Update</span>
                                            <span class="fw-light"> User </span>
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="updateUser">
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group form-group-default">
                                                        <input type="hidden" name="id" id="id">
                                                        <label>Employee ID</label>
                                                        <input type="text" name="employee_id" id="employee_id"
                                                            placeholder="Employee ID" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 pe-0">
                                                    <div class="form-group form-group-default">
                                                        <label>First name</label>
                                                        <input type="text" name="firstname" id="firstname"
                                                            placeholder="First name" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Last name</label>
                                                        <input type="text" name="lastname" id="lastname"
                                                            placeholder="Last name" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group form-group-default">
                                                        <label>Email Address</label>
                                                        <input type="text" name="email" id="email" placeholder="Email"
                                                            class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Password</label>
                                                        <input type="password" name="password" id="password"
                                                            placeholder="Password" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Confirm Password</label>
                                                        <input type="password" name="confirm_password"
                                                            id="confirm_password" placeholder="confirm_password"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                <input type="hidden" name="current_password" id="current_password"> <!-- Hidden field for actual password -->

                                                <div class="col-md-6">
                                                    <?php
                                                    $query = "SELECT * FROM table_user_role";
                                                    $query_run = mysqli_query($conn, $query);

                                                    if (mysqli_num_rows($query_run) > 0) {
                                                    ?>
                                                        <label for="its_device">User Role</label>
                                                        <select class="form-select" name="user_role" id="user_role"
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
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Status</label>
                                                        <input type="text" name="status" id="status"
                                                            placeholder="status" class="form-control" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="submit" class="btn btn-primary">
                                                    Submit
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- View User Modal -->
                        <div class="modal fade" id="viewUserModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold"> View</span>
                                            <span class="fw-light"> User </span>
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group form-group-default">
                                                        <label>Employee ID</label>
                                                        <input type="text" id="view_employee_id" class="form-control"
                                                            readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 pe-0">
                                                    <div class="form-group form-group-default">
                                                        <label>First name</label>
                                                        <input type="text" id="view_firstname" class="form-control"
                                                            disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Last name</label>
                                                        <input type="text" id="view_lastname" class="form-control"
                                                            disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group form-group-default">
                                                        <label>Email Address</label>
                                                        <input type="text" id="view_email" class="form-control"
                                                            disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Status</label>
                                                        <input type="text" id="view_status" class="form-control"
                                                            disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>User Role</label>
                                                        <input type="text" id="view_role" class="form-control" disabled>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="submit" class="btn btn-primary">
                                                    Close
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="users" class="cell-border" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM table_users";
                                    $query_run = mysqli_query($conn, $query);

                                    if (mysqli_num_rows($query_run) > 0) {
                                        foreach ($query_run as $user) {
                                    ?>
                                            <tr>
                                                <td><?= htmlspecialchars($user['employee_id'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($user['firstname'], ENT_QUOTES, 'UTF-8') . " " . htmlspecialchars($user['lastname'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($user['user_role'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td>
                                                    <label class="switch">
                                                        <input type="checkbox"
                                                            class="status-toggle"
                                                            data-id="<?= htmlspecialchars($user['id']) ?>"
                                                            data-table="table_users"
                                                            aria-label="Toggle user status for <?= htmlspecialchars($user['id']) ?>"
                                                            <?= strtolower($user['status']) === 'active' ? 'checked' : '' ?>>
                                                        <span class="slider"></span>
                                                    </label>
                                                </td>

                                                <td>
                                                    <button type="button" class="viewUserBtn btn btn-primary btn-sm"
                                                        value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="editUserBtn btn btn-success btn-sm"
                                                        value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                </td>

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

<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>