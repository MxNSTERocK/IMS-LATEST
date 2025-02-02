<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    $query = "
        SELECT 
            i.id AS inventory_id,
            i.device_selection,
            i.its_device,
            i.fts_device,
            i.nursing_device,
            i.eao_device,
            i.hrm_device,
            i.brand,
            i.model AS inventory_model,
            i.serial,
            i.mac,
            i.hostname,
            i.location,
            i.os,
            i.product,
            i.status AS inventory_status,
            i.remarks,
            i.processor,
            i.keyboard,
            i.mouse,
            i.ram_type,
            i.ram_size,
            i.storage1,
            i.size1,
            i.storage2,
            i.size2,
            i.monitor_brand1,
            i.monitor_serial1,
            i.monitor_brand2,
            i.monitor_serial2,
            i.price,
            i.supplier,
            i.purchase,
            i.warranty,
            i.borrowers_name,
            i.borrowers_email,
            i.borrowers_date,
            i.borrowers_returned_date,
            i.consumed,
            i.approval,
            i.borrow,
            i.user_role,
            h.id AS history_id,
            h.model AS history_model,
            h.status AS history_status,
            h.device AS history_device,
            h.date AS history_date
        FROM 
            table_inventory i
        LEFT JOIN 
            table_history h 
        ON 
            i.serial = h.serial
        WHERE 
            i.id = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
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
                <h3 class="fw-bold mb-3">Clearance Table</h3>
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
                        <a href="#">Clearance List</a>
                    </li>
                </ul>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="users" class="table table-striped table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Device</th>
                                            <th>Brand</th>
                                            <th>Serial</th>
                                            <th>Model</th>
                                            <th>Status</th>
                                            <th>Date Borrowed</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    // Check if any data is found
                                    if ($result->num_rows > 0) {
                                        // Fetch and display the results in the table rows
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . htmlspecialchars($row['inventory_id'] ?? 'N/A') . "</td>";
                                            echo "<td>" . htmlspecialchars($row['brand'] ?? 'N/A') . "</td>";
                                            echo "<td>" . htmlspecialchars($row['serial'] ?? 'N/A') . "</td>";
                                            echo "<td>" . htmlspecialchars($row['inventory_model'] ?? 'N/A') . "</td>";
                                            echo "<td>" . htmlspecialchars($row['inventory_status'] ?? 'N/A') . "</td>";
                                            echo "<td>" . htmlspecialchars($row['borrowers_date'] ?? 'N/A') . "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center'>No records found. Please check the selected device.</td></tr>";
                                    }
                                }

                                // Close the statement
                                $stmt->close();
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