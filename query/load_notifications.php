<style>
    .notif-item {
        display: flex;
        align-items: center;
        padding: 3px;
        border: 1px solid #ddd;
        margin-bottom: 5px;
        border-radius: 2px;
        background-color: #f9f9f9;
        text-decoration: none;
        color: inherit;
    }

    .notif-icon {
        flex-shrink: 0;
        margin-right: 5px;
        font-size: 20px;
        color: #007bff;
    }

    .notif-content {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .notif-content .block {
        margin-bottom: 5px;
    }

    .notif-action {
        margin-left: auto;
    }
</style>

<?php
session_start();
include '../database.php';
$user_role = $_SESSION['user_role'];

////////////////////////////////////////////// ADMIN AND ITS CUSTODIAN /////////////////////////////////////////////////////

if ($user_role == 'admin') {
    $query = "SELECT * FROM table_clearance WHERE is_pending = 'pending' AND (user_role = 'admin')";
    $query_run = mysqli_query($conn, $query);

    if (!$query_run) {
        die('SQL Error: ' . mysqli_error($conn));
    }

    if (mysqli_num_rows($query_run) > 0) {
        while ($req = mysqli_fetch_assoc($query_run)) {
            $id = htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8');
            $device_name = htmlspecialchars($req['device_name'], ENT_QUOTES, 'UTF-8');
            $borrowers_email = htmlspecialchars($req['borrowers_email'], ENT_QUOTES, 'UTF-8');
            $borrowers_name = htmlspecialchars($req['borrowers_name'], ENT_QUOTES, 'UTF-8');
            $borrow_date = htmlspecialchars($req['borrow_date'], ENT_QUOTES, 'UTF-8');
            $returned_date = htmlspecialchars($req['returned_date'], ENT_QUOTES, 'UTF-8');
            $brand = htmlspecialchars($req['brand'], ENT_QUOTES, 'UTF-8');
            $model = htmlspecialchars($req['model'], ENT_QUOTES, 'UTF-8');

            $view_url = "notification_approval.php?id=" . urlencode($id) . "&device_name=" . urlencode($device_name) . "&borrowers_email=" . urlencode($borrowers_email) . "&borrowers_name=" . urlencode($borrowers_name) . "&borrow_date=" . urlencode($borrow_date) . "&returned_date=" . urlencode($returned_date) . "&brand=" . urlencode($brand) . "&model=" . urlencode($model);

            echo '<div class="notif-item">
                <div class="notif-icon notif-primary">
                    <i class="fas fa-desktop"></i>
                </div>
                <div class="notif-content">
                    <span class="block">' . $device_name . '</span>
                    <span class="block">' . $borrowers_name . ' (' . $borrowers_email . ')</span>
                    <span class="block">Returned Date: ' . $returned_date . '</span>
                </div>
                <div class="notif-action">
                    <a href="' . $view_url . '" class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>
                </div>
            </div>';
        }
    } else {
        echo '<div style="text-align: center;"><small>You don\'t have any notifications</small></div>';
    }
}

//////////////////////////////////////////////  FTS CUSTODIAN /////////////////////////////////////////////////////

if ($user_role == 'fts custodian') {
    $query = "SELECT * FROM table_clearance WHERE is_pending = 'pending' AND user_role = 'fts custodian'";
    $query_run = mysqli_query($conn, $query);

    if (!$query_run) {
        die('SQL Error: ' . mysqli_error($conn));
    }

    if (mysqli_num_rows($query_run) > 0) {
        while ($req = mysqli_fetch_assoc($query_run)) {
            $id = htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8');
            $device_name = htmlspecialchars($req['device_name'], ENT_QUOTES, 'UTF-8');
            $borrowers_email = htmlspecialchars($req['borrowers_email'], ENT_QUOTES, 'UTF-8');
            $borrowers_name = htmlspecialchars($req['borrowers_name'], ENT_QUOTES, 'UTF-8');
            $borrow_date = htmlspecialchars($req['borrow_date'], ENT_QUOTES, 'UTF-8');
            $returned_date = htmlspecialchars($req['returned_date'], ENT_QUOTES, 'UTF-8');
            $brand = htmlspecialchars($req['brand'], ENT_QUOTES, 'UTF-8');
            $model = htmlspecialchars($req['model'], ENT_QUOTES, 'UTF-8');

            $view_url = "notification_approval.php?id=" . urlencode($id) . "&device_name=" . urlencode($device_name) . "&borrowers_email=" . urlencode($borrowers_email) . "&borrowers_name=" . urlencode($borrowers_name) . "&borrow_date=" . urlencode($borrow_date) . "&returned_date=" . urlencode($returned_date) . "&brand=" . urlencode($brand) . "&model=" . urlencode($model);

            echo '<div class="notif-item">
                <div class="notif-icon notif-primary">
                    <i class="fas fa-desktop"></i>
                </div>
                <div class="notif-content">
                    <span class="block">' . $device_name . '</span>
                    <span class="block">' . $borrowers_name . ' (' . $borrowers_email . ')</span>
                    <span class="block">Returned Date: ' . $returned_date . '</span>
                </div>
                <div class="notif-action">
                    <a href="' . $view_url . '" class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>
                </div>
            </div>';
        }
    } else {
        echo '<div style="text-align: center;"><small>You don\'t have any notifications</small></div>';
    }
}

//////////////////////////////////////////////  EAO CUSTODIAN /////////////////////////////////////////////////////

if ($user_role == 'eao custodian') {
    $query = "SELECT * FROM table_clearance WHERE is_pending = 'pending' AND user_role = 'eao custodian'";
    $query_run = mysqli_query($conn, $query);

    if (!$query_run) {
        die('SQL Error: ' . mysqli_error($conn));
    }

    if (mysqli_num_rows($query_run) > 0) {
        while ($req = mysqli_fetch_assoc($query_run)) {
            $id = htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8');
            $device_name = htmlspecialchars($req['device_name'], ENT_QUOTES, 'UTF-8');
            $borrowers_email = htmlspecialchars($req['borrowers_email'], ENT_QUOTES, 'UTF-8');
            $borrowers_name = htmlspecialchars($req['borrowers_name'], ENT_QUOTES, 'UTF-8');
            $borrow_date = htmlspecialchars($req['borrow_date'], ENT_QUOTES, 'UTF-8');
            $returned_date = htmlspecialchars($req['returned_date'], ENT_QUOTES, 'UTF-8');
            $brand = htmlspecialchars($req['brand'], ENT_QUOTES, 'UTF-8');
            $model = htmlspecialchars($req['model'], ENT_QUOTES, 'UTF-8');

            $view_url = "notification_approval.php?id=" . urlencode($id) . "&device_name=" . urlencode($device_name) . "&borrowers_email=" . urlencode($borrowers_email) . "&borrowers_name=" . urlencode($borrowers_name) . "&borrow_date=" . urlencode($borrow_date) . "&returned_date=" . urlencode($returned_date) . "&brand=" . urlencode($brand) . "&model=" . urlencode($model);

            echo '<div class="notif-item">
                <div class="notif-icon notif-primary">
                    <i class="fas fa-desktop"></i>
                </div>
                <div class="notif-content">
                    <span class="block">' . $device_name . '</span>
                    <span class="block">' . $borrowers_name . ' (' . $borrowers_email . ')</span>
                    <span class="block">Returned Date: ' . $returned_date . '</span>
                </div>
                <div class="notif-action">
                    <a href="' . $view_url . '" class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>
                </div>
            </div>';
        }
    } else {
        echo '<div style="text-align: center;"><small>You don\'t have any notifications</small></div>';
    }
}

//////////////////////////////////////////////  HRM CUSTODIAN /////////////////////////////////////////////////////

if ($user_role == 'hrm custodian') {
    $query = "SELECT * FROM table_clearance WHERE is_pending = 'pending' AND user_role = 'hrm custodian'";
    $query_run = mysqli_query($conn, $query);

    if (!$query_run) {
        die('SQL Error: ' . mysqli_error($conn));
    }

    if (mysqli_num_rows($query_run) > 0) {
        while ($req = mysqli_fetch_assoc($query_run)) {
            $id = htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8');
            $device_name = htmlspecialchars($req['device_name'], ENT_QUOTES, 'UTF-8');
            $borrowers_email = htmlspecialchars($req['borrowers_email'], ENT_QUOTES, 'UTF-8');
            $borrowers_name = htmlspecialchars($req['borrowers_name'], ENT_QUOTES, 'UTF-8');
            $borrow_date = htmlspecialchars($req['borrow_date'], ENT_QUOTES, 'UTF-8');
            $returned_date = htmlspecialchars($req['returned_date'], ENT_QUOTES, 'UTF-8');
            $brand = htmlspecialchars($req['brand'], ENT_QUOTES, 'UTF-8');
            $model = htmlspecialchars($req['model'], ENT_QUOTES, 'UTF-8');

            $view_url = "notification_approval.php?id=" . urlencode($id) . "&device_name=" . urlencode($device_name) . "&borrowers_email=" . urlencode($borrowers_email) . "&borrowers_name=" . urlencode($borrowers_name) . "&borrow_date=" . urlencode($borrow_date) . "&returned_date=" . urlencode($returned_date) . "&brand=" . urlencode($brand) . "&model=" . urlencode($model);

            echo '<div class="notif-item">
                <div class="notif-icon notif-primary">
                    <i class="fas fa-desktop"></i>
                </div>
                <div class="notif-content">
                    <span class="block">' . $device_name . '</span>
                    <span class="block">' . $borrowers_name . ' (' . $borrowers_email . ')</span>
                    <span class="block">Returned Date: ' . $returned_date . '</span>
                </div>
                <div class="notif-action">
                    <a href="' . $view_url . '" class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>
                </div>
            </div>';
        }
    } else {
        echo '<div style="text-align: center;"><small>You don\'t have any notifications</small></div>';
    }
}

//////////////////////////////////////////////  NURSING CUSTODIAN /////////////////////////////////////////////////////

if ($user_role == 'nursing custodian') {
    $query = "SELECT * FROM table_clearance WHERE is_pending = 'pending' AND user_role = 'nursing custodian'";
    $query_run = mysqli_query($conn, $query);

    if (!$query_run) {
        die('SQL Error: ' . mysqli_error($conn));
    }

    if (mysqli_num_rows($query_run) > 0) {
        while ($req = mysqli_fetch_assoc($query_run)) {
            $id = htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8');
            $device_name = htmlspecialchars($req['device_name'], ENT_QUOTES, 'UTF-8');
            $borrowers_email = htmlspecialchars($req['borrowers_email'], ENT_QUOTES, 'UTF-8');
            $borrowers_name = htmlspecialchars($req['borrowers_name'], ENT_QUOTES, 'UTF-8');
            $borrow_date = htmlspecialchars($req['borrow_date'], ENT_QUOTES, 'UTF-8');
            $returned_date = htmlspecialchars($req['returned_date'], ENT_QUOTES, 'UTF-8');
            $brand = htmlspecialchars($req['brand'], ENT_QUOTES, 'UTF-8');
            $model = htmlspecialchars($req['model'], ENT_QUOTES, 'UTF-8');

            $view_url = "notification_approval.php?id=" . urlencode($id) . "&device_name=" . urlencode($device_name) . "&borrowers_email=" . urlencode($borrowers_email) . "&borrowers_name=" . urlencode($borrowers_name) . "&borrow_date=" . urlencode($borrow_date) . "&returned_date=" . urlencode($returned_date) . "&brand=" . urlencode($brand) . "&model=" . urlencode($model);

            echo '<div class="notif-item">
                <div class="notif-icon notif-primary">
                    <i class="fas fa-desktop"></i>
                </div>
                <div class="notif-content">
                    <span class="block">' . $device_name . '</span>
                    <span class="block">' . $borrowers_name . ' (' . $borrowers_email . ')</span>
                    <span class="block">Returned Date: ' . $returned_date . '</span>
                </div>
                <div class="notif-action">
                    <a href="' . $view_url . '" class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>
                </div>
            </div>';
        }
    } else {
        echo '<div style="text-align: center;"><small>You don\'t have any notifications</small></div>';
    }
}

//////////////////////////////////////////////  DEANS CUSTODIAN /////////////////////////////////////////////////////

if ($user_role == 'deans custodian') {
    $query = "SELECT * FROM table_clearance WHERE is_pending = 'pending' AND user_role = 'deans custodian'";
    $query_run = mysqli_query($conn, $query);

    if (!$query_run) {
        die('SQL Error: ' . mysqli_error($conn));
    }

    if (mysqli_num_rows($query_run) > 0) {
        while ($req = mysqli_fetch_assoc($query_run)) {
            $id = htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8');
            $device_name = htmlspecialchars($req['device_name'], ENT_QUOTES, 'UTF-8');
            $borrowers_email = htmlspecialchars($req['borrowers_email'], ENT_QUOTES, 'UTF-8');
            $borrowers_name = htmlspecialchars($req['borrowers_name'], ENT_QUOTES, 'UTF-8');
            $borrow_date = htmlspecialchars($req['borrow_date'], ENT_QUOTES, 'UTF-8');
            $returned_date = htmlspecialchars($req['returned_date'], ENT_QUOTES, 'UTF-8');
            $brand = htmlspecialchars($req['brand'], ENT_QUOTES, 'UTF-8');
            $model = htmlspecialchars($req['model'], ENT_QUOTES, 'UTF-8');

            $view_url = "notification_approval.php?id=" . urlencode($id) . "&device_name=" . urlencode($device_name) . "&borrowers_email=" . urlencode($borrowers_email) . "&borrowers_name=" . urlencode($borrowers_name) . "&borrow_date=" . urlencode($borrow_date) . "&returned_date=" . urlencode($returned_date) . "&brand=" . urlencode($brand) . "&model=" . urlencode($model);

            echo '<div class="notif-item">
                <div class="notif-icon notif-primary">
                    <i class="fas fa-desktop"></i>
                </div>
                <div class="notif-content">
                    <span class="block">' . $device_name . '</span>
                    <span class="block">' . $borrowers_name . ' (' . $borrowers_email . ')</span>
                    <span class="block">Returned Date: ' . $returned_date . '</span>
                </div>
                <div class="notif-action">
                    <a href="' . $view_url . '" class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>
                </div>
            </div>';
        }
    } else {
        echo '<div style="text-align: center;"><small>You don\'t have any notifications</small></div>';
    }
}



////////////////////////////////////////////// PROPERTY CUSTODIAN /////////////////////////////////////////////////////
////////////////////////////////////////////// PROPERTY CUSTODIAN /////////////////////////////////////////////////////
////////////////////////////////////////////// PROPERTY CUSTODIAN /////////////////////////////////////////////////////

if ($user_role == 'property custodian') {
    $query = "SELECT * FROM table_clearance WHERE approval_status = 'approved' AND gatepass = 'yes'";
    $query_run = mysqli_query($conn, $query);

    // Check for SQL execution errors
    if (!$query_run) {
        die('SQL Error: ' . mysqli_error($conn));
    }

    // Fetch and display results if available
    if (mysqli_num_rows($query_run) > 0) {
        while ($req = mysqli_fetch_assoc($query_run)) {
            $id = htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8');
            $device_name = htmlspecialchars($req['device_name'], ENT_QUOTES, 'UTF-8');
            $borrowers_email = htmlspecialchars($req['borrowers_email'], ENT_QUOTES, 'UTF-8');
            $borrowers_name = htmlspecialchars($req['borrowers_name'], ENT_QUOTES, 'UTF-8');
            $borrow_date = htmlspecialchars($req['borrow_date'], ENT_QUOTES, 'UTF-8');
            $returned_date = htmlspecialchars($req['returned_date'], ENT_QUOTES, 'UTF-8');
            $serial = htmlspecialchars($req['serial'], ENT_QUOTES, 'UTF-8');
            $brand = htmlspecialchars($req['brand'], ENT_QUOTES, 'UTF-8');
            $model = htmlspecialchars($req['model'], ENT_QUOTES, 'UTF-8');

            $view_url = "notification_approval.php?id=" . urlencode($id) .
                "&device_name=" . urlencode($device_name) .
                "&borrowers_email=" . urlencode($borrowers_email) .
                "&borrowers_name=" . urlencode($borrowers_name) .
                "&borrow_date=" . urlencode($borrow_date) .
                "&returned_date=" . urlencode($returned_date) .
                "&brand=" . urlencode($brand) .
                "&model=" . urlencode($returned_date) .
                "&serial=" . urlencode($serial);

            echo '<div class="notif-item">
                <div class="notif-icon notif-primary">
                    <i class="fas fa-desktop"></i>
                </div>
                <div class="notif-content">
                    <span class="block">' . $device_name . '</span>
                    <span class="block">' . $borrowers_name . ' (' . $borrowers_email . ')</span>
                    <span class="block">Returned Date: ' . $returned_date . '</span>
                </div>
                <div class="notif-action">
                    <a href="' . $view_url . '" class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>
                </div>
            </div>';
        }
    } else {
        echo '<div style="text-align: center;"><small>You don\'t have any notifications</small></div>';
    }
}

?>