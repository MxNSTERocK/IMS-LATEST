<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';

if (isset($_GET['email'])) {
    // Sanitize input
    $email = mysqli_real_escape_string($conn, $_GET['email']);

    // Fetch user details
    $userQuery = "SELECT * FROM table_borrowers_users WHERE email = ?";
    $userStmt = $conn->prepare($userQuery);
    $userStmt->bind_param("s", $email);
    $userStmt->execute();
    $userResult = $userStmt->get_result();
    $user = $userResult->fetch_assoc();

    // Fetch devices assigned to the user by matching email
    $deviceQuery = "
        SELECT table_inventory.*, table_borrowers_users.firstname, table_borrowers_users.lastname
        FROM table_inventory
        INNER JOIN table_borrowers_users 
        ON table_inventory.borrowers_email = table_borrowers_users.email
        WHERE table_inventory.borrowers_email = ? AND table_inventory.status = 'Issued'";

    $deviceStmt = $conn->prepare($deviceQuery);
    $deviceStmt->bind_param("s", $email);
    $deviceStmt->execute();
    $deviceResult = $deviceStmt->get_result();
}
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
                            <table id="users" class="row-border" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Device</th>
                                        <th>Brand</th>
                                        <th>Serial</th>
                                        <th>Model</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Display results if available
                                    if ($deviceResult && $deviceResult->num_rows > 0) {
                                        while ($borrow = $deviceResult->fetch_assoc()) { ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($borrow['its_device']); ?></td>
                                                <td><?php echo htmlspecialchars($borrow['brand']); ?></td>
                                                <td><?php echo htmlspecialchars($borrow['serial']); ?></td>
                                                <td><?php echo htmlspecialchars($borrow['model']); ?></td>
                                                <td><?php echo htmlspecialchars($borrow['status']); ?></td>
                                            </tr>
                                        <?php }
                                    } else {
                                        echo "<tr><td colspan='6'>No Issued devices found for this user.</td></tr>";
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