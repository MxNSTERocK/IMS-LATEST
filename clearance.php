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
            <h3 class="fw-bold mb-3">Clerance Table</h3>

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
                    <a href="#">Clerance List</a>
                </li>
            </ul>

            <!-- Report Button aligned to the right -->
            <!-- <form action="export_excel.php" method="POST" class="position-absolute" style="top: 0; right: 0;">
                <button type="submit" name="report_users" class="btn btn-primary">
                    Report
                </button>
            </form> -->
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Clerance Management</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="cleranceTable" class="cell-border" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Borrowers Name</th>
                                        <th>Borrowers Email</th>
                                        <th scope="row">Borrowed &nbsp;&nbsp;&nbsp;&nbsp; || &nbsp;&nbsp;&nbsp;&nbsp; Return</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <?php if ($_SESSION['user_role'] == 'admin' or $_SESSION['user_role'] == 'its custodian'): ?>

                                    <?php
                                    // Define a query to count statuses
                                    $status_count_query = "SELECT COUNT(CASE WHEN status = 'borrowed' THEN 1 END) AS borrowed_count, COUNT(CASE WHEN status = 'returned' THEN 1 END) AS returned_count FROM table_clearance";

                                    // Run the query
                                    $status_count_result = mysqli_query($conn, $status_count_query);

                                    // Initialize variables to store counts
                                    $borrowed_count = 0;
                                    $returned_count = 0;

                                    if ($status_count_result && $row = mysqli_fetch_assoc($status_count_result)) {
                                        $borrowed_count = $row['borrowed_count'];
                                        $returned_count = $row['returned_count'];
                                    }
                                    ?>

                                    <tbody>
                                        <?php
                                        // Query to fetch distinct borrowers
                                        $query = "WITH ranked AS (SELECT id, borrowers_name, borrowers_email, 
                                                ROW_NUMBER() OVER (PARTITION BY borrowers_email ORDER BY id) AS rn
                                                FROM table_clearance
                                                WHERE user_role IN ('admin', 'its custodian'))
                                                SELECT id, borrowers_name, borrowers_email FROM ranked WHERE rn = 1";

                                        $query_run = mysqli_query($conn, $query);

                                        if ($query_run && mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $user) {
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><a href="clearance_view.php?borrowers_email=<?= urlencode($user['borrowers_email']); ?>"><?= htmlspecialchars($user['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></a></td>

                                                    <!-- Display the counts -->
                                                    <td colspan="1" style="background-color: yellow;" class="table-active">Borrowed: <?= $borrowed_count ?> &nbsp; || &nbsp; Returned: <?= $returned_count ?></td>

                                                    <td>
                                                        <a href="clearance_view.php?borrowers_email=<?= urlencode($user['borrowers_email']); ?>" class="viewBorrowDeviceBtn btn btn-primary btn-sm">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    </td>

                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>

                                <?php elseif ($_SESSION['user_role'] == 'fts custodian'): ?>

                                    <tbody>
                                        <?php
                                        $borrowers_name = isset($_GET['borrowers_name']) ? $_GET['borrowers_name'] : '';

                                        $query = "SELECT * FROM table_clearance WHERE status = 'borrowed' AND user_role = 'fts custodian'";

                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $user) {
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td>
                                                        <a href="clearance_view.php?id=<?= urlencode($user['id']); ?>"
                                                            class="viewBorrowDeviceBtn btn btn-primary btn-sm">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>

                                <?php elseif ($_SESSION['user_role'] == 'eao custodian'): ?>

                                    <tbody>
                                        <?php
                                        $borrowers_name = isset($_GET['borrowers_name']) ? $_GET['borrowers_name'] : '';

                                        $query = "SELECT * FROM table_clearance WHERE status = 'borrowed' AND user_role = 'eao custodian'";

                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $user) {
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td>
                                                        <a href="clearance_view.php?id=<?= urlencode($user['id']); ?>"
                                                            class="viewBorrowDeviceBtn btn btn-primary btn-sm">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>

                                <?php elseif ($_SESSION['user_role'] == 'hrm custodian'): ?>

                                    <tbody>
                                        <?php
                                        $borrowers_name = isset($_GET['borrowers_name']) ? $_GET['borrowers_name'] : '';

                                        $query = "SELECT * FROM table_clearance WHERE status = 'borrowed' AND user_role = 'hrm custodian'";

                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $user) {
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td>
                                                        <a href="clearance_view.php?id=<?= urlencode($user['id']); ?>"
                                                            class="viewBorrowDeviceBtn btn btn-primary btn-sm">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>

                                <?php elseif ($_SESSION['user_role'] == 'nursing custodian'): ?>

                                    <tbody>
                                        <?php
                                        $borrowers_name = isset($_GET['borrowers_name']) ? $_GET['borrowers_name'] : '';

                                        $query = "SELECT * FROM table_clearance WHERE status = 'borrowed' AND user_role = 'nursing custodian'";

                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $user) {
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td>
                                                        <a href="clearance_view.php?id=<?= urlencode($user['id']); ?>"
                                                            class="viewBorrowDeviceBtn btn btn-primary btn-sm">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>

                                <?php elseif ($_SESSION['user_role'] == 'deans custodian'): ?>

                                    <tbody>
                                        <?php
                                        $borrowers_name = isset($_GET['borrowers_name']) ? $_GET['borrowers_name'] : '';

                                        $query = "SELECT * FROM table_clearance WHERE status = 'borrowed' AND user_role = 'deans custodian'";

                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $user) {
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($user['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($user['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td>
                                                        <a href="clearance_view.php?id=<?= urlencode($user['id']); ?>"
                                                            class="viewBorrowDeviceBtn btn btn-primary btn-sm">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>

                                <?php else: ?>
                                    <h2>General User Dashboard</h2>
                                    <!-- General user content goes here -->
                                    <p>Welcome to the user portal. Access your information here.</p>

                                <?php endif; ?>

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