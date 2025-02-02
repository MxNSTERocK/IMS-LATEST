<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<!-- swal.fire || toast notification -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">ITS Form</h3>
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
                    <a href="#">Other Forms</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Add New Devices Form</a>
                </li>
            </ul>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title mt-3">QR Code or Barcode</h4>
                <div class="row row-demo-grid">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">QR Code or Barcode</h5>
                                <p class="card-text">QR Code or Barcode Generator</p>
                                <a href="#" class="btn btn-primary">QR Code or Barcode</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">ITS Form</div>
                    </div>
                    <div class="card-body">
                        <form id="addDeviceForm">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="row">
                                <div class="col-md-6 col-lg-4">
                                    <label class="mb-1"><b>Device</b></label>

                                    <div class="form-group">
                                        <?php
                                        $query = "SELECT * FROM table_devices WHERE user_role = '$user_role' AND device_name NOT IN ('laptop', 'system unit')";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                        ?>
                                            <label for="its_device">Device Type</label>
                                            <select class="form-select" name="its_device" id="its_device" aria-label="Default select example" required>
                                                <option value="" disabled selected>Select Devices</option>
                                                <?php
                                                while ($row = mysqli_fetch_assoc($query_run)) {
                                                ?>
                                                    <option value="<?= htmlspecialchars($row['device_name'], ENT_QUOTES, 'UTF-8') ?>">
                                                        <?= htmlspecialchars($row['device_name'], ENT_QUOTES, 'UTF-8') ?>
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
                                        <label for="brand">Brand</label>
                                        <input type="text" id="brand" name="brand" class="form-control" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="model">Model</label>
                                        <input type="text" id="model" name="model" class="form-control" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="serial">Serial Number</label>
                                        <input type="text" id="serial" name="serial" class="form-control" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="location">Location</label>
                                        <select class="form-select" name="location" id="location"
                                            aria-label="Default select example">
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
                                </div>
                                <div class="col-md-6 col-lg-4">
                                    <label class="mb-1"><b>Device Details</b></label>
                                    <div class="form-group">
                                        <?php
                                        // Query to fetch current status from the database
                                        $query = 'SELECT status FROM table_inventory ORDER BY id ASC LIMIT 1';
                                        $query_run = mysqli_query($conn, $query);

                                        // Handle potential query errors
                                        if ($query_run && mysqli_num_rows($query_run) > 0) {
                                            $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';
                                        } else {
                                            $current_status = '';  // Default to empty if no result or error occurs
                                        }

                                        // Sanitize the current status
                                        $current_status = htmlspecialchars($current_status, ENT_QUOTES, 'UTF-8');
                                        ?>
                                        <label for="status">Status</label>
                                        <select class="form-select" name="status" id="status" aria-label="Default select example">
                                            <option value="" disabled <?php echo $current_status == '' ? 'selected' : ''; ?>>
                                                Open this select menu
                                            </option>
                                            <option value="Active" <?php echo $current_status == 'Active' ? 'selected' : ''; ?>>Active</option>
                                            <option value="Repair" <?php echo $current_status == 'Repair' ? 'selected' : ''; ?>>Repair</option>
                                            <option value="Defective" <?php echo $current_status == 'Defective' ? 'selected' : ''; ?>>Defective</option>
                                            <option value="Dispose" <?php echo $current_status == 'Dispose' ? 'selected' : ''; ?>>Dispose</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <div class="form-group">
                                        <label for="price">Price per unit</label>
                                        <input type="text" class="form-control" id="price" name="price" />
                                    </div>
                                    <div class="form-group">
                                        <label for="supplier">Supplier</label>
                                        <input type="text" class="form-control" id="supplier" name="supplier" />
                                    </div>
                                    <div class="form-group">
                                        <label for="purchase">Date of Purchase</label>
                                        <input type="date" class="form-control" id="purchase" name="purchase" />
                                    </div>
                                    <div class="form-group">
                                        <label for="warranty">Warranty</label>
                                        <input type="date" class="form-control" id="warranty" name="warranty" />
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <h4 class="card-title mt-3"></h4>
                                <div class="row row-demo-grid">
                                    <div class="col-xl-12">
                                        <!-- <div class="card"> -->
                                        <!-- <div class="card"> -->
                                        <hr>
                                        <h5 class="card-title">Receiving Report</h5>
                                        <hr>
                                        <!-- </div> -->
                                        <!-- </div> -->
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Column 1 -->
                                <div class="col-md-6 col-lg-4">
                                    <div class="form-group">
                                        <label for="inv">Inv. No: <span class="text-muted">(Optional)</span></label>
                                        <input type="text" id="inv" name="inv_no" class="form-control" placeholder="Enter inventory number" />
                                    </div>
                                    <div class="form-group">
                                        <label for="po">P.O. No: <span class="text-muted">(Optional)</span></label>
                                        <input type="text" id="po" name="po_no" class="form-control" placeholder="Enter purchase order number" />
                                    </div>
                                </div>

                                <!-- Column 2 -->
                                <div class="col-md-6 col-lg-4">
                                    <div class="form-group">
                                        <label for="dr">D.R. No: <span class="text-muted">(Optional)</span></label>
                                        <input type="text" id="dr" name="dr_no" class="form-control" placeholder="Enter delivery receipt number" />
                                    </div>
                                    <div class="form-group">
                                        <label for="rf">R.F. No: <span class="text-muted">(Optional)</span></label>
                                        <input type="text" id="rf" name="rf_no" class="form-control" placeholder="Enter requisition form number" />
                                    </div>
                                </div>

                                <!-- Column 3 -->
                                <div class="col-md-6 col-lg-4">
                                    <div class="form-group">
                                        <label for="useful">Useful Life: <span class="text-muted">(Optional)</span></label>
                                        <input type="text" id="useful_life" name="useful_life" class="form-control" placeholder="Enter useful life (e.g., 5 years)" />
                                    </div>
                                </div>
                            </div>

                            <div class="card-action">
                                <button class="btn btn-primary" id="submitDeviceBtn">Submit</button>
                                <a href="its-inventory.php" class="btn btn-danger">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    jQuery(document).ready(function($) {
        $('#location').select2({
            placeholder: 'Select a location',
            allowClear: true
        });
    });

    jQuery(document).ready(function($) {
        $('#its_device').select2({
            placeholder: 'Select a Device',
            allowClear: true
        });
    });
</script>

<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>