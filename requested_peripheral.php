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
            <h3 class="fw-bold mb-3">Peripherals Table</h3>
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
                    <a href="#">Peripherals</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Peripherals List</a>
                </li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Peripherals Management</h4>
                            <!-- <a class="btn btn-primary ms-auto" data-bs-toggle="modal" data-bs-target="#addPeripheralModal"><i class="fa fa-plus"></i> &nbsp; Peripheral</a>&nbsp;
                            <a class="btn btn-success" data-bs-toggle="modal" data-bs-target="#requestPeripheralModal"><i class="fa fa-plus"></i> &nbsp; Request</a> -->
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="peripheralTable" class="cell-border" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Peripherals</th>
                                        <th>Requestor</th>
                                        <th>Quantity</th>
                                        <th>Department</th>
                                        <th>Date Requested</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM table_requested_peripheral";
                                    $query_run = mysqli_query($conn, $query);

                                    if (mysqli_num_rows($query_run) > 0) {
                                        foreach ($query_run as $items) {
                                    ?>
                                            <tr>
                                                <td><?= htmlspecialchars($items['peripheral'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($items['requestor'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($items['measure'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($items['department'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($items['date_requested'], ENT_QUOTES, 'UTF-8') ?></td>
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


<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>