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

<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.jqueryui.css">

<div class="container">
    <div class="page-inner">
        <div class="page-header position-relative">
            <h3 class="fw-bold mb-3">PC Set Build</h3>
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
                    <a href="#">PC Selection</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">PC Set List</a>
                </li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">PC Set Build</h4>
                        </div>
                    </div>

                    <div class="container-fluid">
                        <div class="row">
                            <!-- System Unit -->
                            <div class="col-6 col-md-6 col-lg-6 my-6">
                                <div class="card">
                                    <div class="card-body">
                                        <button class="btn btn-primary btn-sm btn btn-info w-100" type="button" data-bs-toggle="offcanvas"
                                            data-bs-target="#offcanvasSystemUnit" aria-controls="offcanvasSystemUnit">System Unit</button>
                                        <hr>
                                        <input type="text" id="selectedSystemUnit" class="form-control"
                                            placeholder="Selected System Unit goes here" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- Monitor -->
                            <div class="col-6 col-md-6 col-lg-6 my-6">
                                <div class="card">
                                    <div class="card-body">
                                        <button class="btn btn-primary btn-sm btn btn-success w-100" type="button" data-bs-toggle="offcanvas"
                                            data-bs-target="#offcanvasMonitor" aria-controls="offcanvasMonitor">Monitor</button>
                                        <hr>
                                        <input type="text" id="selectedMonitor" class="form-control"
                                            placeholder="Selected Monitor goes here" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- Keyboard -->
                            <div class="col-6 col-md-6 col-lg-6 my-6">
                                <div class="card">
                                    <div class="card-body">
                                        <button class="btn btn-primary btn-sm btn btn-primary w-100" type="button" data-bs-toggle="offcanvas"
                                            data-bs-target="#offcanvasKeyboard" aria-controls="offcanvasKeyboard">Keyboard</button>
                                        <hr>
                                        <input type="text" id="selectedKeyboard" class="form-control"
                                            placeholder="Selected Keyboard goes here" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- Mouse -->
                            <div class="col-6 col-md-6 col-lg-6 my-6">
                                <div class="card">
                                    <div class="card-body">
                                        <button class="btn btn-primary btn-sm btn btn-warning w-100" type="button" data-bs-toggle="offcanvas"
                                            data-bs-target="#offcanvasMouse" aria-controls="offcanvasMouse">Mouse</button>
                                        <hr>
                                        <input type="text" id="selectedMouse" class="form-control"
                                            placeholder="Selected Mouse goes here" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- AVR -->
                            <div class="col-6 col-md-6 col-lg-6 my-6">
                                <div class="card">
                                    <div class="card-body">
                                        <button class="btn btn-primary btn-sm btn btn-secondary w-100" type="button" data-bs-toggle="offcanvas"
                                            data-bs-target="#offcanvasAvr" aria-controls="offcanvasAvr">AVR</button>
                                        <hr>
                                        <input type="text" id="selectedAvr" class="form-control"
                                            placeholder="Selected AVR goes here" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Offcanvas elements -->
                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasSystemUnit" aria-labelledby="offcanvasSystemUnitLabel">
                        <div class="offcanvas-header bg-dark">
                            <h5 class="offcanvas-title" style="color: white">System Unit</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <div class="d-flex flex-wrap justify-content-start mx-2 my-2">
                                <?php
                                $query = "SELECT * FROM table_inventory WHERE its_device = 'System Unit' AND (inv_no IS NULL OR inv_no = '') AND (po_no IS NULL OR po_no = '') AND (dr_no IS NULL OR dr_no = '') AND (rf_no IS NULL OR rf_no = '') AND (useful_life IS NULL OR useful_life = '')";
                                $query_run = mysqli_query($conn, $query);

                                if (mysqli_num_rows($query_run) > 0) {
                                    foreach ($query_run as $device) {
                                        // Button for each system unit with device name and serial number
                                        echo "<button class='btn btn-outline-primary mx-2 my-2 device-item' data-target-input='selectedSystemUnit' data-id='" . htmlspecialchars($device['id'], ENT_QUOTES, 'UTF-8') . "' data-value='" . htmlspecialchars($device['its_device'], ENT_QUOTES, 'UTF-8') . "' data-serial='" . htmlspecialchars($device['serial'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($device['its_device'], ENT_QUOTES, 'UTF-8') . "<br>" . htmlspecialchars($device['serial'], ENT_QUOTES, 'UTF-8') . "</button>";
                                    }
                                } else {
                                    echo "<p>No System Units found.</p>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasMonitor" aria-labelledby="offcanvasMonitorLabel">
                        <div class="offcanvas-header bg-dark">
                            <h5 class="offcanvas-title" style="color: white">Monitor</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <div class="d-flex flex-wrap justify-content-start mx-2 my-2">
                                <?php
                                $query = "SELECT * FROM table_inventory WHERE its_device = 'Monitor' AND (inv_no IS NULL OR inv_no = '') AND (po_no IS NULL OR po_no = '') AND (dr_no IS NULL OR dr_no = '') AND (rf_no IS NULL OR rf_no = '') AND (useful_life IS NULL OR useful_life = '')";
                                $query_run = mysqli_query($conn, $query);

                                if (mysqli_num_rows($query_run) > 0) {
                                    foreach ($query_run as $device) {
                                        // Button for each monitor with device name and serial number
                                        echo "<button class='btn btn-outline-primary mx-2 my-2 device-item' data-target-input='selectedMonitor' data-id='" . htmlspecialchars($device['id'], ENT_QUOTES, 'UTF-8') . "' data-value='" . htmlspecialchars($device['its_device'], ENT_QUOTES, 'UTF-8') . "' data-serial='" . htmlspecialchars($device['serial'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($device['its_device'], ENT_QUOTES, 'UTF-8') . "<br>" . htmlspecialchars($device['serial'], ENT_QUOTES, 'UTF-8') . "</button>";
                                    }
                                } else {
                                    echo "<p>No Monitors found.</p>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasKeyboard" aria-labelledby="offcanvasKeyboardLabel">
                        <div class="offcanvas-header bg-dark">
                            <h5 class="offcanvas-title" style="color: white">Keyboard</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <div class="d-flex flex-wrap justify-content-start mx-2 my-2">
                                <?php
                                $query = "SELECT * FROM table_inventory WHERE its_device = 'Keyboard' AND (inv_no IS NULL OR inv_no = '') AND (po_no IS NULL OR po_no = '') AND (dr_no IS NULL OR dr_no = '') AND (rf_no IS NULL OR rf_no = '') AND (useful_life IS NULL OR useful_life = '')";
                                $query_run = mysqli_query($conn, $query);

                                if (mysqli_num_rows($query_run) > 0) {
                                    foreach ($query_run as $device) {
                                        // Button with device name and serial number
                                        echo "<button class='btn btn-outline-primary mx-2 my-2 device-item' data-target-input='selectedKeyboard' data-id='" . htmlspecialchars($device['id'], ENT_QUOTES, 'UTF-8') . "' data-value='" . htmlspecialchars($device['its_device'], ENT_QUOTES, 'UTF-8') . "' data-serial='" . htmlspecialchars($device['serial'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($device['its_device'], ENT_QUOTES, 'UTF-8') . "<br>" . htmlspecialchars($device['serial'], ENT_QUOTES, 'UTF-8') . "</button>";
                                    }
                                } else {
                                    echo "<p>No Keyboards found.</p>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasMouse" aria-labelledby="offcanvasMouseLabel">
                        <div class="offcanvas-header bg-dark">
                            <h5 class="offcanvas-title" style="color: white">Mouse</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <div class="d-flex flex-wrap justify-content-start">
                                <?php
                                $query = "SELECT * FROM table_inventory WHERE its_device = 'Mouse' AND (inv_no IS NULL OR inv_no = '') AND (po_no IS NULL OR po_no = '') AND (dr_no IS NULL OR dr_no = '') AND (rf_no IS NULL OR rf_no = '') AND (useful_life IS NULL OR useful_life = '')";
                                $query_run = mysqli_query($conn, $query);

                                if (mysqli_num_rows($query_run) > 0) {
                                    foreach ($query_run as $device) {
                                        echo "<button class='btn btn-outline-primary mx-2 my-2 device-item' data-target-input='selectedMouse' data-id='" . htmlspecialchars($device['id'], ENT_QUOTES, 'UTF-8') . "' data-value='" . htmlspecialchars($device['its_device'], ENT_QUOTES, 'UTF-8') . "' data-serial='" . htmlspecialchars($device['serial'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($device['its_device'], ENT_QUOTES, 'UTF-8') . "<br>" . htmlspecialchars($device['serial'], ENT_QUOTES, 'UTF-8') . "</button>";
                                    }
                                } else {
                                    echo "<p>No Mice found.</p>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAvr" aria-labelledby="offcanvasAvrLabel">
                        <div class="offcanvas-header bg-dark">
                            <h5 class="offcanvas-title" style="color: white">AVR</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <div class="d-flex flex-wrap justify-content-start mx-2 my-2">
                                <?php
                                $query = "SELECT * FROM table_inventory WHERE its_device = 'AVR' AND (inv_no IS NULL OR inv_no = '') AND (po_no IS NULL OR po_no = '') AND (dr_no IS NULL OR dr_no = '') AND (rf_no IS NULL OR rf_no = '') AND (useful_life IS NULL OR useful_life = '')";
                                $query_run = mysqli_query($conn, $query);

                                if (mysqli_num_rows($query_run) > 0) {
                                    foreach ($query_run as $device) {
                                        // Button with device name and serial number
                                        echo "<button class='btn btn-outline-primary mx-2 my-2 device-item' data-target-input='selectedAvr' data-id='" . htmlspecialchars($device['id'], ENT_QUOTES, 'UTF-8') . "' data-value='" . htmlspecialchars($device['its_device'], ENT_QUOTES, 'UTF-8') . "' data-serial='" . htmlspecialchars($device['serial'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($device['its_device'], ENT_QUOTES, 'UTF-8') . "<br>" . htmlspecialchars($device['serial'], ENT_QUOTES, 'UTF-8') . "</button>";
                                    }
                                } else {
                                    echo "<p>No AVRs found.</p>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Useful Life</h4>
                        </div>
                    </div>
                    <form id="selectedFormDevices">
                        <div class="form-group">
                            <label for="inv">Inv. No:</label>
                            <input type="text" id="inv" name="inv_no" class="form-control" placeholder="Enter inventory number" required />
                        </div>
                        <div class="form-group">
                            <label for="po">P.O. No:</label>
                            <input type="text" id="po" name="po_no" class="form-control" placeholder="Enter purchase order number" required />
                        </div>
                        <div class="form-group">
                            <label for="dr">D.R. No:</label>
                            <input type="text" id="dr" name="dr_no" class="form-control" placeholder="Enter delivery receipt number" required />
                        </div>
                        <div class="form-group">
                            <label for="rf">R.F. No:</label>
                            <input type="text" id="rf" name="rf_no" class="form-control" placeholder="Enter requisition form number" required />
                        </div>
                        <div class="form-group">
                            <label for="useful">Useful Life:</label>
                            <input type="date" id="useful" name="useful" class="form-control" placeholder="Enter useful life (e.g., 5 years)" required />
                        </div>
                        <div class="form-group">
                            <label for="pc_set_name">PC Set Name:</label>
                            <input type="text" id="pc_set_name" name="pc_set_name" class="form-control" placeholder="Enter PC set name" required />
                        </div>

                        <!-- Hidden fields to store device IDs -->
                        <input type="hidden" id="monitorId" name="monitor_id" />
                        <input type="hidden" id="systemunitId" name="system_unit_id" /> <!-- Ensure this exists -->
                        <input type="hidden" id="keyboardId" name="keyboard_id" />
                        <input type="hidden" id="mouseId" name="mouse_id" />
                        <input type="hidden" id="avrId" name="avr_id" />

                        <div class="card-action mt-3">
                            <a href="its-inventory.php" class="btn btn-danger">Cancel</a>
                            <button type="button" class="btn btn-primary" id="UpdatePcBuild" data-identifier="updateDevices">Update</button>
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