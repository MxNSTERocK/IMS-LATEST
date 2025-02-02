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

<style>
    .hidden {
        display: none;
    }
</style>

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
                        <form id="addDeviceForm">
                            <div class="row">
                                <div class="col-md-6 col-lg-6">
                                    <label class="mb-1"><b>Device</b></label>
                                    <div class="form-group">
                                        <label for="device_selection">Desktop or Laptop</label>
                                        <select class="form-select" name="device_selection"
                                            aria-label="Default select example">
                                            <option value="" disabled selected>Open this select menu</option>
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <?php
                                        $query = "SELECT * FROM table_devices";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            ?>
                                            <label for="its_device">Device Type</label>
                                            <select class="form-select" name="its_device" id="its_device">
                                                <option value="" disabled selected>Select Device Type</option>
                                                <?php
                                                $device_query = "SELECT device_name FROM table_devices";
                                                $device_query_run = mysqli_query($conn, $device_query);
                                                if (mysqli_num_rows($device_query_run) > 0) {
                                                    while ($row = mysqli_fetch_assoc($device_query_run)) {
                                                        echo '<option value="' . htmlspecialchars($row['device_name']) . '">' . htmlspecialchars($row['device_name']) . '</option>';
                                                    }
                                                } else {
                                                    echo '<option disabled>No device types found</option>';
                                                }
                                                ?>
                                            </select>
                                            <?php
                                        } else {
                                            echo "No records found.";
                                        }
                                        ?>
                                    </div>

                                    <div class="deviceFields hidden" data-device="desktop">
                                        <div class="form-group">
                                            <label for="brand">Brand</label>
                                            <input type="text" id="brand" name="brand" class="form-control"  />
                                        </div>

                                        <div class="form-group">
                                            <label for="model">Model</label>
                                            <input type="text" id="model" name="model" class="form-control"  />
                                        </div>
                                        <div class="form-group">
                                            <label for="serial">Serial Number</label>
                                            <input type="text" id="serial" name="serial" class="form-control"
                                                 />
                                        </div>
                                        <div class="form-group">
                                            <label for="mac">MAC Address</label>
                                            <input type="text" id="mac" name="mac" class="form-control"  />
                                        </div>
                                        <div class="form-group">
                                            <label for="mac">Hostname</label>
                                            <input type="text" id="hostname" name="hostname" class="form-control"
                                                 />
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

                                        <div class="col-md-6 col-lg-12">
                                            <label class="mb-1"><b>Device Details</b></label>
                                            <div class="form-group">
                                                <label for="os">Operating System</label>
                                                <input type="text" id="os" name="os" class="form-control"  />
                                            </div>
                                            <div class="form-group">
                                                <label for="product">Product Key (OS)</label>
                                                <input type="text" id="product" name="product" class="form-control"
                                                     />
                                            </div>
                                            <div class="form-group">
                                                <?php
                                                $query = 'SELECT status FROM table_inventory ORDER BY id ASC LIMIT 1';
                                                $query_run = mysqli_query($conn, $query);
                                                $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';

                                                ?>
                                                <label for="status">Status</label>
                                                <select class="form-select" name="status" id="status"
                                                    aria-label="Default select example">
                                                    <option value="" disabled <?php echo $current_status == '' ? 'selected' : ''; ?>>
                                                        Open this select
                                                        menu
                                                    </option>
                                                    <option value="Active" <?php echo $current_status == 'Active' ? 'selected' : ''; ?>>
                                                        Active
                                                    </option>
                                                    <option value="Repair" <?php echo $current_status == 'Repair' ? 'selected' : ''; ?>>
                                                        Repair
                                                    </option>
                                                    <option value="Defective" <?php echo $current_status == 'Defective' ? 'selected' : ''; ?>>
                                                        Defective</option>
                                                    <option value="Dispose" <?php echo $current_status == 'Dispose' ? 'selected' : ''; ?>>
                                                        Dispose
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="remarks">Device Remarks</label>
                                                <input type="text" id="remarks" name="remarks" class="form-control" />
                                            </div>
                                            <div class="form-group">
                                                <label for="processor">Processor</label>
                                                <input type="text" id="processor" name="processor"
                                                    class="form-control" />
                                            </div>
                                            <div class="form-group">
                                                <label for="keyboard">Keyboard Brand</label>
                                                <input type="text" id="keyboard" name="keyboard" class="form-control" />
                                            </div>

                                            <div class="form-group">
                                                <label for="mouse">Mouse Brand</label>
                                                <input type="text" id="mouse" name="mouse" class="form-control" />
                                            </div>

                                            <label for="size1">Ram</label>
                                            <div class="input-group mb-3">
                                                <label class="input-group-text" for="storage1">Type</label>
                                                <select class="form-select" id="ram_type" name="ram_type">
                                                    <option selected>Choose...</option>
                                                    <option value="DDR3">DDR3</option>
                                                    <option value="DDR4">DDR4</option>
                                                </select>
                                                <label class="input-group-text" for="size1">Size</label>
                                                <input type="text" id="ram_size" name="ram_size" class="form-control" />
                                            </div>

                                            <div class="col-md-6 col-lg-12">
                                                <label for="size1">Storage 1</label>
                                                <div class="input-group mb-3">
                                                    <label class="input-group-text" for="storage1">Type</label>
                                                    <select class="form-select" id="storage1" name="storage1">
                                                        <option selected>Choose...</option>
                                                        <option value="HDD">HDD</option>
                                                        <option value="SSD">SSD</option>
                                                    </select>
                                                    <label class="input-group-text" for="size1">Size</label>
                                                    <input type="text" id="size1" name="size1" class="form-control" />
                                                </div>

                                                <label for="size2">Storage 2</label>
                                                <div class="input-group mb-3">
                                                    <label class="input-group-text" for="storage2">Type</label>
                                                    <select class="form-select" id="storage2" name="storage2">
                                                        <option selected>Choose...</option>
                                                        <option value="HDD">HDD</option>
                                                        <option value="SSD">SSD</option>
                                                    </select>
                                                    <label class="input-group-text" for="size2">Size</label>
                                                    <input type="text" id="size2" name="size2" class="form-control" />
                                                </div>

                                                <div class="form-group">
                                                    <label for="monitor_brand1">Monitor 1 Brand</label>
                                                    <input type="text" class="form-control" id="monitor_brand1"
                                                        name="monitor_brand1" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="monitor_serial1">Monitor 1 Serial No.</label>
                                                    <input type="text" class="form-control" id="monitor_serial1"
                                                        name="monitor_serial1" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="monitor_brand2">Monitor 2 Brand</label>
                                                    <input type="text" class="form-control" id="monitor_brand2"
                                                        name="monitor_brand2" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="monitor_serial2">Monitor 2 Serial No.</label>
                                                    <input type="text" class="form-control" id="monitor_serial2"
                                                        name="monitor_serial2" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="price">Price per unit</label>
                                                    <input type="text" class="form-control" id="price" name="price" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="supplier">Supplier</label>
                                                    <input type="text" class="form-control" id="supplier"
                                                        name="supplier" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="purchase">Date of Purchase</label>
                                                    <input type="date" class="form-control" id="purchase"
                                                        name="purchase" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="warranty">Warranty</label>
                                                    <input type="date" class="form-control" id="warranty"
                                                        name="warranty" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="deviceFields hidden" data-device="laptop">
                                        <div class="form-group">
                                            <label for="brand">Brand</label>
                                            <input type="text" id="brand" name="brand" class="form-control" />
                                        </div>

                                        <div class="form-group">
                                            <label for="model">Model</label>
                                            <input type="text" id="model" name="model" class="form-control" />
                                        </div>
                                        <div class="form-group">
                                            <label for="serial">Serial Number</label>
                                            <input type="text" id="serial" name="serial" class="form-control" />
                                        </div>
                                        <div class="form-group">
                                            <label for="mac">MAC Address</label>
                                            <input type="text" id="mac" name="mac" class="form-control"  />
                                        </div>
                                        <div class="form-group">
                                            <label for="mac">Hostname</label>
                                            <input type="text" id="hostname" name="hostname" class="form-control" />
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

                                        <div class="col-md-6 col-lg-12">
                                            <label class="mb-1"><b>Device Details</b></label>
                                            <div class="form-group">
                                                <label for="os">Operating System</label>
                                                <input type="text" id="os" name="os" class="form-control" />
                                            </div>
                                            <div class="form-group">
                                                <label for="product">Product Key (OS)</label>
                                                <input type="text" id="product" name="product" class="form-control" />
                                            </div>
                                            <div class="form-group">
                                                <?php
                                                $query = 'SELECT status FROM table_inventory ORDER BY id ASC LIMIT 1';
                                                $query_run = mysqli_query($conn, $query);
                                                $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';

                                                ?>
                                                <label for="status">Status</label>
                                                <select class="form-select" name="status" id="status"
                                                    aria-label="Default select example">
                                                    <option value="" disabled <?php echo $current_status == '' ? 'selected' : ''; ?>>
                                                        Open this select
                                                        menu
                                                    </option>
                                                    <option value="Active" <?php echo $current_status == 'Active' ? 'selected' : ''; ?>>
                                                        Active
                                                    </option>
                                                    <option value="Repair" <?php echo $current_status == 'Repair' ? 'selected' : ''; ?>>
                                                        Repair
                                                    </option>
                                                    <option value="Defective" <?php echo $current_status == 'Defective' ? 'selected' : ''; ?>>
                                                        Defective</option>
                                                    <option value="Dispose" <?php echo $current_status == 'Dispose' ? 'selected' : ''; ?>>
                                                        Dispose
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="remarks">Device Remarks</label>
                                                <input type="text" id="remarks" name="remarks" class="form-control" />
                                            </div>
                                            <div class="form-group">
                                                <label for="processor">Processor</label>
                                                <input type="text" id="processor" name="processor"
                                                    class="form-control" />
                                            </div>
                                            <label for="size1">Ram</label>
                                            <div class="input-group mb-3">
                                                <label class="input-group-text" for="storage1">Type</label>
                                                <select class="form-select" id="ram_type" name="ram_type">
                                                    <option selected>Choose...</option>
                                                    <option value="DDR3">DDR3</option>
                                                    <option value="DDR4">DDR4</option>
                                                </select>
                                                <label class="input-group-text" for="size1">Size</label>
                                                <input type="text" id="ram_size" name="ram_size" class="form-control" />
                                            </div>


                                            <div class="col-md-6 col-lg-12">
                                                <label for="size1">Storage 1</label>
                                                <div class="input-group mb-3">
                                                    <label class="input-group-text" for="storage1">Type</label>
                                                    <select class="form-select" id="storage1" name="storage1">
                                                        <option selected>Choose...</option>
                                                        <option value="HDD">HDD</option>
                                                        <option value="SSD">SSD</option>
                                                    </select>
                                                    <label class="input-group-text" for="size1">Size</label>
                                                    <input type="text" id="size1" name="size1" class="form-control" />
                                                </div>

                                                <label for="size2">Storage 2</label>
                                                <div class="input-group mb-3">
                                                    <label class="input-group-text" for="storage2">Type</label>
                                                    <select class="form-select" id="storage2" name="storage2">
                                                        <option selected>Choose...</option>
                                                        <option value="HDD">HDD</option>
                                                        <option value="SSD">SSD</option>
                                                    </select>
                                                    <label class="input-group-text" for="size2">Size</label>
                                                    <input type="text" id="size2" name="size2" class="form-control" />
                                                </div>

                                                <div class="form-group">
                                                    <label for="price">Price per unit</label>
                                                    <input type="text" class="form-control" id="price" name="price" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="supplier">Supplier</label>
                                                    <input type="text" class="form-control" id="supplier"
                                                        name="supplier" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="purchase">Date of Purchase</label>
                                                    <input type="date" class="form-control" id="purchase"
                                                        name="purchase" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="warranty">Warranty</label>
                                                    <input type="date" class="form-control" id="warranty"
                                                        name="warranty" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="deviceFields hidden" data-device="tablet">
                                        <div class="form-group">
                                            <label for="brand">Brand</label>
                                            <input type="text" id="brand" name="brand" class="form-control" />
                                        </div>

                                        <div class="form-group">
                                            <label for="model">Model</label>
                                            <input type="text" id="model" name="model" class="form-control"  />
                                        </div>
                                        <div class="form-group">
                                            <label for="serial">Serial Number</label>
                                            <input type="text" id="serial" name="serial" class="form-control"
                                                 />
                                        </div>
                                        <div class="form-group">
                                            <label for="mac">MAC Address</label>
                                            <input type="text" id="mac" name="mac" class="form-control"  />
                                        </div>
                                        <div class="form-group">
                                            <label for="mac">Hostname</label>
                                            <input type="text" id="hostname" name="hostname" class="form-control"
                                                 />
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

                                        <div class="col-md-6 col-lg-12">
                                            <label class="mb-1"><b>Device Details</b></label>
                                            <div class="form-group">
                                                <label for="os">Operating System</label>
                                                <input type="text" id="os" name="os" class="form-control" />
                                            </div>
                                            <div class="form-group">
                                                <?php
                                                $query = 'SELECT status FROM table_inventory ORDER BY id ASC LIMIT 1';
                                                $query_run = mysqli_query($conn, $query);
                                                $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';

                                                ?>
                                                <label for="status">Status</label>
                                                <select class="form-select" name="status" id="status"
                                                    aria-label="Default select example">
                                                    <option value="" disabled <?php echo $current_status == '' ? 'selected' : ''; ?>>
                                                        Open this select
                                                        menu
                                                    </option>
                                                    <option value="Active" <?php echo $current_status == 'Active' ? 'selected' : ''; ?>>
                                                        Active
                                                    </option>
                                                    <option value="Repair" <?php echo $current_status == 'Repair' ? 'selected' : ''; ?>>
                                                        Repair
                                                    </option>
                                                    <option value="Defective" <?php echo $current_status == 'Defective' ? 'selected' : ''; ?>>
                                                        Defective</option>
                                                    <option value="Dispose" <?php echo $current_status == 'Dispose' ? 'selected' : ''; ?>>
                                                        Dispose
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="remarks">Device Remarks</label>
                                                <input type="text" id="remarks" name="remarks" class="form-control" />
                                            </div>
                                            <label for="size1">Ram</label>
                                            <div class="input-group mb-3">
                                                <label class="input-group-text" for="storage1">Type</label>
                                                <select class="form-select" id="ram_type" name="ram_type">
                                                    <option selected>Choose...</option>
                                                    <option value="DDR3">DDR3</option>
                                                    <option value="DDR4">DDR4</option>
                                                </select>
                                                <label class="input-group-text" for="size1">Size</label>
                                                <input type="text" id="ram_size" name="ram_size" class="form-control" />
                                            </div>
                                            <div class="col-md-6 col-lg-12">
                                                <label for="size1">Storage 1</label>
                                                <div class="input-group mb-3">
                                                    <label class="input-group-text" for="storage1">Type</label>
                                                    <select class="form-select" id="storage1" name="storage1">
                                                        <option selected>Choose...</option>
                                                        <option value="HDD">HDD</option>
                                                        <option value="SSD">SSD</option>
                                                    </select>
                                                    <label class="input-group-text" for="size1">Size</label>
                                                    <input type="text" id="size1" name="size1" class="form-control" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="price">Price per unit</label>
                                                    <input type="text" class="form-control" id="price" name="price" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="supplier">Supplier</label>
                                                    <input type="text" class="form-control" id="supplier"
                                                        name="supplier" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="purchase">Date of Purchase</label>
                                                    <input type="date" class="form-control" id="purchase"
                                                        name="purchase" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="warranty">Warranty</label>
                                                    <input type="date" class="form-control" id="warranty"
                                                        name="warranty" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="deviceFields hidden" data-device="printer">
                                        <div class="form-group">
                                            <label for="brand">Brand</label>
                                            <input type="text" id="brand" name="brand" class="form-control" />
                                        </div>

                                        <div class="form-group">
                                            <label for="model">Model</label>
                                            <input type="text" id="model" name="model" class="form-control"  />
                                        </div>
                                        <div class="form-group">
                                            <label for="serial">Serial Number</label>
                                            <input type="text" id="serial" name="serial" class="form-control"
                                                 />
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

                                        <div class="col-md-6 col-lg-12">
                                            <label class="mb-1"><b>Device Details</b></label>
                                            <div class="form-group">
                                                <?php
                                                $query = 'SELECT status FROM table_inventory ORDER BY id ASC LIMIT 1';
                                                $query_run = mysqli_query($conn, $query);
                                                $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';

                                                ?>
                                                <label for="status">Status</label>
                                                <select class="form-select" name="status" id="status"
                                                    aria-label="Default select example">
                                                    <option value="" disabled <?php echo $current_status == '' ? 'selected' : ''; ?>>
                                                        Open this select
                                                        menu
                                                    </option>
                                                    <option value="Active" <?php echo $current_status == 'Active' ? 'selected' : ''; ?>>
                                                        Active
                                                    </option>
                                                    <option value="Repair" <?php echo $current_status == 'Repair' ? 'selected' : ''; ?>>
                                                        Repair
                                                    </option>
                                                    <option value="Defective" <?php echo $current_status == 'Defective' ? 'selected' : ''; ?>>
                                                        Defective</option>
                                                    <option value="Dispose" <?php echo $current_status == 'Dispose' ? 'selected' : ''; ?>>
                                                        Dispose
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="remarks">Device Remarks</label>
                                                <input type="text" id="remarks" name="remarks" class="form-control" />
                                            </div>

                                            <div class="col-md-6 col-lg-12">
                                                <div class="form-group">
                                                    <label for="price">Price per unit</label>
                                                    <input type="text" class="form-control" id="price" name="price" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="supplier">Supplier</label>
                                                    <input type="text" class="form-control" id="supplier"
                                                        name="supplier" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="purchase">Date of Purchase</label>
                                                    <input type="date" class="form-control" id="purchase"
                                                        name="purchase" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="warranty">Warranty</label>
                                                    <input type="date" class="form-control" id="warranty"
                                                        name="warranty" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="deviceFields hidden" data-device="projector">
                                        <div class="form-group">
                                            <label for="brand">Brand</label>
                                            <input type="text" id="brand" name="brand" class="form-control"  />
                                        </div>

                                        <div class="form-group">
                                            <label for="model">Model</label>
                                            <input type="text" id="model" name="model" class="form-control"  />
                                        </div>
                                        <div class="form-group">
                                            <label for="serial">Serial Number</label>
                                            <input type="text" id="serial" name="serial" class="form-control"
                                                 />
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

                                        <div class="col-md-6 col-lg-12">
                                            <label class="mb-1"><b>Device Details</b></label>
                                            <div class="form-group">
                                                <?php
                                                $query = 'SELECT status FROM table_inventory ORDER BY id ASC LIMIT 1';
                                                $query_run = mysqli_query($conn, $query);
                                                $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';

                                                ?>
                                                <label for="status">Status</label>
                                                <select class="form-select" name="status" id="status"
                                                    aria-label="Default select example">
                                                    <option value="" disabled <?php echo $current_status == '' ? 'selected' : ''; ?>>
                                                        Open this select
                                                        menu
                                                    </option>
                                                    <option value="Active" <?php echo $current_status == 'Active' ? 'selected' : ''; ?>>
                                                        Active
                                                    </option>
                                                    <option value="Repair" <?php echo $current_status == 'Repair' ? 'selected' : ''; ?>>
                                                        Repair
                                                    </option>
                                                    <option value="Defective" <?php echo $current_status == 'Defective' ? 'selected' : ''; ?>>
                                                        Defective</option>
                                                    <option value="Dispose" <?php echo $current_status == 'Dispose' ? 'selected' : ''; ?>>
                                                        Dispose
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="remarks">Device Remarks</label>
                                                <input type="text" id="remarks" name="remarks" class="form-control" />
                                            </div>

                                            <div class="col-md-6 col-lg-12">
                                                <div class="form-group">
                                                    <label for="price">Price per unit</label>
                                                    <input type="text" class="form-control" id="price" name="price" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="supplier">Supplier</label>
                                                    <input type="text" class="form-control" id="supplier"
                                                        name="supplier" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="purchase">Date of Purchase</label>
                                                    <input type="date" class="form-control" id="purchase"
                                                        name="purchase" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="warranty">Warranty</label>
                                                    <input type="date" class="form-control" id="warranty"
                                                        name="warranty" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="deviceFields hidden" data-device="etc">
                                        <div class="form-group">
                                            <label for="brand">Brand</label>
                                            <input type="text" id="brand" name="brand" class="form-control"  />
                                        </div>

                                        <div class="form-group">
                                            <label for="model">Model</label>
                                            <input type="text" id="model" name="model" class="form-control"  />
                                        </div>
                                        <div class="form-group">
                                            <label for="serial">Serial Number</label>
                                            <input type="text" id="serial" name="serial" class="form-control"
                                                 />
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

                                        <div class="col-md-6 col-lg-12">
                                            <label class="mb-1"><b>Device Details</b></label>
                                            <div class="form-group">
                                                <?php
                                                $query = 'SELECT status FROM table_inventory ORDER BY id ASC LIMIT 1';
                                                $query_run = mysqli_query($conn, $query);
                                                $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';

                                                ?>
                                                <label for="status">Status</label>
                                                <select class="form-select" name="status" id="status"
                                                    aria-label="Default select example">
                                                    <option value="" disabled <?php echo $current_status == '' ? 'selected' : ''; ?>>
                                                        Open this select
                                                        menu
                                                    </option>
                                                    <option value="Active" <?php echo $current_status == 'Active' ? 'selected' : ''; ?>>
                                                        Active
                                                    </option>
                                                    <option value="Repair" <?php echo $current_status == 'Repair' ? 'selected' : ''; ?>>
                                                        Repair
                                                    </option>
                                                    <option value="Defective" <?php echo $current_status == 'Defective' ? 'selected' : ''; ?>>
                                                        Defective</option>
                                                    <option value="Dispose" <?php echo $current_status == 'Dispose' ? 'selected' : ''; ?>>
                                                        Dispose
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="remarks">Device Remarks</label>
                                                <input type="text" id="remarks" name="remarks" class="form-control" />
                                            </div>

                                            <label for="size1">Ram</label>

                                            <div class="col-md-6 col-lg-12">
                                                <div class="form-group">
                                                    <label for="price">Price per unit</label>
                                                    <input type="text" class="form-control" id="price" name="price" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="supplier">Supplier</label>
                                                    <input type="text" class="form-control" id="supplier"
                                                        name="supplier" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="purchase">Date of Purchase</label>
                                                    <input type="date" class="form-control" id="purchase"
                                                        name="purchase" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="warranty">Warranty</label>
                                                    <input type="date" class="form-control" id="warranty"
                                                        name="warranty" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="deviceFields hidden" data-device="printer">
                                        <div class="form-group">
                                            <label for="brand">Brand</label>
                                            <input type="text" id="brand" name="brand" class="form-control"  />
                                        </div>

                                        <div class="form-group">
                                            <label for="model">Model</label>
                                            <input type="text" id="model" name="model" class="form-control"  />
                                        </div>
                                        <div class="form-group">
                                            <label for="serial">Serial Number</label>
                                            <input type="text" id="serial" name="serial" class="form-control"
                                                 />
                                        </div>
                                        <div class="form-group">
                                            <label for="mac">MAC Address</label>
                                            <input type="text" id="mac" name="mac" class="form-control"  />
                                        </div>
                                        <div class="form-group">
                                            <label for="mac">Hostname</label>
                                            <input type="text" id="hostname" name="hostname" class="form-control"
                                                 />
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

                                        <div class="col-md-6 col-lg-12">
                                            <label class="mb-1"><b>Device Details</b></label>
                                            <div class="form-group">
                                                <label for="os">Operating System</label>
                                                <input type="text" id="os" name="os" class="form-control"  />
                                            </div>
                                            <div class="form-group">
                                                <label for="product">Product Key (OS)</label>
                                                <input type="text" id="product" name="product" class="form-control"
                                                     />
                                            </div>
                                            <div class="form-group">
                                                <?php
                                                $query = 'SELECT status FROM table_inventory ORDER BY id ASC LIMIT 1';
                                                $query_run = mysqli_query($conn, $query);
                                                $current_status = mysqli_fetch_assoc($query_run)['status'] ?? '';

                                                ?>
                                                <label for="status">Status</label>
                                                <select class="form-select" name="status" id="status"
                                                    aria-label="Default select example">
                                                    <option value="" disabled <?php echo $current_status == '' ? 'selected' : ''; ?>>
                                                        Open this select
                                                        menu
                                                    </option>
                                                    <option value="Active" <?php echo $current_status == 'Active' ? 'selected' : ''; ?>>
                                                        Active
                                                    </option>
                                                    <option value="Repair" <?php echo $current_status == 'Repair' ? 'selected' : ''; ?>>
                                                        Repair
                                                    </option>
                                                    <option value="Defective" <?php echo $current_status == 'Defective' ? 'selected' : ''; ?>>
                                                        Defective</option>
                                                    <option value="Dispose" <?php echo $current_status == 'Dispose' ? 'selected' : ''; ?>>
                                                        Dispose
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="remarks">Device Remarks</label>
                                                <input type="text" id="remarks" name="remarks" class="form-control" />
                                            </div>
                                            <div class="form-group">
                                                <label for="processor">Processor</label>
                                                <input type="text" id="processor" name="processor"
                                                    class="form-control" />
                                            </div>
                                            <label for="size1">Ram</label>
                                            <div class="input-group mb-3">
                                                <label class="input-group-text" for="storage1">Type</label>
                                                <select class="form-select" id="ram_type" name="ram_type">
                                                    <option selected>Choose...</option>
                                                    <option value="DDR3">DDR3</option>
                                                    <option value="DDR4">DDR4</option>
                                                </select>
                                                <label class="input-group-text" for="size1">Size</label>
                                                <input type="text" id="ram_size" name="ram_size" class="form-control" />
                                            </div>

                                            <div class="col-md-6 col-lg-12">
                                                <label for="size1">Storage 1</label>
                                                <div class="input-group mb-3">
                                                    <label class="input-group-text" for="storage1">Type</label>
                                                    <select class="form-select" id="storage1" name="storage1">
                                                        <option selected>Choose...</option>
                                                        <option value="HDD">HDD</option>
                                                        <option value="SSD">SSD</option>
                                                    </select>
                                                    <label class="input-group-text" for="size1">Size</label>
                                                    <input type="text" id="size1" name="size1" class="form-control" />
                                                </div>

                                                <label for="size2">Storage 2</label>
                                                <div class="input-group mb-3">
                                                    <label class="input-group-text" for="storage2">Type</label>
                                                    <select class="form-select" id="storage2" name="storage2">
                                                        <option selected>Choose...</option>
                                                        <option value="HDD">HDD</option>
                                                        <option value="SSD">SSD</option>
                                                    </select>
                                                    <label class="input-group-text" for="size2">Size</label>
                                                    <input type="text" id="size2" name="size2" class="form-control" />
                                                </div>

                                                <div class="form-group">
                                                    <label for="price">Price per unit</label>
                                                    <input type="text" class="form-control" id="price" name="price" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="supplier">Supplier</label>
                                                    <input type="text" class="form-control" id="supplier"
                                                        name="supplier" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="purchase">Date of Purchase</label>
                                                    <input type="date" class="form-control" id="purchase"
                                                        name="purchase" />
                                                </div>
                                                <div class="form-group">
                                                    <label for="warranty">Warranty</label>
                                                    <input type="date" class="form-control" id="warranty"
                                                        name="warranty" />
                                                </div>
                                            </div>
                                        </div>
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


