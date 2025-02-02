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

<div class="container">
    <div class="page-inner">
        <div class="page-header position-relative">
            <h3 class="fw-bold mb-3">Peripheral Table</h3>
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
                    <a href="#">Peripheral</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Peripheral List</a>
                </li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Peripheral Management</h4>
                            <a class="btn btn-primary ms-auto" data-bs-toggle="modal" data-bs-target="#addPeripheralModal"><i class="fa fa-plus"></i> &nbsp; Peripheral</a>&nbsp;
                            <a class="btn btn-success" data-bs-toggle="modal" data-bs-target="#requestPeripheralModal"><i class="fa fa-plus"></i> &nbsp; Request</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="peripheralTable" class="cell-border" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Peripheral</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Measure</th>
                                        <th>Measurements</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM table_peripheral";
                                    $query_run = mysqli_query($conn, $query);

                                    if (mysqli_num_rows($query_run) > 0) {
                                        foreach ($query_run as $items) {
                                    ?>
                                            <tr>
                                                <td><?= htmlspecialchars($items['peripheral'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($items['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($items['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($items['measure'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($items['measurement'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td>
                                                    <div class="form-button-action">
                                                        <button type="button" class="editPeripheralBtn btn btn-success btn-sm"
                                                            value="<?= htmlspecialchars($items['id'], ENT_QUOTES, 'UTF-8') ?>"><i
                                                                class="fa fa-edit"></i></button>
                                                    </div>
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

<!-- ADD PERIPHERAL MODAL-->
<div class="modal fade" id="addPeripheralModal" tabindex="-1" aria-labelledby="addPeripheralModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="addPeripheralModal">Add Consumable</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="col-md-12 col-lg-12">
                    <form id="addPeripheralForm">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                        <div class="form-group">
                            <label for="peripheral">Peripheral</label>
                            <input type="text" id="peripheral" name="peripheral" class="form-control" required />
                        </div>
                        <div class="form-group">
                            <label for="brand">Brand</label>
                            <input type="text" id="brand" name="brand" class="form-control" required />
                        </div>
                        <div class="form-group">
                            <label for="model">Model</label>
                            <input type="text" id="model" name="model" class="form-control" required />
                        </div>
                        <div class="form-group">
                            <label for="measure">Measure</label>
                            <input type="number" id="measure" name="measure" class="form-control" required />
                        </div>
                        <div class="form-group">
                            <label for="measurement">Measurement</label>
                            <input type="text" id="measurement" name="measurement" class="form-control" required />
                        </div>
                        <div class="form-group">
                            <label for="date_requested">Date Requested</label>
                            <input type="date" id="date_requested" name="date_requested" class="form-control" required />
                        </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" id="addPeripheralBtn">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- UPDATE PERIPHERAL MODAL-->
<div class="modal fade" id="updatePeripheralModal" tabindex="-1" aria-labelledby="addPeripheralModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="addPeripheralModal">Update Consumable</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="col-md-12 col-lg-12">
                    <form id="updatePeripheralForm">
                        <input type="hidden" name="peripheral_id" id="peripheral_id">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                        <div class="form-group mb-3">
                            <label for="peripheral_peripheral" class="form-label">Peripheral</label>
                            <input type="text" id="peripheral_peripheral" name="peripheral" class="form-control" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="peripheral_brand" class="form-label">Brand</label>
                            <input type="text" id="peripheral_brand" name="brand" class="form-control" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="peripheral_model" class="form-label">Model</label>
                            <input type="text" id="peripheral_model" name="model" class="form-control" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="peripheral_measure" class="form-label">Measure</label>
                            <input type="number" id="peripheral_measure" name="measure" class="form-control" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="peripheral_measurement" class="form-label">Measurement</label>
                            <input type="text" id="peripheral_measurement" name="measurement" class="form-control" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="peripheral_date_requested" class="form-label">Date requested</label>
                            <input type="date" id="peripheral_date_requested" name="date_requested" class="form-control" required>
                        </div>

                        <div class="modal-footer px-0 pb-0">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="updatePeripheralBtn">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- REQUEST PERIPHERAL MODAL-->
<div class="modal fade" id="requestPeripheralModal" tabindex="-1" aria-labelledby="itemModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="itemModalLabel">Update Consumable</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="col-md-12 col-lg-12">

                    <form id="requestPeripheralForm">
                        <input type="text" name="id" id="request_peri_id">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                        <div class="form-group">
                            <label for="deviceSelect">Select Device</label>
                            <select id="deviceSelect" class="form-select" name="peripheral_value" required>
                                <option value="" disabled selected>Select Devices</option>
                                <?php

                                $query = "SELECT * FROM table_peripheral";
                                $query_run = mysqli_query($conn, $query);

                                if (!$query_run) {
                                    die("Query failed: " . mysqli_error($conn));
                                }

                                while ($row = mysqli_fetch_assoc($query_run)) { ?>
                                    <option value="<?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') ?>|<?= htmlspecialchars($row['peripheral'], ENT_QUOTES, 'UTF-8') ?>|<?= htmlspecialchars($row['brand'], ENT_QUOTES, 'UTF-8') ?>|<?= htmlspecialchars($row['model'], ENT_QUOTES, 'UTF-8') ?>|<?= htmlspecialchars($row['measure'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($row['peripheral'], ENT_QUOTES, 'UTF-8') ?> -
                                        <?= htmlspecialchars($row['brand'], ENT_QUOTES, 'UTF-8') ?> -
                                        <?= htmlspecialchars($row['model'], ENT_QUOTES, 'UTF-8') ?> -
                                        <?= htmlspecialchars($row['measure'], ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="Input">Measure</label>
                            <input type="text" id="request_peri_measure" name="measure" class="form-control" />
                        </div>

                        <div class="form-group">
                            <?php
                            $query = "SELECT * FROM table_department";
                            $query_run = mysqli_query($conn, $query);

                            if (mysqli_num_rows($query_run) > 0) {
                            ?>
                                <label for="deaprtment">Department</label>
                                <select class="form-select" name="department" id="request_peri_department"
                                    aria-label="Default select example" required>
                                    <option value="" disabled selected>Open to select Department</option>
                                    <?php
                                    while ($row = mysqli_fetch_assoc($query_run)) {
                                    ?>
                                        <option value="<?= htmlspecialchars($row['department'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($row['department'], ENT_QUOTES, 'UTF-8') ?>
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
                            $query = "SELECT * FROM table_borrowers_users";
                            $query_run = mysqli_query($conn, $query);

                            if (mysqli_num_rows($query_run) > 0) {
                            ?>
                                <label for="deaprtment">Requestor</label>
                                <select class="form-select" name="requestor" id="request_peri_requestor"
                                    aria-label="Default select example" required>
                                    <option value="" disabled selected>Open to select Requestor</option>
                                    <?php
                                    while ($row = mysqli_fetch_assoc($query_run)) {
                                    ?>
                                        <option value="<?= htmlspecialchars($row['firstname'] . ' ' . $row['lastname'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($row['firstname'] . ' ' . $row['lastname'], ENT_QUOTES, 'UTF-8') ?>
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
                            <label for="Input">Date Request</label>
                            <input type="date" id="request_peri_date_requested" name="date_requested" class="form-control" />
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="requestPeripheralBtn">Save</button>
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