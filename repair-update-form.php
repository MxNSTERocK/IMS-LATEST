<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<!-- swal.fire || toast notification -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<?php
require 'database.php'; // Include your database connection

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = "SELECT * FROM table_inventory WHERE id = '$id'";
    $query_run = mysqli_query($conn, $query);

    if (mysqli_num_rows($query_run) > 0) {
        $device = mysqli_fetch_assoc($query_run);
        // Continue with the form
    } else {
        echo 'No record found.';
        exit();
    }
} else {
    echo 'No device selected.';
    exit();
}
?>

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
                    <a href="#">ITS Forms</a>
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
                        <form id="updateDeviceForm">
                            <input type="hidden" name="id" value="<?= $device['id'] ?>" />
                            <div class="row">
                                <div class="col-md-6 col-lg-4">
                                    <label class="mb-1"><b>Device</b></label>
                                    <div class="form-group">
                                        <?php
                                        $query = 'SELECT device_selection FROM table_inventory ORDER BY id ASC LIMIT 1';
                                        $query_run = mysqli_query($conn, $query);
                                        $device_selection = mysqli_fetch_assoc($query_run)['device_selection'] ?? '';
                                        ?>
                                        <label for="device_selection">Device Selection</label>
                                        <select class="form-select" name="device_selection" id="device_selection"
                                            aria-label="Default select example">
                                            <option value="" disabled
                                                <?php echo $device_selection == '' ? 'selected' : ''; ?>>Open this
                                                select menu
                                            </option>
                                            <option value="Yes"
                                                <?php echo $device_selection == 'Yes' ? 'selected' : ''; ?>>Yes</option>
                                            <option value="No"
                                                <?php echo $device_selection == 'No' ? 'selected' : ''; ?>>No</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <?php
                                        $query = "SELECT * FROM table_devices";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                        ?>
                                            <label for="its_device">Device Type</label>
                                            <select class="form-select" name="its_device" id="its_device" required
                                                aria-label="Default select example">
                                                <option value="" disabled selected>Select a device type</option>
                                                <?php
                                                while ($row = mysqli_fetch_assoc($query_run)) {
                                                    $selected = (isset($device['its_device']) && $row['device_name'] == $device['its_device']) ? 'selected' : '';
                                                ?>
                                                    <option value="<?= htmlspecialchars($row['device_name']) ?>" <?= $selected ?>>
                                                        <?= htmlspecialchars($row['device_name']) ?></option>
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
                                        <input type="text" id="brand" name="brand" value="<?= $device['brand'] ?>"
                                            class="form-control" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="model">Model</label>
                                        <input type="text" id="model" name="model" value="<?= $device['model'] ?>"
                                            class="form-control" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="serial">Serial Number</label>
                                        <input type="text" id="serial" name="serial" value="<?= $device['serial'] ?>"
                                            class="form-control" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="mac">MAC Address</label>
                                        <input type="text" id="mac" name="mac" value="<?= $device['mac'] ?>"
                                            class="form-control" required />
                                    </div>

                                    <?php
                                    // Get the `id` from the URL
                                    if (isset($_GET['id'])) {
                                        $edit_id = $_GET['id'];

                                        // Fetch the data of the record to be edited
                                        $query = "SELECT * FROM table_inventory WHERE id = $edit_id";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            $stats = mysqli_fetch_assoc($query_run); // Data for the specific record
                                        } else {
                                            echo 'Record not found';
                                            exit;
                                        }
                                    } else {
                                        echo 'No ID provided';
                                        exit;
                                    }

                                    ?>
                                    <!-- Your HTML Form -->
                                    <div class="form-group">
                                        <label for="location">Location</label>
                                        <select class="form-select" name="location" id="location"
                                            aria-label="Default select example" required>
                                            <option value="" disabled>Select a location</option>

                                            <?php
                                            $location_query = 'SELECT * FROM table_inventory';
                                            $location_query_run = mysqli_query($conn, $location_query);

                                            if (mysqli_num_rows($location_query_run) > 0) {
                                                while ($location = mysqli_fetch_assoc($location_query_run)) {
                                                    $location_name = $location['location'];

                                                    $selected = isset($stats['location']) && $location_name == $stats['location'] ? 'selected' : '';

                                                    echo "<option value=\"" . htmlspecialchars($location_name) . "\" $selected>" . htmlspecialchars($location_name) . '</option>';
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
                                        <label for="os">Operating System</label>
                                        <input type="text" id="os" name="os" value="<?= $device['os'] ?>"
                                            class="form-control" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="product">Product Key (OS)</label>
                                        <input type="text" id="product" name="product" value="<?= $device['product'] ?>"
                                            class="form-control" required />
                                    </div>

                                    <div class="form-group">
                                        <?php
                                        $query = 'SELECT status FROM table_inventory ORDER BY id ASC LIMIT 1';
                                        $query_run = mysqli_query($conn, $query);
                                        if (!$query_run) {
                                            die('Query failed: ' . mysqli_error($conn));
                                        }
                                        $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';
                                        var_dump($current_status);
                                        ?>
                                        <label for="status">Status</label>
                                        <select class="form-select" name="status" id="status"
                                            aria-label="Default select example">
                                            <option value="" disabled
                                                <?php echo $current_status == '' ? 'selected' : ''; ?>>Open this select
                                                menu
                                            </option>
                                            <option value="Active"
                                                <?php echo $current_status == 'Active' ? 'selected' : ''; ?>>Active
                                            </option>
                                            <option value="Repair"
                                                <?php echo $current_status == 'Repair' ? 'selected' : ''; ?>>Repair
                                            </option>
                                            <option value="Defective"
                                                <?php echo $current_status == 'Defective' ? 'selected' : ''; ?>>
                                                Defective</option>
                                            <option value="Dispose"
                                                <?php echo $current_status == 'Dispose' ? 'selected' : ''; ?>>Dispose
                                            </option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="remarks">Device Remarks</label>
                                        <input type="text" id="remarks" name="remarks" value="<?= $device['remarks'] ?>"
                                            class="form-control" />
                                    </div>
                                    <div class="form-group">
                                        <label for="processor">Processor</label>
                                        <input type="text" id="processor" name="processor"
                                            value="<?= $device['processor'] ?>" class="form-control" />
                                    </div>
                                    <div class="form-group">
                                        <label for="keyboard">Keyboard Brand</label>
                                        <input type="text" id="keyboard" name="keyboard"
                                            value="<?= $device['keyboard'] ?>" class="form-control" />
                                    </div>
                                    <div class="form-group">
                                        <label for="mouse">Mouse Brand</label>
                                        <input type="text" id="mouse" name="mouse" value="<?= $device['mouse'] ?>"
                                            class="form-control" />
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4">
                                    <label for="size1">Storage 1</label>
                                    <div class="input-group mb-3">
                                        <label class="input-group-text" for="storage1">Type</label>
                                        <select class="form-select" id="storage1" name="storage1">
                                            <option value="" disabled <?= empty($device['storage1']) ? 'selected' : '' ?>>
                                                Choose...</option>
                                            <option value="HDD"
                                                <?= isset($device['storage1']) && $device['storage1'] === 'HDD' ? 'selected' : '' ?>>
                                                HDD</option>
                                            <option value="SSD"
                                                <?= isset($device['storage1']) && $device['storage1'] === 'SSD' ? 'selected' : '' ?>>
                                                SSD</option>
                                        </select>
                                        <label class="input-group-text" for="size1">Size</label>
                                        <input type="text" id="size1" name="size1"
                                            value="<?= isset($device['size1']) ? htmlspecialchars($device['size1']) : '' ?>"
                                            class="form-control" />
                                    </div>

                                    <label for="storage2">Storage 2</label>
                                    <div class="input-group mb-3">
                                        <label class="input-group-text" for="storage2">Type</label>
                                        <select class="form-select" id="storage2" name="storage2">
                                            <option value="" disabled <?= empty($device['storage2']) ? 'selected' : '' ?>>
                                                Choose...</option>
                                            <option value="HDD"
                                                <?= isset($device['storage2']) && $device['storage2'] === 'HDD' ? 'selected' : '' ?>>
                                                HDD</option>
                                            <option value="SSD"
                                                <?= isset($device['storage2']) && $device['storage2'] === 'SSD' ? 'selected' : '' ?>>
                                                SSD</option>
                                        </select>
                                        <label class="input-group-text" for="size2">Size</label>
                                        <input type="text" id="size2" name="size2"
                                            value="<?= isset($device['size2']) ? htmlspecialchars($device['size2']) : '' ?>"
                                            class="form-control" />
                                    </div>


                                    <div class="form-group">
                                        <label for="monitor_brand1">Monitor 1 Brand</label>
                                        <input type="text" class="form-control" id="monitor_brand1"
                                            value="<?= $device['monitor_brand1'] ?>" name="monitor_brand1" />
                                    </div>
                                    <div class="form-group">
                                        <label for="monitor_serial1">Monitor 1 Serial No.</label>
                                        <input type="text" class="form-control" id="monitor_serial1"
                                            value="<?= $device['monitor_serial1'] ?>" name="monitor_serial1" />
                                    </div>
                                    <div class="form-group">
                                        <label for="monitor_brand2">Monitor 2 Brand</label>
                                        <input type="text" class="form-control" id="monitor_brand2"
                                            value="<?= $device['monitor_brand2'] ?>" name="monitor_brand2" />
                                    </div>
                                    <div class="form-group">
                                        <label for="monitor_serial2">Monitor 2 Serial No.</label>
                                        <input type="text" class="form-control" id="monitor_serial2"
                                            value="<?= $device['monitor_serial2'] ?>" name="monitor_serial2" />
                                    </div>
                                    <div class="form-group">
                                        <label for="price">Price per unit</label>
                                        <input type="text" class="form-control" id="price" name="price"
                                            value="<?= $device['price'] ?>" />
                                    </div>
                                    <div class="form-group">
                                        <label for="supplier">Supplier</label>
                                        <input type="text" class="form-control" id="supplier" name="supplier"
                                            value="<?= $device['supplier'] ?>" />
                                    </div>
                                    <div class="form-group">
                                        <label for="purchase">Date of Purchase</label>
                                        <input type="date" class="form-control" id="purchase" name="purchase"
                                            value="<?= $device['purchase'] ?>" />
                                    </div>
                                    <div class="form-group">
                                        <label for="warranty">Warranty</label>
                                        <input type="date" class="form-control" id="warranty" name="warranty"
                                            value="<?= $device['warranty'] ?>" />
                                    </div>
                                </div>
                            </div>
                            <div class="card-action">
                                <button type="submit" class="btn btn-primary" id="submitUpdateBtn">Submit</button>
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
    document.addEventListener("DOMContentLoaded", function() {
        const fields = document.querySelectorAll('input[type="text"]');
        fields.forEach(field => {
            if (!field.value.trim()) {
                field.disabled = true;
            }
        });
    });

    document.querySelector('form').addEventListener('submit', function() {
        const fields = document.querySelectorAll('input[disabled]');
        fields.forEach(field => {
            field.disabled = false;
        });
    });
</script>

<script>
    jQuery(document).ready(function($) {
        $('#location').select2({
            placeholder: 'Select a location',
            allowClear: true
        });
    });

    jQuery(document).ready(function($) {
        $('#its_device').select2({
            placeholder: 'Select a location',
            allowClear: true
        });
    });
</script>

<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>