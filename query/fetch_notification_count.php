<?php
session_start();
include '../database.php';
$user_role = $_SESSION['user_role'];

if ($user_role === 'admin' or $user_role === 'its custodian') {
    // if ($user_role === 'admin' or $user_role === 'its custodian') {

    $query = "SELECT COUNT(*) AS items_count FROM table_clearance WHERE is_pending = 'pending' AND user_role = 'admin'";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) { 
        $row = mysqli_fetch_assoc($query_run);
        $items_count = $row['items_count'];
        echo $items_count;
    } else {
        echo '0'; 
    }
}

if ($user_role == 'fts custodian') {
    $query = "SELECT COUNT(*) AS items_count FROM table_clearance WHERE is_pending = 'pending' AND user_role = 'fts custodian'";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) { 
        $row = mysqli_fetch_assoc($query_run);
        $items_count = $row['items_count'];
        echo $items_count;
    } else {
        echo '0'; 
    }
}

if ($user_role == 'eao custodian') {
    $query = "SELECT COUNT(*) AS items_count FROM table_clearance WHERE is_pending = 'pending' AND user_role = 'eao custodian'";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) { 
        $row = mysqli_fetch_assoc($query_run);
        $items_count = $row['items_count'];
        echo $items_count;
    } else {
        echo '0'; 
    }
}

if ($user_role == 'hrm custodian') {
    $query = "SELECT COUNT(*) AS items_count FROM table_clearance WHERE is_pending = 'pending' AND user_role = 'hrm custodian'";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) { 
        $row = mysqli_fetch_assoc($query_run);
        $items_count = $row['items_count'];
        echo $items_count;
    } else {
        echo '0'; 
    }
}

if ($user_role == 'nursing custodian') {
    $query = "SELECT COUNT(*) AS items_count FROM table_clearance WHERE is_pending = 'pending' AND user_role = 'nursing custodian'";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) { 
        $row = mysqli_fetch_assoc($query_run);
        $items_count = $row['items_count'];
        echo $items_count;
    } else {
        echo '0'; 
    }
}

if ($user_role == 'deans custodian') {
    $query = "SELECT COUNT(*) AS items_count FROM table_clearance WHERE is_pending = 'pending' AND user_role = 'deans custodian'";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) { 
        $row = mysqli_fetch_assoc($query_run);
        $items_count = $row['items_count'];
        echo $items_count;
    } else {
        echo '0'; 
    }
}

if ($user_role == 'property custodian') {
    $query = "SELECT COUNT(*) AS items_count FROM table_clearance WHERE approval_status = 'approved' AND gatepass = 'yes'";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) { 
        $row = mysqli_fetch_assoc($query_run);
        $items_count = $row['items_count'];
        echo $items_count;
    } else {
        echo '0'; 
    }
}
