<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header position-relative">
            <h3 class="fw-bold mb-3">Import and Export</h3>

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
                    <a href="#">Import and Export</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Import and Export</a>
                </li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Import and Export</h4>
                            <form id="exportForm" class="d-flex w-100" method="GET" action="export.php">

                                <select name="table" id="tableSelect" class="form-control">
                                    <option selected disabled>Select Table</option>
                                    <option value="table_inventory">Inventory</option>
                                    <option value="table_clearance">Clearance</option>
                                </select>

                                <button class="btn btn-primary btn-round ms-auto" type="submit">Export to CSV</button>
                            </form>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <div class="input-group">
                                <!-- File Upload Form -->
                                <form id="importForm" enctype="multipart/form-data" class="d-flex w-100">
                                    <input type="file" class="form-control" id="csvFile" name="file" accept=".csv" aria-label="Upload">
                                    <button class="btn btn-outline-primary" type="submit">Import</button>
                                </form>
                            </div>
                            <!-- Feedback Message -->
                            <div id="feedback" class="mt-3"></div>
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