<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header position-relative">
            <h3 class="fw-bold mb-3">View deployed Table</h3>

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
                    <a href="#">View Deployed List</a>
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
                            <h4 class="card-title">Deployed Device</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="deployTable" class="cell-border" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Device</th>
                                        <th>Brand</th>
                                        <th>Serial</th>
                                        <th>Location</th>
                                        <th>Assigned</th>
                                        <th>Date Borrow</th>
                                        <th>Selector</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (isset($_GET['email'])) {
                                        $email = mysqli_real_escape_string($conn, $_GET['email']);

                                        // Fetch all devices assigned to the email
                                        $query = "SELECT * FROM table_inventory WHERE borrowers_email = '$email' AND status = 'Issued'";
                                        $query_run = mysqli_query($conn, $query);

                                        echo "<h3>Accountable: $email</h3>";
                                    } else {
                                        echo "<p>Email not specified.</p>";
                                    }

                                    if (mysqli_num_rows($query_run) > 0) {
                                        foreach ($query_run as $device) {
                                    ?>
                                            <tr>
                                                <td><?= htmlspecialchars($device['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($device['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($device['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($device['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($device['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($device['borrowers_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td>
                                                    <a href="print_accountability.php?id=<?= urlencode($device['id']); ?>" class="btn btn-primary btn-sm">
                                                        <i class="fa fa-print"></i>
                                                    </a>
                                                    <button type="button" class="pulloutDeployedBtn btn btn-danger btn-sm"
                                                        value="<?= htmlspecialchars($device['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <i class="fa fa-toggle-on" aria-hidden="true"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='7'>No devices found for this email.</td></tr>";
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

<!-- Modal -->
<div class="modal fade" id="pulloutModal" tabindex="-1" aria-labelledby="pulloutModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pulloutModalLabel">Pullout Device</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="pulloutDeployedForm">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <input type="text" name="id" id="pullout_id">

                    <div class="form-group form-group-default">
                        <label>Device</label>
                        <input type="text" name="its_device" id="pullout_its_device" class="form-control" required>
                    </div>

                    <div class="form-group form-group-default">
                        <label>Serial</label>
                        <input type="text" name="serial" id="pullout_serial" class="form-control" required>
                    </div>

                    <div class="form-group form-group-default">
                        <label>Brand</label>
                        <input type="text" name="brand" id="pullout_brand" class="form-control" required>
                    </div>

                    <div class="form-group form-group-default">
                        <label>Borrow Date</label>
                        <input type="date" name="borrowers_date" id="pullout_borrowers_date" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-select" name="status" id="pullout_status" required>
                                <option value="" disabled>Select status</option>
                                <option value="Active">Pullout</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="confirmPulloutBtn">Confirm Pullout</button>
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