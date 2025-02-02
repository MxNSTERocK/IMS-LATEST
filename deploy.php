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
                                    role="tab" aria-controls="pills-home" aria-selected="true">Deployed</a>
                            </li>
                        </ul>

                        <?php if ($_SESSION['user_role'] == 'admin' or  $_SESSION['user_role'] == 'its custodian'): ?>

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
                                            $query = "SELECT * FROM table_inventory WHERE status = 'Active' AND user_role = 'admin' OR user_role = 'its custodian'";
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
                                                    <th>Device</th>
                                                    <th>Brand</th>
                                                    <th>S/N</th>
                                                    <th>Location</th>
                                                    <th>Assigned</th>
                                                    <th>Date Borrow</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_inventory WHERE id IN (SELECT MIN(id) 
                                                FROM table_inventory WHERE status = 'Issued' AND (user_role = 'admin' OR user_role = 'its custodian') 
                                                GROUP BY borrowers_email)";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $req) {
                                                ?>
                                                        <tr>
                                                            <td><?= $req['its_device'] ?></td>
                                                            <td><?= $req['brand'] ?></td>
                                                            <td><?= $req['serial'] ?></td>
                                                            <td><?= $req['location'] ?></td>
                                                            <td><?= $req['borrowers_name'] ?></td>
                                                            <td><?= $req['borrowers_date'] ?></td>
                                                            <td>
                                                                <button
                                                                    type="button"
                                                                    class="viewDevicesBtn btn btn-primary btn-sm"
                                                                    data-email="<?= htmlspecialchars($req['borrowers_email'], ENT_QUOTES, 'UTF-8'); ?>"
                                                                    onclick="viewDevices('<?= htmlspecialchars($req['borrowers_email'], ENT_QUOTES, 'UTF-8'); ?>')">
                                                                    <li class="fa fa-eye"></li>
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

                        <?php elseif ($_SESSION['user_role'] == 'fts custodian'): ?>

                        <?php elseif ($_SESSION['user_role'] == 'eao custodian'): ?>

                        <?php elseif ($_SESSION['user_role'] == 'hrm custodian'): ?>

                        <?php elseif ($_SESSION['user_role'] == 'nursing custodian'): ?>

                        <?php elseif ($_SESSION['user_role'] == 'deans custodian'): ?>

                        <?php else: ?>
                            <h2>You are not allowed Here!</h2>
                            <!-- General user content goes here -->
                            <p>Access Denied!</p>

                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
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
</div>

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

<script>
function viewDevices(email) {
    window.location.href = "view_deployed.php?email=" + encodeURIComponent(email);
}
</script>

<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>