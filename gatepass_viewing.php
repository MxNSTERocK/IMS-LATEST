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
            <h3 class="fw-bold mb-3">Gatepass Viewing Table</h3>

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
                    <a href="#">Gatepass Tables</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Gatepass Approval List</a>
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
                            <h4 class="card-title">Gatepass Live Viewing</h4>

                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">


                            <?php if ($_SESSION['user_role'] == 'admin' or  $_SESSION['user_role'] == 'its custodian'): ?>
                               
                                <table id="gatePassTable" class="cell-border" style="width:100%">
                                    <thead>
                                        <tr>
                                            <!-- <th>ID</th> -->
                                            <th>Email</th>
                                            <th>Borrowers Name</th>
                                            <th>Device Name</th>
                                            <th>Brand</th>
                                            <th>Model</th>
                                            <th>Serial</th>
                                            <th>Approval</th>
                                            <!-- <th>Action</th> -->
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <!-- <th>ID</th> -->
                                        <th>Email</th>
                                        <th>Borrowers Name</th>
                                        <th>Device Name</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial</th>
                                        <th>Approval</th>
                                        <!-- <th>Action</th> -->
                                    </tfoot>
                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_clearance WHERE gatepass = 'yes' or gatepass = 'app' or gatepass = 'dis' AND user_role = 'admin' OR user_role = 'its custodian'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $user) {
                                        ?>
                                                <tr>
                                                    <!-- <td><?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?></td> -->
                                                    <td><?= htmlspecialchars($user['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <!-- <td><?= htmlspecialchars($user['approval_property'], ENT_QUOTES, 'UTF-8') ?></td> -->
                                                    <td
                                                        <?php
                                                        if ($user['approval_property'] === 'approve') {
                                                            echo 'style="background-color: green; color: white;"';
                                                        } elseif ($user['approval_property'] === null) {
                                                            echo 'style="background-color: yellow; color: black;"';
                                                        } elseif ($user['approval_property'] === 'disapprove') {
                                                            echo 'style="background-color: red; color: white;"';
                                                        }
                                                        ?>>
                                                        <?php
                                                        if ($user['approval_property'] === 'approve') {
                                                            echo 'Approve';
                                                        } elseif ($user['approval_property'] === null) {
                                                            echo 'Requesting';
                                                        } elseif ($user['approval_property'] === 'disapprove') {
                                                            echo 'Disapprove';
                                                        }
                                                        ?>
                                                    </td>

                                                    <!-- <td>
                                                    <button type="button" class="viewUserBtn btn btn-primary btn-sm"
                                                        value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="editUserBtn btn btn-success btn-sm"
                                                        value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                </td> -->

                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                
                                </table>

                            <?php elseif ($_SESSION['user_role'] == 'fts custodian'): ?>

                                <table id="gatePassTable" class="cell-border" style="width:100%">
                                    <thead>
                                        <tr>
                                            <!-- <th>ID</th> -->
                                            <th>Email</th>
                                            <th>Borrowers Name</th>
                                            <th>Device Name</th>
                                            <th>Brand</th>
                                            <th>Model</th>
                                            <th>Serial</th>
                                            <th>Approval</th>
                                            <!-- <th>Action</th> -->
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <!-- <th>ID</th> -->
                                        <th>Email</th>
                                        <th>Borrowers Name</th>
                                        <th>Device Name</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial</th>
                                        <th>Approval</th>
                                        <!-- <th>Action</th> -->
                                    </tfoot>
                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_clearance WHERE gatepass = 'yes' or gatepass = 'app' or gatepass = 'dis' AND user_role = 'fts custodian'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $user) {
                                        ?>
                                                <tr>
                                                    <!-- <td><?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?></td> -->
                                                    <td><?= htmlspecialchars($user['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <!-- <td><?= htmlspecialchars($user['approval_property'], ENT_QUOTES, 'UTF-8') ?></td> -->
                                                    <td
                                                        <?php
                                                        if ($user['approval_property'] === 'approve') {
                                                            echo 'style="background-color: green; color: white;"';
                                                        } elseif ($user['approval_property'] === null) {
                                                            echo 'style="background-color: yellow; color: black;"';
                                                        } elseif ($user['approval_property'] === 'disapprove') {
                                                            echo 'style="background-color: red; color: white;"';
                                                        }
                                                        ?>>
                                                        <?php
                                                        if ($user['approval_property'] === 'approve') {
                                                            echo 'Approve';
                                                        } elseif ($user['approval_property'] === null) {
                                                            echo 'Requesting';
                                                        } elseif ($user['approval_property'] === 'disapprove') {
                                                            echo 'Disapprove';
                                                        }
                                                        ?>
                                                    </td>

                                                    <!-- <td>
                                                    <button type="button" class="viewUserBtn btn btn-primary btn-sm"
                                                        value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="editUserBtn btn btn-success btn-sm"
                                                        value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                </td> -->

                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                                
                            <?php elseif ($_SESSION['user_role'] == 'eao custodian'): ?>

                                <table id="gatePassTable" class="cell-border" style="width:100%">
                                    <thead>
                                        <tr>
                                            <!-- <th>ID</th> -->
                                            <th>Email</th>
                                            <th>Borrowers Name</th>
                                            <th>Device Name</th>
                                            <th>Brand</th>
                                            <th>Model</th>
                                            <th>Serial</th>
                                            <th>Approval</th>
                                            <!-- <th>Action</th> -->
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <!-- <th>ID</th> -->
                                        <th>Email</th>
                                        <th>Borrowers Name</th>
                                        <th>Device Name</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial</th>
                                        <th>Approval</th>
                                        <!-- <th>Action</th> -->
                                    </tfoot>
                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_clearance WHERE gatepass = 'yes' or gatepass = 'app' or gatepass = 'dis' AND user_role = 'eao custodian'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $user) {
                                        ?>
                                                <tr>
                                                    <!-- <td><?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?></td> -->
                                                    <td><?= htmlspecialchars($user['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <!-- <td><?= htmlspecialchars($user['approval_property'], ENT_QUOTES, 'UTF-8') ?></td> -->
                                                    <td
                                                        <?php
                                                        if ($user['approval_property'] === 'approve') {
                                                            echo 'style="background-color: green; color: white;"';
                                                        } elseif ($user['approval_property'] === null) {
                                                            echo 'style="background-color: yellow; color: black;"';
                                                        } elseif ($user['approval_property'] === 'disapprove') {
                                                            echo 'style="background-color: red; color: white;"';
                                                        }
                                                        ?>>
                                                        <?php
                                                        if ($user['approval_property'] === 'approve') {
                                                            echo 'Approve';
                                                        } elseif ($user['approval_property'] === null) {
                                                            echo 'Requesting';
                                                        } elseif ($user['approval_property'] === 'disapprove') {
                                                            echo 'Disapprove';
                                                        }
                                                        ?>
                                                    </td>

                                                    <!-- <td>
                                                    <button type="button" class="viewUserBtn btn btn-primary btn-sm"
                                                        value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="editUserBtn btn btn-success btn-sm"
                                                        value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                </td> -->

                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>

                            <?php elseif ($_SESSION['user_role'] == 'hrm custodian'): ?>

                                <table id="gatePassTable" class="cell-border" style="width:100%">
                                    <thead>
                                        <tr>
                                            <!-- <th>ID</th> -->
                                            <th>Email</th>
                                            <th>Borrowers Name</th>
                                            <th>Device Name</th>
                                            <th>Brand</th>
                                            <th>Model</th>
                                            <th>Serial</th>
                                            <th>Approval</th>
                                            <!-- <th>Action</th> -->
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <!-- <th>ID</th> -->
                                        <th>Email</th>
                                        <th>Borrowers Name</th>
                                        <th>Device Name</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial</th>
                                        <th>Approval</th>
                                        <!-- <th>Action</th> -->
                                    </tfoot>
                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_clearance WHERE gatepass = 'yes' or gatepass = 'app' or gatepass = 'dis' AND user_role = 'hrm custodian'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $user) {
                                        ?>
                                                <tr>
                                                    <!-- <td><?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?></td> -->
                                                    <td><?= htmlspecialchars($user['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <!-- <td><?= htmlspecialchars($user['approval_property'], ENT_QUOTES, 'UTF-8') ?></td> -->
                                                    <td
                                                        <?php
                                                        if ($user['approval_property'] === 'approve') {
                                                            echo 'style="background-color: green; color: white;"';
                                                        } elseif ($user['approval_property'] === null) {
                                                            echo 'style="background-color: yellow; color: black;"';
                                                        } elseif ($user['approval_property'] === 'disapprove') {
                                                            echo 'style="background-color: red; color: white;"';
                                                        }
                                                        ?>>
                                                        <?php
                                                        if ($user['approval_property'] === 'approve') {
                                                            echo 'Approve';
                                                        } elseif ($user['approval_property'] === null) {
                                                            echo 'Requesting';
                                                        } elseif ($user['approval_property'] === 'disapprove') {
                                                            echo 'Disapprove';
                                                        }
                                                        ?>
                                                    </td>

                                                    <!-- <td>
                                                    <button type="button" class="viewUserBtn btn btn-primary btn-sm"
                                                        value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="editUserBtn btn btn-success btn-sm"
                                                        value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                </td> -->

                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>

                            <?php elseif ($_SESSION['user_role'] == 'nursing custodian'): ?>
                                
                                <table id="gatePassTable" class="cell-border" style="width:100%">
                                    <thead>
                                        <tr>
                                            <!-- <th>ID</th> -->
                                            <th>Email</th>
                                            <th>Borrowers Name</th>
                                            <th>Device Name</th>
                                            <th>Brand</th>
                                            <th>Model</th>
                                            <th>Serial</th>
                                            <th>Approval</th>
                                            <!-- <th>Action</th> -->
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <!-- <th>ID</th> -->
                                        <th>Email</th>
                                        <th>Borrowers Name</th>
                                        <th>Device Name</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial</th>
                                        <th>Approval</th>
                                        <!-- <th>Action</th> -->
                                    </tfoot>
                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_clearance WHERE gatepass = 'yes' or gatepass = 'app' or gatepass = 'dis' AND user_role = 'nursing custodian'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $user) {
                                        ?>
                                                <tr>
                                                    <!-- <td><?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?></td> -->
                                                    <td><?= htmlspecialchars($user['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <!-- <td><?= htmlspecialchars($user['approval_property'], ENT_QUOTES, 'UTF-8') ?></td> -->
                                                    <td
                                                        <?php
                                                        if ($user['approval_property'] === 'approve') {
                                                            echo 'style="background-color: green; color: white;"';
                                                        } elseif ($user['approval_property'] === null) {
                                                            echo 'style="background-color: yellow; color: black;"';
                                                        } elseif ($user['approval_property'] === 'disapprove') {
                                                            echo 'style="background-color: red; color: white;"';
                                                        }
                                                        ?>>
                                                        <?php
                                                        if ($user['approval_property'] === 'approve') {
                                                            echo 'Approve';
                                                        } elseif ($user['approval_property'] === null) {
                                                            echo 'Requesting';
                                                        } elseif ($user['approval_property'] === 'disapprove') {
                                                            echo 'Disapprove';
                                                        }
                                                        ?>
                                                    </td>

                                                    <!-- <td>
                                                    <button type="button" class="viewUserBtn btn btn-primary btn-sm"
                                                        value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="editUserBtn btn btn-success btn-sm"
                                                        value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                </td> -->

                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>

                            <?php elseif ($_SESSION['user_role'] == 'deans custodian'): ?>

                                <table id="gatePassTable" class="cell-border" style="width:100%">
                                    <thead>
                                        <tr>
                                            <!-- <th>ID</th> -->
                                            <th>Email</th>
                                            <th>Borrowers Name</th>
                                            <th>Device Name</th>
                                            <th>Brand</th>
                                            <th>Model</th>
                                            <th>Serial</th>
                                            <th>Approval</th>
                                            <!-- <th>Action</th> -->
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <!-- <th>ID</th> -->
                                        <th>Email</th>
                                        <th>Borrowers Name</th>
                                        <th>Device Name</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial</th>
                                        <th>Approval</th>
                                        <!-- <th>Action</th> -->
                                    </tfoot>
                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_clearance WHERE gatepass = 'yes' or gatepass = 'app' or gatepass = 'dis' AND user_role = 'deans custodian'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $user) {
                                        ?>
                                                <tr>
                                                    <!-- <td><?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?></td> -->
                                                    <td><?= htmlspecialchars($user['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <!-- <td><?= htmlspecialchars($user['approval_property'], ENT_QUOTES, 'UTF-8') ?></td> -->
                                                    <td
                                                        <?php
                                                        if ($user['approval_property'] === 'approve') {
                                                            echo 'style="background-color: green; color: white;"';
                                                        } elseif ($user['approval_property'] === null) {
                                                            echo 'style="background-color: yellow; color: black;"';
                                                        } elseif ($user['approval_property'] === 'disapprove') {
                                                            echo 'style="background-color: red; color: white;"';
                                                        }
                                                        ?>>
                                                        <?php
                                                        if ($user['approval_property'] === 'approve') {
                                                            echo 'Approve';
                                                        } elseif ($user['approval_property'] === null) {
                                                            echo 'Requesting';
                                                        } elseif ($user['approval_property'] === 'disapprove') {
                                                            echo 'Disapprove';
                                                        }
                                                        ?>
                                                    </td>

                                                    <!-- <td>
                                                    <button type="button" class="viewUserBtn btn btn-primary btn-sm"
                                                        value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="editUserBtn btn btn-success btn-sm"
                                                        value="<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                </td> -->

                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>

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
    </div>
</div>

<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>