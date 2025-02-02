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
            <h3 class="fw-bold mb-3">View Table</h3>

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
                    <a href="#">View List</a>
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
                            <h4 class="card-title">View Inventory</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php
                        if (isset($_GET['id'])) {
                            $device_id = $_GET['id'];
                            // Now fetch the data from the database using the device ID
                            $query = "SELECT * FROM table_inventory WHERE id = ?";
                            $stmt = $conn->prepare($query);
                            $stmt->bind_param('i', $device_id);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0) {
                                $device = $result->fetch_assoc();
                        ?>

                                <div class="row">
                                    <div class="col-md-6 col-lg-4">
                                        <label class="mb-1"><b>Device</b></label>
                                        <div class="form-group">
                                            <label for="brand">Selected Device</label>
                                            <input type="text" value="<?php echo $device['its_device'] ?>" class="form-control" readonly />
                                        </div>

                                        <div class="form-group">
                                            <label for="brand">Brand</label>
                                            <input type="text" value="<?php echo $device['brand'] ?>" class="form-control" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label for="model">Model</label>
                                            <input type="text" value="<?php echo $device['model'] ?>" class="form-control" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label for="serial">Serial Number</label>
                                            <input type="text" value="<?php echo $device['serial'] ?>" class="form-control" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label for="mac">MAC Address</label>
                                            <input type="text" value="<?php echo $device['mac'] ?>" class="form-control" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label for="mac">Hostname</label>
                                            <input type="text" value="<?php echo $device['hostname'] ?>" class="form-control"
                                                readonly />
                                        </div>
                                        <div class="form-group">
                                            <label for="mac">Location</label>
                                            <input type="text" value="<?php echo $device['location'] ?>" class="form-control"
                                                readonly />
                                        </div>

                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <label class="mb-1"><b>Device Details</b></label>
                                        <div class="form-group">
                                            <label for="os">Operating System</label>
                                            <input type="text" value="<?php echo $device['os'] ?>" class="form-control" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label for="product">Product Key (OS)</label>
                                            <input type="text" value="<?php echo $device['product'] ?>" class="form-control" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label for="product">Status</label>
                                            <input type="text" value="<?php echo $device['status'] ?>" class="form-control" readonly />
                                        </div>

                                        <div class="form-group">
                                            <label for="processor">Processor</label>
                                            <input type="text" value="<?php echo $device['processor'] ?>" class="form-control" readonly />
                                        </div>

                                        <div class="form-group">
                                            <label for="processor">Remarks</label>
                                            <textarea value="<?php echo $device['remarks'] ?>" class="form-control" readonly></textarea>
                                        </div>

                                        <label for="size1">Ram</label>
                                        <div class="input-group mb-3">
                                            <label class="input-group-text" for="storage1">Type</label>
                                            <input type="text" value="<?php echo $device['ram_type'] ?>" class="form-control" readonly />
                                            <label class="input-group-text" for="size1">Size</label>
                                            <input type="text" value="<?php echo $device['ram_size'] ?>" class="form-control" readonly />
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <label for="size1">Storage 1</label>
                                        <div class="input-group mb-3">
                                            <label class="input-group-text" for="storage1">Type</label>
                                            <input type="text" value="<?php echo $device['storage1'] ?>" class="form-control" readonly />
                                            <label class="input-group-text" for="size1">Size</label>
                                            <input type="text" value="<?php echo $device['size1'] ?>" class="form-control" readonly />
                                            <!-- STORAGE -->
                                            <label class="input-group-text" for="storage_units1">Units</label>
                                            <input type="text" value="<?php echo $device['storage_units1'] ?>" class="form-control" readonly />
                                        </div>

                                        <label for="size2">Storage 2</label>
                                        <div class="input-group mb-3">
                                            <label class="input-group-text" for="storage2">Type</label>
                                            <input type="text" value="<?php echo $device['storage2'] ?>" class="form-control" readonly />
                                            <label class="input-group-text" for="size2">Size</label>
                                            <input type="text" value="<?php echo $device['size2'] ?>" class="form-control" readonly />

                                            <!-- STORAGE -->
                                            <label class="input-group-text" for="storage_units2">Units</label>
                                            <input type="text" value="<?php echo $device['storage_units2'] ?>" class="form-control" readonly />
                                        </div>

                                        <div class="form-group">
                                            <label for="price">Price per unit</label>
                                            <input type="text" class="form-control" value="<?php echo $device['price'] ?>" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label for="supplier">Supplier</label>
                                            <input type="text" class="form-control" value="<?php echo $device['supplier'] ?>" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label for="purchase">Date of Purchase</label>
                                            <input type="date" class="form-control" value="<?php echo $device['purchase'] ?>" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label for="warranty">Warranty</label>
                                            <input type="date" class="form-control" value="<?php echo $device['warranty'] ?>" readonly />
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <h4 class="card-title mt-3"></h4>
                                    <div class="row row-demo-grid">
                                        <div class="col-xl-12">
                                            <!-- <div class="card"> -->
                                                <hr>
                                                <h5 class="card-title">Receiving Report</h5>
                                                <hr>
                                            <!-- </div> -->
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label for="inv">Inv. No: <span class="text-muted">(Optional)</span></label>
                                            <input type="text" value="<?php echo $device['inv_no'] ?>" class="form-control" placeholder="Enter inventory number" readonly />
                                        </div>

                                        <div class="form-group">
                                            <label for="inv">P.O. No: <span class="text-muted">(Optional)</span></label>
                                            <input type="text" value="<?php echo $device['po_no'] ?>" class="form-control" placeholder="Enter inventory number" readonly />
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label for="dr">D.R. No: <span class="text-muted">(Optional)</span></label>
                                            <input type="text" value="<?php echo $device['dr_no'] ?>" class="form-control" placeholder="Enter delivery receipt number" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label for="rf">R.F. No: <span class="text-muted">(Optional)</span></label>
                                            <input type="text" value="<?php echo $device['rf_no'] ?>" class="form-control" placeholder="Enter requisition form number" readonly />
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label for="useful">Useful Life: <span class="text-muted">(Optional)</span></label>
                                            <input type="text" value="<?php echo $device['useful_life'] ?>" class="form-control" placeholder="Enter useful life (e.g., 5 years)" readonly />
                                        </div>
                                    </div>
                                </div>
                                </form>

                        <?php
                            } else {
                                echo "Device not found.";
                            }
                        }
                        ?>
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