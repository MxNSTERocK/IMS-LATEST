<link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.dataTables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.dataTables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/select/3.0.0/css/select.dataTables.css">

<script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>

<script src="https://cdn.datatables.net/buttons/3.2.0/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.dataTables.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/select/3.0.0/js/dataTables.select.js"></script>
<script src="https://cdn.datatables.net/select/3.0.0/js/select.dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.colVis.min.js"></script>





        <div class="row">

            <!-- INVENTORY MANAGEMENT REPORT -->

            <?php if ($user_role !== 'property custodian'): ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="card-title">Inventory Management Report</div>
                                <button type="button" id="downloadButton" class="btn btn-primary" style="display: none;">Download</button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">

                                    <?php if ($user_role == 'admin' or $user_role == 'its custodian'): ?>
                                        <table id="inventoryTable" class="cell-border">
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

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- REQUEST MANAGEMENT REPORT -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="card-title">Request Management Report</div>
                                <button type="button" id="downloadButton" class="btn btn-primary" style="display: none;">Download</button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">

                                    <?php if ($user_role == 'admin' or $user_role == 'its custodian'): ?>
                                        <table id="requestTable" class="cell-border">
                                            <thead>
                                                <tr>
                                                    <th>Borrower's Email</th>
                                                    <th>Borrower's Name</th>
                                                    <th>Device name</th>
                                                    <th>Brand</th>
                                                    <th>Serial</th>
                                                    <th>Request Type</th>
                                                    <th>Borrow Date</th>
                                                    <th>Returned Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <th>Borrower's Email</th>
                                                <th>Borrower's Name</th>
                                                <th>Device name</th>
                                                <th>Brand</th>
                                                <th>Serial</th>
                                                <th>Request Type</th>
                                                <th>Borrow Date</th>
                                                <th>Returned Date</th>
                                                <th>Status</th>
                                            </tfoot>

                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_clearance WHERE user_role  = 'admin' OR user_role = 'its custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>

                                                            <?php
                                                            $backgroundColor = '';
                                                            $content = '';

                                                            if ($inv['gatepass'] === 'no') {
                                                                $backgroundColor = 'orange';
                                                                $content = 'Borrow';
                                                            } elseif (in_array($inv['gatepass'], ['app', 'dis', 'yes'])) {
                                                                $backgroundColor = 'yellow';
                                                                $content = 'Gatepass';
                                                            } else {
                                                                $content = htmlspecialchars($inv['gatepass'], ENT_QUOTES, 'UTF-8');
                                                            }
                                                            ?>
                                                            <td style="background-color: <?= htmlspecialchars($backgroundColor, ENT_QUOTES, 'UTF-8') ?>;">
                                                                <?= $content ?>
                                                            </td>

                                                            <td><?= htmlspecialchars($inv['borrow_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['returned_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>

                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    <?php endif; ?>

                                    <?php if ($user_role == 'fts custodian'): ?>
                                        <table id="requestTable" class="cell-border">
                                            <thead>
                                                <tr>
                                                    <th>Borrower's Email</th>
                                                    <th>Borrower's Name</th>
                                                    <th>Device name</th>
                                                    <th>Serial</th>
                                                    <th>Request Type</th>
                                                    <th>Borrow Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <th>Borrower's Email</th>
                                                <th>Borrower's Name</th>
                                                <th>Device name</th>
                                                <th>Serial</th>
                                                <th>Request Type</th>
                                                <th>Borrow Date</th>
                                                <th>Status</th>
                                            </tfoot>

                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_clearance WHERE user_role = 'fts custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>

                                                            <?php
                                                            $backgroundColor = '';
                                                            $content = '';

                                                            if ($inv['gatepass'] === 'no') {
                                                                $backgroundColor = 'orange';
                                                                $content = 'Borrow';
                                                            } elseif (in_array($inv['gatepass'], ['app', 'dis', 'yes'])) {
                                                                $backgroundColor = 'yellow';
                                                                $content = 'Gatepass';
                                                            } else {
                                                                $content = htmlspecialchars($inv['gatepass'], ENT_QUOTES, 'UTF-8');
                                                            }
                                                            ?>
                                                            <td style="background-color: <?= htmlspecialchars($backgroundColor, ENT_QUOTES, 'UTF-8') ?>;">
                                                                <?= $content ?>
                                                            </td>

                                                            <td><?= htmlspecialchars($inv['borrow_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>

                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    <?php endif; ?>

                                    <?php if ($user_role == 'eao custodian'): ?>
                                        <table id="requestTable" class="cell-border">
                                            <thead>
                                                <tr>
                                                    <th>Borrower's Email</th>
                                                    <th>Borrower's Name</th>
                                                    <th>Device name</th>
                                                    <th>Serial</th>
                                                    <th>Request Type</th>
                                                    <th>Borrow Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <th>Borrower's Email</th>
                                                <th>Borrower's Name</th>
                                                <th>Device name</th>
                                                <th>Serial</th>
                                                <th>Request Type</th>
                                                <th>Borrow Date</th>
                                                <th>Status</th>
                                            </tfoot>

                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_clearance WHERE user_role = 'eao custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>

                                                            <?php
                                                            $backgroundColor = '';
                                                            $content = '';

                                                            if ($inv['gatepass'] === 'no') {
                                                                $backgroundColor = 'orange';
                                                                $content = 'Borrow';
                                                            } elseif (in_array($inv['gatepass'], ['app', 'dis', 'yes'])) {
                                                                $backgroundColor = 'yellow';
                                                                $content = 'Gatepass';
                                                            } else {
                                                                $content = htmlspecialchars($inv['gatepass'], ENT_QUOTES, 'UTF-8');
                                                            }
                                                            ?>
                                                            <td style="background-color: <?= htmlspecialchars($backgroundColor, ENT_QUOTES, 'UTF-8') ?>;">
                                                                <?= $content ?>
                                                            </td>

                                                            <td><?= htmlspecialchars($inv['borrow_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>

                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    <?php endif; ?>

                                    <?php if ($user_role == 'hrm custodian'): ?>
                                        <table id="requestTable" class="cell-border">
                                            <thead>
                                                <tr>
                                                    <th>Borrower's Email</th>
                                                    <th>Borrower's Name</th>
                                                    <th>Device name</th>
                                                    <th>Serial</th>
                                                    <th>Request Type</th>
                                                    <th>Borrow Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <th>Borrower's Email</th>
                                                <th>Borrower's Name</th>
                                                <th>Device name</th>
                                                <th>Serial</th>
                                                <th>Request Type</th>
                                                <th>Borrow Date</th>
                                                <th>Status</th>
                                            </tfoot>

                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_clearance WHERE user_role = 'hrm custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>

                                                            <?php
                                                            $backgroundColor = '';
                                                            $content = '';

                                                            if ($inv['gatepass'] === 'no') {
                                                                $backgroundColor = 'orange';
                                                                $content = 'Borrow';
                                                            } elseif (in_array($inv['gatepass'], ['app', 'dis', 'yes'])) {
                                                                $backgroundColor = 'yellow';
                                                                $content = 'Gatepass';
                                                            } else {
                                                                $content = htmlspecialchars($inv['gatepass'], ENT_QUOTES, 'UTF-8');
                                                            }
                                                            ?>
                                                            <td style="background-color: <?= htmlspecialchars($backgroundColor, ENT_QUOTES, 'UTF-8') ?>;">
                                                                <?= $content ?>
                                                            </td>

                                                            <td><?= htmlspecialchars($inv['borrow_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>

                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    <?php endif; ?>

                                    <?php if ($user_role == 'nursing custodian'): ?>
                                        <table id="requestTable" class="cell-border">
                                            <thead>
                                                <tr>
                                                    <th>Borrower's Email</th>
                                                    <th>Borrower's Name</th>
                                                    <th>Device name</th>
                                                    <th>Serial</th>
                                                    <th>Request Type</th>
                                                    <th>Borrow Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <th>Borrower's Email</th>
                                                <th>Borrower's Name</th>
                                                <th>Device name</th>
                                                <th>Serial</th>
                                                <th>Request Type</th>
                                                <th>Borrow Date</th>
                                                <th>Status</th>
                                            </tfoot>

                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_clearance WHERE user_role = 'nursing custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>

                                                            <?php
                                                            $backgroundColor = '';
                                                            $content = '';

                                                            if ($inv['gatepass'] === 'no') {
                                                                $backgroundColor = 'orange';
                                                                $content = 'Borrow';
                                                            } elseif (in_array($inv['gatepass'], ['app', 'dis', 'yes'])) {
                                                                $backgroundColor = 'yellow';
                                                                $content = 'Gatepass';
                                                            } else {
                                                                $content = htmlspecialchars($inv['gatepass'], ENT_QUOTES, 'UTF-8');
                                                            }
                                                            ?>
                                                            <td style="background-color: <?= htmlspecialchars($backgroundColor, ENT_QUOTES, 'UTF-8') ?>;">
                                                                <?= $content ?>
                                                            </td>

                                                            <td><?= htmlspecialchars($inv['borrow_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>

                                                        </tr>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    <?php endif; ?>

                                    <?php if ($user_role == 'deans custodian'): ?>
                                        <table id="requestTable" class="cell-border">
                                            <thead>
                                                <tr>
                                                    <th>Borrower's Email</th>
                                                    <th>Borrower's Name</th>
                                                    <th>Device name</th>
                                                    <th>Serial</th>
                                                    <th>Request Type</th>
                                                    <th>Borrow Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <th>Borrower's Email</th>
                                                <th>Borrower's Name</th>
                                                <th>Device name</th>
                                                <th>Serial</th>
                                                <th>Request Type</th>
                                                <th>Borrow Date</th>
                                                <th>Status</th>
                                            </tfoot>

                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM table_clearance WHERE user_role = 'deans custodian'";
                                                $query_run = mysqli_query($conn, $query);

                                                if (mysqli_num_rows($query_run) > 0) {
                                                    foreach ($query_run as $inv) {
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($inv['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>

                                                            <?php
                                                            $backgroundColor = '';
                                                            $content = '';

                                                            if ($inv['gatepass'] === 'no') {
                                                                $backgroundColor = 'orange';
                                                                $content = 'Borrow';
                                                            } elseif (in_array($inv['gatepass'], ['app', 'dis', 'yes'])) {
                                                                $backgroundColor = 'yellow';
                                                                $content = 'Gatepass';
                                                            } else {
                                                                $content = htmlspecialchars($inv['gatepass'], ENT_QUOTES, 'UTF-8');
                                                            }
                                                            ?>
                                                            <td style="background-color: <?= htmlspecialchars($backgroundColor, ENT_QUOTES, 'UTF-8') ?>;">
                                                                <?= $content ?>
                                                            </td>

                                                            <td><?= htmlspecialchars($inv['borrow_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>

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
            <?php endif; ?>

            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


            <!-- INVENTORY AND REQUEST MANAGEMENT FOR PROPERTY CUSTODIAN -->
            <!-- INVENTORY MANAGEMENT REPORT -->


            <?php if ($user_role == 'property custodian'): ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="card-title">Inventory Management Report</div>
                                <button type="button" id="downloadButton" class="btn btn-primary" style="display: none;">Download</button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="inventoryTable" class="cell-border">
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


                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- REQUEST MANAGEMENT REPORT -->

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="card-title">Request Management Report</div>
                                <button type="button" id="downloadButton" class="btn btn-primary" style="display: none;">Download</button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="requestTable" class="cell-border">
                                        <thead>
                                            <tr>
                                                <th>Borrower's Email</th>
                                                <th>Borrower's Name</th>
                                                <th>Device name</th>
                                                <th>Serial</th>
                                                <th>Request Type</th>
                                                <th>Borrow Date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <th>Borrower's Email</th>
                                            <th>Borrower's Name</th>
                                            <th>Device name</th>
                                            <th>Serial</th>
                                            <th>Request Type</th>
                                            <th>Borrow Date</th>
                                            <th>Status</th>
                                        </tfoot>

                                        <tbody>
                                            <?php
                                            $query = "SELECT * FROM table_clearance";
                                            $query_run = mysqli_query($conn, $query);

                                            if (mysqli_num_rows($query_run) > 0) {
                                                foreach ($query_run as $inv) {
                                            ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($inv['borrowers_email'], ENT_QUOTES, 'UTF-8') ?></td>
                                                        <td><?= htmlspecialchars($inv['borrowers_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                        <td><?= htmlspecialchars($inv['device_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                        <td><?= htmlspecialchars($inv['serial'], ENT_QUOTES, 'UTF-8') ?></td>

                                                        <?php
                                                        $backgroundColor = '';
                                                        $content = '';

                                                        if ($inv['gatepass'] === 'no') {
                                                            $backgroundColor = 'orange';
                                                            $content = 'Borrow';
                                                        } elseif (in_array($inv['gatepass'], ['app', 'dis', 'yes'])) {
                                                            $backgroundColor = 'yellow';
                                                            $content = 'Gatepass';
                                                        } else {
                                                            $content = htmlspecialchars($inv['gatepass'], ENT_QUOTES, 'UTF-8');
                                                        }
                                                        ?>
                                                        <td style="background-color: <?= htmlspecialchars($backgroundColor, ENT_QUOTES, 'UTF-8') ?>;">
                                                            <?= $content ?>
                                                        </td>

                                                        <td><?= htmlspecialchars($inv['borrow_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                                        <td><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></td>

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
            <?php endif; ?>

        </div>
    </div>
</div>
</div>

<script>
    let table = new DataTable('#inventoryTable', {
        layout: {
            topStart: {
                buttons: [
                    'copy',
                    'csv',
                    'excel',
                    'pdf',
                    'colvis',
                    {
                        extend: 'print',
                        text: 'Print all (not just selected)',
                        exportOptions: {
                            modifier: {
                                selected: null
                            }
                        }
                    }
                ]
            }
        },
        select: true
    });

    let requestTable = new DataTable('#requestTable', {
        layout: {
            topStart: {
                buttons: [
                    'copy',
                    'csv',
                    'excel',
                    'pdf',
                    'colvis',
                    {
                        extend: 'print',
                        text: 'Print all (not just selected)',
                        exportOptions: {
                            modifier: {
                                selected: null
                            }
                        }
                    }
                ]
            }
        },
        select: true
    });



    $(document).ready(function() {
        // For Inventory Report
        $('#generateReportInventoryForm').submit(function(e) {
            e.preventDefault(); // Prevent page reload

            // Collect filter values
            let role = $('#role').val();
            let building = $('#building').val();
            let floor = $('#floor').val();
            let room = $('#room').val();

            // AJAX request for Inventory
            $.ajax({
                url: 'generate_report.php',
                type: 'POST',
                data: {
                    reportType: 'inventory', // Make sure to send the reportType
                    role: role,
                    building: building,
                    floor: floor,
                    room: room,
                },
                success: function(response) {
                    console.log(response); // Check the response to debug
                    $('#reportTableBody').html(response);
                    table.clear();
                    table.rows.add($('#reportTableBody').children()).draw();
                    table.buttons().container().appendTo('#generateReportTable_wrapper .col-md-6:eq(0)');
                },
                error: function() {
                    alert('Failed to fetch data. Please try again.');
                },
            });
        });

        // For Request Report
        $('#generateReportRequestForm').submit(function(e) {
            e.preventDefault(); // Prevent page reload

            // Collect filter values for requests
            let role = $('#role').val();
            let borrowers_email = $('#borrowers_email').val();
            let borrowers_name = $('#borrowers_name').val();
            let status = $('#status').val();

            // AJAX request for Request
            $.ajax({
                url: 'generate_report.php',
                type: 'POST',
                data: {
                    reportType: 'request', // Specify request type
                    role: role,
                    borrowers_email: borrowers_email,
                    borrowers_name: borrowers_name,
                    status: status,
                },
                success: function(response) {
                    console.log(response); // Debug response
                    $('#reportTableBody').html(response); // Update the table body
                    requestTable.clear();
                    requestTable.rows.add($('#reportTableBody').children()).draw();
                    requestTable.buttons().container().appendTo('#requestTable_wrapper .col-md-6:eq(0)');
                },
                error: function() {
                    alert('Failed to fetch data. Please try again.');
                },
            });
        });

    });
</script>
