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
            <h3 class="fw-bold mb-3">Inventory Table</h3>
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
                    <a href="#">Inventory Tables</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Device List</a>
                </li>
            </ul>

            <!-- Report Button aligned to the right -->
            <a href="set_list.php" class="position-absolute btn btn-primary" style="top: 0; right: 0;">
            <i class="fa fa-th-list"></i>  &nbsp; View Set
            </a>

        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Inventory Management</h4>
                            <ul class="nav nav-pills nav-secondary ms-auto" id="pills-tab" role="tablist">
                                <?php if ($user_role == 'admin' or $user_role == 'its custodian'): ?>
                                    <li class="nav-item ms-auto">
                                        <a href="its_pc_build.php" class="btn btn-success ms-auto m-1">Set</a>
                                    </li>
                                    <li class="nav-item ms-auto">
                                        <a href="its-forms.php" class="btn btn-primary ms-auto m-1">System Unit</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="its-forms-laptop.php" class="btn btn-primary ms-auto m-1">Laptop</i></a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="its-forms-other.php" class="btn btn-primary ms-auto m-1">Other</i></a>
                                    </li>
                                <?php endif; ?>
                                <?php if ($user_role == 'fts custodian' or $user_role == 'eao custodian' or $user_role == 'hrm custodian' or $user_role == 'nursing custodian' or $user_role == 'deans custodian'): ?>
                                    <li class="nav-item">
                                        <a href="its-forms-other.php" class="btn btn-primary ms-auto m-1">Add</i></a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>

                    <?php
                    // echo '<pre>';
                    // var_dump($_SESSION);
                    // echo '</pre>';
                    ?>

                    <div class="card-body">
                        <div class="table-responsive">
                            <?php if ($user_role == 'admin' or $user_role == 'its custodian'): ?>
                                <table id="its-inventory" class="cell-border">
                                    <thead>
                                        <tr>
                                            <th>DEVICE</th>
                                            <th>Brand</th>
                                            <th>Model</th>
                                            <th>Serial No.</th>
                                            <th>Status</th>
                                            <th>Location</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <th>Device</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial No.</th>
                                        <th>Status</th>
                                        <th>Location</th>
                                        <th>Action</th>
                                    </tfoot>

                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_inventory WHERE user_role = 'admin' OR user_role = 'its custodian'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $inv) {
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($inv['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td>
                                                        <div class="form-button-action">
                                                            <!-- Redirect to view_inventory.php with the device ID -->
                                                            <button type="button" class="btn btn-primary btn-sm"
                                                                onclick="window.location.href='view_inventory.php?id=<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8') ?>'">
                                                                <i class="fa fa-eye"></i>
                                                            </button>
                                                        </div>

                                                        <div class="form-button-action">
                                                            <button type="button" class="btn btn-success btn-sm"
                                                                data-id="<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8'); ?>" onclick="editDevice(this.dataset.id)">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>

                                </table>
                            <?php endif; ?>

                            <?php if ($user_role == 'fts custodian'): ?>
                                <table id="its-inventory" class="cell-border">
                                    <thead>
                                        <tr>
                                            <th>DEVICE</th>
                                            <th>Brand</th>
                                            <th>Model</th>
                                            <th>Serial No.</th>
                                            <th>Status</th>
                                            <th>Location</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <th>Device</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial No.</th>
                                        <th>Status</th>
                                        <th>Location</th>
                                        <th>Action</th>

                                    </tfoot>

                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_inventory WHERE user_role = 'fts custodian'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $inv) {
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($inv['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td>
                                                        <div class="form-button-action">
                                                            <button type="button" class="btn btn-primary btn-sm"
                                                                data-id="<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8'); ?>" onclick="historyDevice(this.dataset.id)">
                                                                <i class="fa fa-eye"></i>
                                                            </button>
                                                        </div>

                                                        <div class="form-button-action">
                                                            <button type="button" class="btn btn-success btn-sm"
                                                                data-id="<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8'); ?>" onclick="editDevice(this.dataset.id)">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>

                            <?php if ($user_role == 'eao custodian'): ?>
                                <table id="its-inventory" class="cell-border">
                                    <thead>
                                        <tr>
                                            <th>DEVICE</th>
                                            <th>Brand</th>
                                            <th>Model</th>
                                            <th>Serial No.</th>
                                            <th>Status</th>
                                            <th>Location</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <th>Device</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial No.</th>
                                        <th>Status</th>
                                        <th>Location</th>
                                        <th>Action</th>

                                    </tfoot>

                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_inventory WHERE user_role = 'eao custodian'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $inv) {
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($inv['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td>
                                                        <div class="form-button-action">
                                                            <button type="button" class="btn btn-primary btn-sm"
                                                                data-id="<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8'); ?>" onclick="historyDevice(this.dataset.id)">
                                                                <i class="fa fa-eye"></i>
                                                            </button>
                                                        </div>

                                                        <div class="form-button-action">
                                                            <button type="button" class="btn btn-success btn-sm"
                                                                data-id="<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8'); ?>" onclick="editDevice(this.dataset.id)">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>

                            <?php if ($user_role == 'hrm custodian'): ?>
                                <table id="its-inventory" class="cell-border">
                                    <thead>
                                        <tr>
                                            <th>DEVICE</th>
                                            <th>Brand</th>
                                            <th>Model</th>
                                            <th>Serial No.</th>
                                            <th>Status</th>
                                            <th>Location</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <th>Device</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial No.</th>
                                        <th>Status</th>
                                        <th>Location</th>
                                        <th>Action</th>

                                    </tfoot>

                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_inventory WHERE user_role = 'hrm custodian'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $inv) {
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($inv['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td>
                                                        <div class="form-button-action">
                                                            <button type="button" class="btn btn-primary btn-sm"
                                                                data-id="<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8'); ?>" onclick="historyDevice(this.dataset.id)">
                                                                <i class="fa fa-eye"></i>
                                                            </button>
                                                        </div>

                                                        <div class="form-button-action">
                                                            <button type="button" class="btn btn-success btn-sm"
                                                                data-id="<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8'); ?>" onclick="editDevice(this.dataset.id)">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>

                            <?php if ($user_role == 'nursing custodian'): ?>
                                <table id="its-inventory" class="cell-border">
                                    <thead>
                                        <tr>
                                            <th>DEVICE</th>
                                            <th>Brand</th>
                                            <th>Model</th>
                                            <th>Serial No.</th>
                                            <th>Status</th>
                                            <th>Location</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <th>Device</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial No.</th>
                                        <th>Status</th>
                                        <th>Location</th>
                                        <th>Action</th>

                                    </tfoot>

                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_inventory WHERE user_role = 'nursing custodian'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $inv) {
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($inv['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td>
                                                        <div class="form-button-action">
                                                            <button type="button" class="btn btn-primary btn-sm"
                                                                data-id="<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8'); ?>" onclick="historyDevice(this.dataset.id)">
                                                                <i class="fa fa-eye"></i>
                                                            </button>
                                                        </div>

                                                        <div class="form-button-action">
                                                            <button type="button" class="btn btn-success btn-sm"
                                                                data-id="<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8'); ?>" onclick="editDevice(this.dataset.id)">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>

                            <?php if ($user_role == 'deans custodian'): ?>
                                <table id="its-inventory" class="cell-border">
                                    <thead>
                                        <tr>
                                            <th>DEVICE</th>
                                            <th>Brand</th>
                                            <th>Model</th>
                                            <th>Serial No.</th>
                                            <th>Status</th>
                                            <th>Location</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <th>Device</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial No.</th>
                                        <th>Status</th>
                                        <th>Location</th>
                                        <th>Action</th>
                                    </tfoot>

                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_inventory WHERE user_role = 'deans custodian'";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $inv) {
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($inv['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td>
                                                        <div class="form-button-action">
                                                            <button type="button" class="btn btn-primary btn-sm"
                                                                data-id="<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8'); ?>" onclick="historyDevice(this.dataset.id)">
                                                                <i class="fa fa-eye"></i>
                                                            </button>
                                                        </div>

                                                        <div class="form-button-action">
                                                            <button type="button" class="btn btn-success btn-sm"
                                                                data-id="<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8'); ?>" onclick="editDevice(this.dataset.id)">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>

                            <?php if ($user_role == 'property custodian'): ?>
                                <table id="its-inventory" class="cell-border">
                                    <thead>
                                        <tr>
                                            <th>DEVICE</th>
                                            <th>Brand</th>
                                            <th>Model</th>
                                            <th>Serial No.</th>
                                            <th>Status</th>
                                            <th>Location</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <th>Device</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial No.</th>
                                        <th>Status</th>
                                        <th>Location</th>
                                    </tfoot>

                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM table_inventory";
                                        $query_run = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($query_run) > 0) {
                                            foreach ($query_run as $inv) {
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($inv['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars($inv['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function editDevice(deviceId) {
        console.log("Redirecting to form with ID: " + deviceId);
        window.location.href = `its-forms-update.php?id=${deviceId}`;
    }

    function historyDevice(deviceId) {
        console.log("Redirecting to form with ID: " + deviceId);
        window.location.href = `its_history.php?id=${deviceId}`;
    }
</script>

<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>