<!-- <script>
    document.getElementById('its_device').addEventListener('change', function () {
        const selectedDevice = this.value.toLowerCase();

        document.querySelectorAll('.deviceFields').forEach(field => {
            field.classList.add('hidden');
        });

        const selectedField = document.querySelector(`.deviceFields[data-device="${selectedDevice}"]`);
        if (selectedField) {
            selectedField.classList.remove('hidden');
        }
    });
</script> -->

<script>
    document.getElementById('its_device').addEventListener('change', function () {
        const selectedDevice = this.value.toLowerCase();

        // Hide all device fields
        document.querySelectorAll('.deviceFields').forEach(field => {
            field.classList.add('hidden');

            // Remove required attribute from hidden fields
            const inputs = field.querySelectorAll('input, select');
            inputs.forEach(input => {
                input.removeAttribute('required');
            });
        });

        // Show the selected device field if it exists
        const selectedField = document.querySelector(`.deviceFields[data-device="${selectedDevice}"]`);
        if (selectedField) {
            selectedField.classList.remove('hidden');

            // Add required attribute to visible fields
            const inputs = selectedField.querySelectorAll('input[required], select[required]');
            inputs.forEach(input => {
                input.setAttribute('required', 'required');
            });
        }

        // Enable/disable submit button based on selection
        const submitButton = document.getElementById('submitDeviceBtn');
        submitButton.disabled = !selectedDevice; // Disable if no device selected
    });

    document.querySelector('form').addEventListener('submit', function (e) {
        const visibleFields = document.querySelectorAll('.deviceFields:not(.hidden) input[required]');
        let valid = true;

        // Check if required visible fields are filled
        visibleFields.forEach(field => {
            if (!field.value) {
                valid = false;
                field.classList.add('is-invalid'); // Add invalid class for styling
                field.setCustomValidity("This field is required."); // Custom validation message
            } else {
                field.classList.remove('is-invalid');
                field.setCustomValidity(""); // Clear custom validation message
            }
        });

        if (!valid) {
            e.preventDefault(); // Prevent form submission
            alert('Please fill in all required fields.'); // Optional alert for the user
        }
    });
</script>


<!-- <script>
    jQuery(document).ready(function ($) {
        $('#location').select2({
            placeholder: 'Select a location',
            allowClear: true
        });
    });

    jQuery(document).ready(function ($) {
        $('#its_device').select2({
            placeholder: 'Select a Device',
            allowClear: true
        });
    });
</script> -->

<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>