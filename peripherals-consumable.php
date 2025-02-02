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
            <h3 class="fw-bold mb-3">Consumable Table</h3>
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
                    <a href="#">Consumable</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Consumable List</a>
                </li>
            </ul>

            <!-- Report Button aligned to the right -->
            <form action="export_excel.php" method="POST" class="position-absolute" style="top: 0; right: 0;">
                <button type="submit" name="report_request_consumable" class="btn btn-primary">
                    Report
                </button>
            </form>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Consumable Management</h4>
                            <a href="peripherals-consumable-forms.php" class="btn btn-primary btn-round ms-auto
                            " data-bs-toggle="modal" data-bs-target="#itemModal">
                                <i class="fa fa-plus"></i> &nbsp; Items</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="periandconsuTable" class="cell-border" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>location</th>
                                        <th>Serial</th>
                                        <th>Date deploy</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <th>Name</th>
                                    <th>location</th>
                                    <th>Serial</th>
                                    <th>Date deploy.</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tfoot>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM table_consumable_and_peripherals";
                                    $query_run = mysqli_query($conn, $query);

                                    if (mysqli_num_rows($query_run) > 0) {
                                        foreach ($query_run as $items) {
                                    ?>
                                            <tr>
                                                <td><?= htmlspecialchars($items['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($items['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($items['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($items['date_deployed'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($items['status'], ENT_QUOTES, 'UTF-8') ?></td>

                                                <td>
                                                    <div class="form-button-action">
                                                        <button type="button" class="editConsumableBtn btn btn-success btn-sm"
                                                            value="<?= htmlspecialchars($items['id'], ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa-edit"></i></button>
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

<!-- ADD CONSUMABLE MODAL-->
<div class="modal fade" id="itemModal" tabindex="-1" aria-labelledby="itemModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="itemModalLabel">Add Items</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="col-md-12 col-lg-12">
                    <form id="itemForm">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="form-group">
                            <label for="email2">Type</label>
                            <select class="form-select" name="selection" id="selection"
                                aria-label="Default select example">
                                <option selected>Open this select Items</option>
                                <option value="Consumable">Consumable</option>
                                <option value="Peripheral">Peripheral</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="Input">Item Name</label>
                            <input type="text" id="name" name="name" class="form-control" />
                        </div>
                        <div class="form-group">
                            <label for="Input">Serial Number</label>
                            <input type="text" id="serial" name="serial" class="form-control" />
                        </div>
                        <div class="form-group">
                            <?php
                            $query = 'SELECT status FROM table_inventory ORDER BY id ASC LIMIT 1';
                            $query_run = mysqli_query($conn, $query);
                            $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';

                            ?>
                            <label for="status">Status</label>
                            <select class="form-select" name="status" id="status" aria-label="Default select example">
                                <option value="" disabled <?php echo $current_status == '' ? 'selected' : ''; ?>>
                                    Open this select Status
                                </option>
                                <option value="Active" <?php echo $current_status == 'Active' ? 'selected' : ''; ?>>
                                    Active
                                </option>
                                <option value="Repair" <?php echo $current_status == 'Repair' ? 'selected' : ''; ?>>
                                    Repair
                                </option>
                                <option value="Defective"
                                    <?php echo $current_status == 'Defective' ? 'selected' : ''; ?>>
                                    Defective</option>
                                <option value="Dispose" <?php echo $current_status == 'Dispose' ? 'selected' : ''; ?>>
                                    Dispose
                                </option>
                            </select>
                        </div>
                </div>
                <div class="col-md-6 col-lg-12">
                    <div class="form-group">
                        <label for="location">Location</label>
                        <select class="form-select" name="location" id="location" aria-label="Default select example">
                            <option selected disabled>Select a location</option>
                            <?php
                            $location_query = 'SELECT * FROM table_location';
                            $location_query_run = mysqli_query($conn, $location_query);

                            if (mysqli_num_rows($location_query_run) > 0) {
                                while ($location = mysqli_fetch_assoc($location_query_run)) {
                                    $building = $location['building'];
                                    $floor = $location['floor'];
                                    $room = $location['room'];

                                    $selected = isset($stats['building']) && $building == $stats['building'] ? 'selected' : '';

                                    $value = htmlspecialchars($building . '-' . $floor . '-' . $room);
                                    echo "<option value=\"$value\" $selected>" .
                                        htmlspecialchars(string: $building . " - " . $floor . " Floor, Room " . $room) .
                                        "</option>";
                                }
                            } else {
                                echo '<option disabled>No locations found</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="Input">Date Deployed</label>
                        <input type="date" id="date_deployed" name="date_deployed" value="" class="form-control" />
                    </div>
                    <div class="form-group">
                        <label for="Input">Consumed</label>
                        <input type="text" id="consumed" name="consumed" value="No" class="form-control" readonly/>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" id="peripherals_consumanleBtn">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- UPDATE CONSUMABLE MODAL-->
<div class="modal fade" id="updateConsumableModal" tabindex="-1" aria-labelledby="itemModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="itemModalLabel">Update Consumable</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="col-md-12 col-lg-12">
                    <form id="updateConsumableForm">
                        <input type="text" name="id" id="consumable_id">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="form-group">
                            <label for="email2">Type</label>
                            <select class="form-select" name="selection" id="consumable_selection"
                                aria-label="Default select example">
                                <option selected>Open this select Items</option>
                                <option value="Consumable">Consumable</option>
                                <option value="Peripheral">Peripheral</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="Input">Item Name</label>
                            <input type="text" id="consumable_name" name="name" class="form-control" />
                        </div>
                        <div class="form-group">
                            <label for="Input">Serial Number</label>
                            <input type="text" id="consumable_serial" name="serial" class="form-control" />
                        </div>
                        <div class="form-group">
                            <?php
                            $query = 'SELECT status FROM table_consumable_and_peripherals ORDER BY id ASC LIMIT 1';
                            $query_run = mysqli_query($conn, $query);
                            $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';

                            ?>
                            <label for="status">Status</label>
                            <select class="form-select" name="status" id="consumable_status" aria-label="Default select example">
                                <option value="" disabled <?php echo $current_status == '' ? 'selected' : ''; ?>>
                                    Open this select Status
                                </option>
                                <option value="Active" <?php echo $current_status == 'Active' ? 'selected' : ''; ?>>
                                    Available
                                </option>
                                <option value="Inactive" <?php echo $current_status == 'Inactive' ? 'selected' : ''; ?>>
                                    Not Available
                                </option>
                            </select>
                        </div>
                </div>
                <div class="col-md-6 col-lg-12">
                    <div class="form-group">
                        <label for="location">Location</label>
                        <select class="form-select" name="location" id="consumable_location" aria-label="Default select example">
                            <option selected disabled>Select a location</option>
                            <?php
                            $location_query = 'SELECT * FROM table_location';
                            $location_query_run = mysqli_query($conn, $location_query);

                            if (mysqli_num_rows($location_query_run) > 0) {
                                while ($location = mysqli_fetch_assoc($location_query_run)) {
                                    $building = $location['building'];
                                    $floor = $location['floor'];
                                    $room = $location['room'];

                                    $selected = isset($stats['building']) && $building == $stats['building'] ? 'selected' : '';

                                    $value = htmlspecialchars($building . '-' . $floor . '-' . $room);
                                    echo "<option value=\"$value\" $selected>" .
                                        htmlspecialchars(string: $building . " - " . $floor . " Floor, Room " . $room) .
                                        "</option>";
                                }
                            } else {
                                echo '<option disabled>No locations found</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="Input">Date Deployed</label>
                        <input type="date" id="consumable_date_deployed" name="date_deployed" value="" class="form-control" />
                    </div>
                    <div class="form-group">
                        <label for="email2">consumed</label>
                        <select class="form-select" name="consumed" id="consumable_consumed" aria-label="Default select example">
                            <option selected>Open this select Items</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" id="updateConsumableBtn">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>

<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>