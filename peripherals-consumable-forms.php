<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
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
                        <div class="card-title">Cable and Peripherals Form</div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <!-- <label class="mb-1"><b>Cable and Peripherals</b></label> -->
                                <div class="form-group">
                                    <label for="email2">Type</label>
                                    <select class="form-select" aria-label="Default select example">
                                        <option selected>Open this select menu</option>
                                        <option value="yes">Yes</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="Input">Item Name</label>
                                    <input type="text" id="name" name="name" class="form-control" />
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
                                        <option value="Active" <?php echo $current_status == 'Active' ? 'selected' : ''; ?>>Active
                                        </option>
                                        <option value="Repair" <?php echo $current_status == 'Repair' ? 'selected' : ''; ?>>Repair
                                        </option>
                                        <option value="Defective" <?php echo $current_status == 'Defective' ? 'selected' : ''; ?>>
                                            Defective</option>
                                        <option value="Dispose" <?php echo $current_status == 'Dispose' ? 'selected' : ''; ?>>Dispose
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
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
                                <div class="form-group">
                                    <label for="Input">Date Deployed</label>
                                    <input type="date" id="date_deployed" name="date_deployed" value="" class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-action ms-auto">
                        <button class="btn btn-primary">Submit</button>
                        <a href="peripherals-consumable.php" class="btn btn-danger">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>


<?php
include 'layouts/footer.php';
include 'layouts/script.php';
?>