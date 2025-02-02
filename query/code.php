<?php
session_start();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../database.php';
include '../activity_logger.php';

// Set time zone to Asia/Manila
date_default_timezone_set('Asia/Manila');

require '../vendor/autoload.php';

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

//////////////////////////////////////////// BRUTE-FORCE  //////////////////////////////////////////////////////////////////////////

function rateLimit($conn, $limit = 10, $timeFrame = 60)
{
    $ip          = $_SERVER['REMOTE_ADDR'];
    $currentTime = date('Y-m-d H:i:s');

    $query  = "SELECT * FROM table_rate_limiting WHERE ip_address = '$ip'";
    $result = mysqli_query($conn, $query);
    $data   = mysqli_fetch_assoc($result);

    if ($data) {
        $timeDiff = strtotime($currentTime) - strtotime($data['last_request']);

        if ($timeDiff < $timeFrame) {
            if ($data['request_count'] >= $limit) {
                // Set session message and send response
                $_SESSION['rate_limit_message'] = 'Too many requests. Please try again after 1 minute.';
                echo json_encode([
                    'status'  => 429,
                    'message' => 'Too many requests. Please try again later.',
                ]);
                exit;
            } else {
                $updateQuery = "UPDATE table_rate_limiting SET request_count = request_count + 1, last_request = '$currentTime' WHERE ip_address = '$ip'";
                mysqli_query($conn, $updateQuery);
            }
        } else {
            $resetQuery = "UPDATE table_rate_limiting SET request_count = 1, last_request = '$currentTime' WHERE ip_address = '$ip'";
            mysqli_query($conn, $resetQuery);
        }
    } else {
        $insertQuery = "INSERT INTO table_rate_limiting (ip_address, request_count, last_request) VALUES ('$ip', 1, '$currentTime')";
        mysqli_query($conn, $insertQuery);
    }
}

//////////////////////////////////////////// LOGIN //////////////////////////////////////////////////////////////////////////

// Plain Password // Testing // Debugging // Development
// if (isset($_POST['login_user'])) {
//     rateLimit($conn, 10, 60);

//     $email = mysqli_real_escape_string($conn, $_POST['email']);
//     $password = mysqli_real_escape_string($conn, $_POST['password']);

//     $query = "SELECT * FROM table_users WHERE email='$email' AND password='$password' AND status='active'";
//     $query_run = mysqli_query($conn, $query);

//     if (mysqli_num_rows($query_run) > 0) {
//         $user_data = mysqli_fetch_assoc($query_run);

//         // Successful login without 2FA
//         $_SESSION['id'] = $user_data['id'];
//         $_SESSION['firstname'] = $user_data['firstname'];
//         $_SESSION['email'] = $user_data['email'];
//         $_SESSION['user_role'] = $user_data['user_role'];

//         logUserActivity($_SESSION['id'], $_SESSION['email'], 'Logged in', session_id());

//         $res = [
//             'status' => 200,
//             'message' => 'Login successful'
//         ];
//         echo json_encode($res);
//         exit;
//     } else {
//         // Send a response for invalid credentials
//         $res = [
//             'status' => 401,
//             'message' => 'Invalid email or password'
//         ];
//         echo json_encode($res);
//         exit;
//     }
// }

// Hashed Password
if (isset($_POST['login_user'])) {
    // Rate limiting (make sure the function is correctly implemented)
    rateLimit($conn, 10, 60);

    // Sanitize inputs
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Validate email format
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $res = [
            'status'  => 422,
            'message' => 'Invalid email format',
        ];
        echo json_encode($res);
        exit();
    }

    // Query to get the user data based on email and check if the status is 'active'
    $query     = "SELECT * FROM table_users WHERE email='$email' AND status='active'";
    $query_run = mysqli_query($conn, $query);

    if (mysqli_num_rows($query_run) > 0) {
        $user_data = mysqli_fetch_assoc($query_run);

        // Verify the password using password_verify
        if (password_verify($password, $user_data['password'])) {
            // Successful login
            $_SESSION['id']        = $user_data['id'];
            $_SESSION['firstname'] = $user_data['firstname'];
            $_SESSION['email']     = $user_data['email'];
            $_SESSION['user_role'] = $user_data['user_role'];

            logUserActivity($_SESSION['id'], $_SESSION['email'], 'Logged in', session_id());

            $res = [
                'status'  => 200,
                'message' => 'Login successful',
            ];
            echo json_encode($res);
            exit();
        } else {
            // Invalid password
            $res = [
                'status'  => 401,
                'message' => 'Invalid email or password',
            ];
            echo json_encode($res);
            exit();
        }
    } else {
        // User not found or inactive
        $res = [
            'status'  => 401,
            'message' => 'Invalid email or password',
        ];
        echo json_encode($res);
        exit();
    }
}

//////////////////////////////////////////// ADD USER  //////////////////////////////////////////////////////////////////////////

// if (isset($_POST['save_user'])) {
//     // Check CSRF token validity
//     if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
//         $res = [
//             'status' => 403,
//             'message' => 'Invalid CSRF token'
//         ];
//         echo json_encode($res);
//         exit(); // Stop further execution
//     }

//     // Sanitize and get form data
//     $employee_id = mysqli_real_escape_string($conn, $_POST['employee_id']);
//     $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
//     $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
//     $email = mysqli_real_escape_string($conn, $_POST['email']);
//     $password = mysqli_real_escape_string($conn, $_POST['password']);
//     $status = mysqli_real_escape_string($conn, $_POST['status']);
//     $user_role = mysqli_real_escape_string($conn, $_POST['user_role']);

//     // Check if email already exists
//     $check_email_query = "SELECT * FROM table_users WHERE email='$email'";
//     $check_email_query_run = mysqli_query($conn, $check_email_query);

//     if (mysqli_num_rows($check_email_query_run) > 0) {
//         $res = [
//             'status' => 422,
//             'message' => 'Email already exists'
//         ];
//         echo json_encode($res);
//         exit(); // Stop further execution
//     } else {
//         // Insert the new user
//         $query = "INSERT INTO table_users (employee_id, firstname, lastname, email, password, user_role, status )
//                   VALUES ('$employee_id', '$firstname', '$lastname', '$email', '$password', '$user_role' , '$status')";

//         $query_run = mysqli_query($conn, $query);

//         if ($query_run) {
//             logUserActivity($_SESSION['id'], $_SESSION['email'], 'Added user: ' . $firstname . ' ' . $lastname, session_id());

//             $res = [
//                 'status' => 200,
//                 'message' => 'User added successfully'
//             ];
//             echo json_encode($res);
//             exit(); // Stop further execution
//         } else {
//             $res = [
//                 'status' => 500,
//                 'message' => 'User not added. Error: ' . mysqli_error($conn)
//             ];
//             echo json_encode($res);
//             exit(); // Stop further execution
//         }
//     }
// }

if (isset($_POST['save_user'])) {
    // CSRF token check
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit();
    }

    // Sanitize and get form data
    $employee_id = mysqli_real_escape_string($conn, $_POST['employee_id']);
    $firstname   = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname    = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $password    = $_POST['password']; // Raw password, needs hashing
    $status      = mysqli_real_escape_string($conn, $_POST['status']);
    $user_role   = mysqli_real_escape_string($conn, $_POST['user_role']);

    // Check if email already exists
    $check_email_query     = "SELECT * FROM table_users WHERE email='$email'";
    $check_email_query_run = mysqli_query($conn, $check_email_query);

    if (mysqli_num_rows($check_email_query_run) > 0) {
        $res = [
            'status'  => 422,
            'message' => 'Email already exists',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        // Store the hashed password
        $query = "INSERT INTO table_users (employee_id, firstname, lastname, email, password, user_role, status)
          VALUES ('$employee_id', '$firstname', '$lastname', '$email', '$hashed_password', '$user_role', '$status')";

        $query_run = mysqli_query($conn, $query);

        if ($query_run) {
            logUserActivity($_SESSION['id'], $_SESSION['email'], 'Added user: ' . $firstname . ' ' . $lastname, session_id());

            $res = [
                'status'  => 200,
                'message' => 'User added successfully',
            ];
            echo json_encode($res);
            exit();
        } else {
            $res = [
                'status'  => 500,
                'message' => 'User not added. Error: ' . mysqli_error($conn),
            ];
            echo json_encode($res);
            exit();
        }
    }
}

//////////////////////////////////////////// UPDATE USER  //////////////////////////////////////////////////////////////////////////

// if (isset($_POST['update_user'])) {
//     // Check CSRF token validity
//     if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
//         $res = [
//             'status' => 403,
//             'message' => 'Invalid CSRF token'
//         ];
//         echo json_encode($res);
//         exit(); // Stop further execution
//     }

//     $id = mysqli_real_escape_string($conn, $_POST['id']);
//     $employee_id = mysqli_real_escape_string($conn, $_POST['employee_id']);
//     $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
//     $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
//     $email = mysqli_real_escape_string($conn, $_POST['email']);
//     $password = mysqli_real_escape_string($conn, $_POST['password']);
//     $user_role = mysqli_real_escape_string($conn, $_POST['user_role']);
//     $current_password = mysqli_real_escape_string($conn, $_POST['current_password']); // The original password

//     if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
//         echo json_encode([
//             'status' => 422,
//             'message' => 'Invalid email format'
//         ]);
//         exit;
//     }

//     // Check if email already exists for another user (excluding the current user)
//     $check_email_query = "SELECT * FROM table_users WHERE email='$email' AND id != '$id'";
//     $check_email_query_run = mysqli_query($conn, $check_email_query);

//     if (mysqli_num_rows($check_email_query_run) > 0) {
//         echo json_encode([
//             'status' => 422,
//             'message' => 'Email already exists'
//         ]);
//         exit;
//     }

//     // If password is provided, hash it, otherwise keep the current password
//     if (!empty($password)) {
//         $hashed_password = password_hash($password, PASSWORD_DEFAULT); // Hash the new password
//         $query = "UPDATE table_users SET employee_id='$employee_id', firstname='$firstname', lastname='$lastname', email='$email', password='$hashed_password', user_role='$user_role' WHERE id='$id'";
//     } else {
//         // If password is not provided, use the current password
//         $query = "UPDATE table_users SET employee_id='$employee_id', firstname='$firstname', lastname='$lastname', email='$email', user_role='$user_role' WHERE id='$id'";
//     }

//     // Execute the update query
//     $query_run = mysqli_query($conn, $query);

//     if ($query_run) {
//         logUserActivity($_SESSION['id'], $_SESSION['email'], 'Updated user: ' . $firstname . ' ' . $lastname, session_id());

//         echo json_encode([
//             'status' => 200,
//             'message' => 'User Updated Successfully'
//         ]);
//         exit;
//     } else {
//         echo json_encode([
//             'status' => 500,
//             'message' => 'User Not Updated. Error: ' . mysqli_error($conn)
//         ]);
//         exit;
//     }
// }

if (isset($_POST['update_user'])) {
    // CSRF token check
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo json_encode(['status' => 403, 'message' => 'Invalid CSRF token']);
        exit();
    }

    $id               = mysqli_real_escape_string($conn, $_POST['id']);
    $employee_id      = mysqli_real_escape_string($conn, $_POST['employee_id']);
    $firstname        = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname         = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email            = mysqli_real_escape_string($conn, $_POST['email']);
    $password         = mysqli_real_escape_string($conn, $_POST['password']);         // Plain text password or masked value
    $current_password = mysqli_real_escape_string($conn, $_POST['current_password']); // Current hashed password
    $user_role        = mysqli_real_escape_string($conn, $_POST['user_role']);

    // Validate email
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 422, 'message' => 'Invalid email format']);
        exit();
    }

    // Check if email already exists for another user (excluding the current user)
    $check_email_query     = "SELECT * FROM table_users WHERE email='$email' AND id != '$id'";
    $check_email_query_run = mysqli_query($conn, $check_email_query);

    if (mysqli_num_rows($check_email_query_run) > 0) {
        echo json_encode(['status' => 422, 'message' => 'Email already exists']);
        exit();
    }

    // Determine whether to update the password
    if (! empty($password) && $password !== '*****') {
        // Hash the new password if it's not the placeholder
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    } else {
        // Use the current hashed password if no new password is provided
        $hashed_password = $current_password;
    }

    // Update the user record
    $query = "UPDATE table_users
              SET employee_id='$employee_id', firstname='$firstname', lastname='$lastname',
                  email='$email', password='$hashed_password', user_role='$user_role'
              WHERE id='$id'";

    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        logUserActivity($_SESSION['id'], $_SESSION['email'], 'Updated user: ' . $firstname . ' ' . $lastname, session_id());
        echo json_encode(['status' => 200, 'message' => 'User Updated Successfully']);
        exit;
    } else {
        echo json_encode(['status' => 500, 'message' => 'User Not Updated. Error: ' . mysqli_error($conn)]);
        exit();
    }
}

//////////////////////////////////////////// FETCH CATEGORY  //////////////////////////////////////////////////////////////////////////

// if (isset($_GET['id'])) {
//     $id = mysqli_real_escape_string($conn, $_GET['id']);

//     // for users
//     $user_query     = "SELECT * FROM table_users WHERE id='$id'";
//     $user_query_run = mysqli_query($conn, $user_query);

//     if (mysqli_num_rows($user_query_run) == 1) {
//         $user = mysqli_fetch_array($user_query_run);
//         $res  = [
//             'status'  => 200,
//             'message' => 'User fetched successfully',
//             'data'    => $user,
//         ];
//         echo json_encode($res);
//         return;
//     }

//     // for inventory
//     $inv_query     = "SELECT * FROM table_inventory WHERE id='$id'";
//     $inv_query_run = mysqli_query($conn, $inv_query);

//     if (mysqli_num_rows($inv_query_run) == 1) {
//         $inv = mysqli_fetch_array($inv_query_run);
//         $res  = [
//             'status'  => 200,
//             'message' => 'Inventory fetched successfully',
//             'data'    => $inv,
//         ];
//         echo json_encode($res);
//         return;
//     }

//     // for peripheral
//     $peri_query     = "SELECT * FROM table_peripherals WHERE id='$id'";
//     $peri_query_run = mysqli_query($conn, $peri_query);

//     if (mysqli_num_rows($peri_query_run) == 1) {
//         $peri = mysqli_fetch_array($peri_query_run);
//         $res  = [
//             'status'  => 200,
//             'message' => 'Peripherals fetched successfully',
//             'data'    => $peri,
//         ];
//         echo json_encode($res);
//         return;
//         exit;
//     }

//     // for role
//     $role_query     = "SELECT * FROM table_user_role WHERE id='$id'";
//     $role_query_run = mysqli_query($conn, $role_query);

//     if (mysqli_num_rows($role_query_run) == 1) {
//         $role = mysqli_fetch_array($role_query_run);
//         $res  = [
//             'status'  => 200,
//             'message' => 'Role fetched successfully',
//             'data'    => $role,
//         ];
//         echo json_encode($res);
//         return;
//     }

//     // for LOCATION
//     $location_query     = "SELECT * FROM table_location WHERE id='$id'";
//     $location_query_run = mysqli_query($conn, $location_query);

//     if (mysqli_num_rows($location_query_run) == 1) {
//         $role = mysqli_fetch_array($location_query_run);
//         $res  = [
//             'status'  => 200,
//             'message' => 'Location fetched successfully',
//             'data'    => $role,
//         ];
//         echo json_encode($res);
//         return;
//     }

//     // for Device
//     $fetch_devices = "SELECT * FROM table_devices WHERE id='$id'";
//     $fetch_devices_run = mysqli_query($conn, $fetch_devices);

//     if (mysqli_num_rows($fetch_devices_run) == 1) {
//         $devices = mysqli_fetch_array($fetch_devices_run);
//         $res     = [
//             'status'  => 200,
//             'message' => 'Devices fetched successfully',
//             'data'    => $devices,
//         ];
//         echo json_encode($res);
//         return;
//     }

//     // Borrowers
//     $all_clearance     = "SELECT * FROM table_clearance WHERE id='$id'";
//     $all_clearance_run = mysqli_query($conn, $all_clearance);

//     if (mysqli_num_rows($all_clearance_run) == 1) {
//         $borrow = mysqli_fetch_array($all_clearance_run);
//         $res    = [
//             'status'  => 200,
//             'message' => 'Fetched clearance`successfully',
//             'data'    => $borrow,
//         ];
//         echo json_encode($res);
//         return;
//     }

// // Department
// $department_query = "SELECT * FROM table_department WHERE id='$id'";
// $department_query_run = mysqli_query($conn, $department_query);

// if (mysqli_num_rows($department_query_run) == 1) {
//     $dep = mysqli_fetch_array($department_query_run);
//     $res = [
//         'status'  => 200,
//         'message' => 'Department fetched successfully',
//         'data'    => $dep,
//     ];
//     echo json_encode($res);
//     return;
// }
// }

if (isset($_GET['id']) && isset($_GET['table_name'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $table_name = mysqli_real_escape_string($conn, $_GET['table_name']); // Get the table name

    // Build dynamic query based on the table_name parameter
    $query = "SELECT * FROM $table_name WHERE id='$id'"; // Use the dynamic table name
    $query_run = mysqli_query($conn, $query);

    if (mysqli_num_rows($query_run) == 1) {
        $data = mysqli_fetch_array($query_run);
        $res  = [
            'status'  => 200,
            'message' => ucfirst($table_name) . ' fetched successfully', // Dynamic message
            'data'    => $data,
        ];
        echo json_encode($res);
        return;
    } else {
        $res = [
            'status'  => 404,
            'message' => 'No record found for ' . ucfirst($table_name),
        ];
        echo json_encode($res);
        return;
    }
}

//////////////////////////////////////////// ADD INVENTORY  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['save_device'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    // Sanitize input data
    $device_selection = mysqli_real_escape_string($conn, $_POST['device_selection'] ?? '');
    $its_device       = mysqli_real_escape_string($conn, $_POST['its_device'] ?? '');
    $brand            = mysqli_real_escape_string($conn, $_POST['brand'] ?? '');
    $model            = mysqli_real_escape_string($conn, $_POST['model'] ?? '');
    $serial           = mysqli_real_escape_string($conn, $_POST['serial'] ?? '');
    $mac              = mysqli_real_escape_string($conn, $_POST['mac'] ?? '');
    $hostname         = mysqli_real_escape_string($conn, $_POST['hostname'] ?? '');
    $location         = mysqli_real_escape_string($conn, $_POST['location'] ?? '');
    $os               = mysqli_real_escape_string($conn, $_POST['os'] ?? '');
    $product          = mysqli_real_escape_string($conn, $_POST['product'] ?? '');
    $status           = mysqli_real_escape_string($conn, $_POST['status'] ?? '');
    $remarks          = mysqli_real_escape_string($conn, $_POST['remarks'] ?? '');
    $processor        = mysqli_real_escape_string($conn, $_POST['processor'] ?? '');
    $keyboard         = mysqli_real_escape_string($conn, $_POST['keyboard'] ?? '');
    $mouse            = mysqli_real_escape_string($conn, $_POST['mouse'] ?? '');
    $ram_type         = mysqli_real_escape_string($conn, $_POST['ram_type'] ?? '');
    $ram_size         = mysqli_real_escape_string($conn, $_POST['ram_size'] ?? '');
    $storage1         = mysqli_real_escape_string($conn, $_POST['storage1'] ?? '');
    $storage2         = mysqli_real_escape_string($conn, $_POST['storage2'] ?? '');
    $monitor_brand1   = mysqli_real_escape_string($conn, $_POST['monitor_brand1'] ?? '');
    $monitor_serial1  = mysqli_real_escape_string($conn, $_POST['monitor_serial1'] ?? '');
    $monitor_brand2   = mysqli_real_escape_string($conn, $_POST['monitor_brand2'] ?? '');
    $monitor_serial2  = mysqli_real_escape_string($conn, $_POST['monitor_serial2'] ?? '');
    $price            = mysqli_real_escape_string($conn, $_POST['price'] ?? '');
    $supplier         = mysqli_real_escape_string($conn, $_POST['supplier'] ?? '');
    $purchase         = mysqli_real_escape_string($conn, $_POST['purchase'] ?? '');
    $warranty         = mysqli_real_escape_string($conn, $_POST['warranty'] ?? '');
    $size1            = mysqli_real_escape_string($conn, $_POST['size1'] ?? '');
    $size2            = mysqli_real_escape_string($conn, $_POST['size2'] ?? '');
    $storage_units1   = mysqli_real_escape_string($conn, $_POST['storage_units1'] ?? '');
    $storage_units2   = mysqli_real_escape_string($conn, $_POST['storage_units2'] ?? '');

    $inv_no      = mysqli_real_escape_string($conn, $_POST['inv_no'] ?? '');
    $po_no       = mysqli_real_escape_string($conn, $_POST['po_no'] ?? '');
    $dr_no       = mysqli_real_escape_string($conn, $_POST['dr_no'] ?? '');
    $rf_no       = mysqli_real_escape_string($conn, $_POST['rf_no'] ?? '');
    $useful_life = mysqli_real_escape_string($conn, $_POST['useful_life'] ?? '');

    $user_role = mysqli_real_escape_string($conn, $_SESSION['user_role'] ?? '');

    // Insert device into the table_inventory
    $query = "INSERT INTO table_inventory (device_selection, its_device, brand, model, serial, mac, location, os, product, status, remarks, processor,
    keyboard, mouse, storage1, storage2, monitor_brand1, monitor_serial1, monitor_brand2, monitor_serial2, price, supplier, purchase, warranty, size1, size2, hostname,
    ram_type, ram_size, storage_units1, storage_units2, inv_no, po_no, dr_no, rf_no, useful_life, user_role)
    VALUES ('$device_selection', '$its_device', '$brand', '$model', '$serial', '$mac', '$location', '$os', '$product', '$status', '$remarks', '$processor',
    '$keyboard', '$mouse', '$storage1', '$storage2', '$monitor_brand1', '$monitor_serial1', '$monitor_brand2', '$monitor_serial2',
    '$price', '$supplier', '$purchase', '$warranty', '$size1' ,'$size2', '$hostname', '$ram_type', '$ram_size', '$storage_units1', '$storage_units2',
    '$inv_no', '$po_no', '$dr_no', '$rf_no', '$useful_life', '$user_role')";

    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        // After successfully adding the device, update table_devices
        $update_device_query = "
            UPDATE table_devices
            SET request_type = 1
            WHERE device_name = '$its_device'
        ";

        // Execute the update query for the request_type
        if (mysqli_query($conn, $update_device_query)) {
            // Log activity if update is successful
            logUserActivity(
                $_SESSION['id'],
                $_SESSION['email'],
                'Added device: ' . $its_device . ' Serial: ' . $serial . ' Brand: ' . $brand . ' Model: ' . $model,
                session_id()
            );

            echo json_encode([
                'status'  => 200,
                'message' => 'Device Added Successfully',
            ]);
        } else {
            echo json_encode([
                'status'  => 500,
                'message' => 'Device Added but Failed to Update table_devices. Error: ' . mysqli_error($conn),
            ]);
        }
    } else {
        echo json_encode([
            'status'  => 500,
            'message' => 'Device Not Added. Error: ' . mysqli_error($conn),
        ]);
    }
    exit;
}

//////////////////////////////////////////// UPDATE INVENTORY  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['update_device'])) {
    // CSRF validation
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo json_encode(['status' => 403, 'message' => 'Invalid CSRF token']);
        exit();
    }

    // Sanitize input
    $id               = mysqli_real_escape_string($conn, $_POST['id']);
    $device_selection = mysqli_real_escape_string($conn, $_POST['device_selection'] ?? '');
    $its_device       = mysqli_real_escape_string($conn, $_POST['its_device'] ?? '');
    $brand            = mysqli_real_escape_string($conn, $_POST['brand'] ?? '');
    $model            = mysqli_real_escape_string($conn, $_POST['model'] ?? '');
    $serial           = mysqli_real_escape_string($conn, $_POST['serial'] ?? '');
    $mac              = mysqli_real_escape_string($conn, $_POST['mac'] ?? '');
    $location         = mysqli_real_escape_string($conn, $_POST['location'] ?? '');
    $os               = mysqli_real_escape_string($conn, $_POST['os'] ?? '');
    $product          = mysqli_real_escape_string($conn, $_POST['product'] ?? '');
    $status           = mysqli_real_escape_string($conn, $_POST['status'] ?? '');
    $remarks          = mysqli_real_escape_string($conn, $_POST['remarks'] ?? '');

    $inv_no      = mysqli_real_escape_string($conn, $_POST['inv_no'] ?? '');
    $po_no       = mysqli_real_escape_string($conn, $_POST['po_no'] ?? '');
    $dr_no       = mysqli_real_escape_string($conn, $_POST['dr_no'] ?? '');
    $rf_no       = mysqli_real_escape_string($conn, $_POST['rf_no'] ?? '');
    $useful_life = mysqli_real_escape_string($conn, $_POST['useful_life'] ?? '');
    $pc_set_name = mysqli_real_escape_string($conn, $_POST['pc_set_name'] ?? '');

    // Ensure correct values are passed for borrow status and mark_borrowed
    $is_borrowed   = isset($_POST['is_borrowed']) ? mysqli_real_escape_string($conn, $_POST['is_borrowed']) : null;
    $mark_borrowed = isset($_POST['mark_borrowed']) ? mysqli_real_escape_string($conn, $_POST['mark_borrowed']) : null;

    // Ensure borrower details are handled correctly
    $borrowers_name  = isset($_POST['borrowers_name']) ? mysqli_real_escape_string($conn, $_POST['borrowers_name']) : null;
    $borrowers_email = isset($_POST['borrowers_email']) ? mysqli_real_escape_string($conn, $_POST['borrowers_email']) : null;

    // Prepare the update query
    $query = "UPDATE `table_inventory` SET
                `device_selection`='$device_selection',
                `its_device`='$its_device',
                `brand`='$brand',
                `model`='$model',
                `serial`='$serial',
                `mac`='$mac',
                `location`='$location',
                `os`='$os',
                `product`='$product',
                `status`='$status',
                `remarks`='$remarks',

                `inv_no`='$inv_no',
                `po_no`='$po_no',
                `dr_no`='$dr_no',
                `rf_no`='$rf_no',
                `useful_life`='$useful_life',
                `pc_set_name`='$pc_set_name'
                ";

    // If 'Active' status, update `is_borrowed`, `mark_borrowed`, `borrowers_name`, and `borrowers_email`
    if ($status === 'Active') {
        if ($is_borrowed === '0' && $mark_borrowed === '0') {
            // Set `mark_borrowed` and `is_borrowed` to 0 and set borrower details to null when the status is Active
            $query .= ", `is_borrowed`='0', `mark_borrowed`='0', `borrowers_name`=NULL, `borrowers_email`=NULL";
        } else {
            // If status is 'Active' but other values are set, keep them
            $query .= ", `is_borrowed`='$is_borrowed', `mark_borrowed`='$mark_borrowed', `borrowers_name`='$borrowers_name', `borrowers_email`='$borrowers_email'";
        }
    }

    // If borrow status is not Active, update borrower details as normal
    if ($status !== 'Active') {
        $query .= ", `borrowers_name`='$borrowers_name', `borrowers_email`='$borrowers_email'";
    }

    $query .= " WHERE id = '$id'";

    // Execute the update query
    $query_run = mysqli_query($conn, $query);

    // Handle query success/failure
    if ($query_run) {
        // If status is 'Active' and is_borrowed is 0, update the `request_type` in table_devices
        if ($status === 'Active' && $is_borrowed === '0') {
            $updateDevicesQuery = "UPDATE `table_devices` SET `request_type` = '1' WHERE `device_name` = '$its_device'";
            $updateDevicesRun   = mysqli_query($conn, $updateDevicesQuery);

            if (! $updateDevicesRun) {
                echo json_encode(['status' => 500, 'message' => 'Device updated in inventory, but failed to update table_devices. Error: ' . mysqli_error($conn)]);
                exit();
            }
        }

        logUserActivity(
            $_SESSION['id'],
            $_SESSION['email'],
            'Update device: ' . $its_device . ' Serial: ' . $serial . ' Brand: ' . $brand . ' Model: ' . $model,
            session_id(),
            oldValue: $status,
            newValue: $status
        );

        echo json_encode(['status' => 200, 'message' => 'Device updated successfully']);
    } else {
        echo json_encode(['status' => 500, 'message' => 'Device not updated. Error: ' . mysqli_error($conn)]);
    }
    exit;
}

//////////////////////////////////////////// ADD LOCATION || CATEGORY.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['save_location'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    $building = mysqli_real_escape_string($conn, $_POST['building']);
    $floor    = mysqli_real_escape_string($conn, $_POST['floor']);
    $room     = mysqli_real_escape_string($conn, $_POST['room']);

    $location           = "SELECT * FROM table_location WHERE building = '$building' AND floor = '$floor' AND room = '$room'";
    $location_query_run = mysqli_query($conn, $location);

    if (mysqli_num_rows($location_query_run) > 0) {
        $res = [
            'status'  => 422,
            'message' => 'Location already exists',
        ];
        echo json_encode($res);
        return;
    } else {
        $stmt = $conn->prepare("INSERT INTO table_location (building, floor, room) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $building, $floor, $room);

        if ($stmt->execute()) {
            logUserActivity(
                $_SESSION['id'],
                $_SESSION['email'],
                'Added Location: ' . $building . ' Floor: ' . $floor . ' Room: ' . $room,
                session_id()
            );

            $res = [
                'status'  => 200,
                'message' => 'Location added successfully',
            ];
        } else {
            $res = [
                'status'  => 500,
                'message' => 'Location not added. Error: ' . $stmt->error,
            ];
        }
        $stmt->close();
        echo json_encode($res);
    }
    exit;
}

//////////////////////////////////////////// UPDATE ROLE || CATEGORY  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['update_role'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    $id     = mysqli_real_escape_string($conn, $_POST['id']);
    $role   = mysqli_real_escape_string($conn, $_POST['role']);
    $status = 'Active';

    // Check if record exists
    $check_query     = "SELECT * FROM `table_user_role` WHERE id = '$id' LIMIT 1";
    $check_query_run = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        $query     = "UPDATE `table_user_role` SET `role`='$role', `status`='$status' WHERE id = '$id'";
        $query_run = mysqli_query($conn, $query);

        if (mysqli_affected_rows($conn) > 0) {
            logUserActivity($_SESSION['id'], $_SESSION['email'], 'Updated role', session_id(), $status, $role);
            $res = [
                'status'  => 200,
                'message' => 'Role updated successfully',
            ];
        } else {
            $res = [
                'status'  => 500,
                'message' => 'No changes made as the new values match the existing data.',
            ];
        }
    } else {
        $res = [
            'status'  => 404,
            'message' => 'Record not found for the provided ID.',
        ];
    }

    echo json_encode($res);
    exit;
}

//////////////////////////////////////////// UPDATE LOCATION || CATEGORY.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['update_location'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    $id       = mysqli_real_escape_string($conn, $_POST['id']);
    $building = mysqli_real_escape_string($conn, $_POST['building'] ?? '');
    $floor    = mysqli_real_escape_string($conn, $_POST['floor'] ?? '');
    $room     = mysqli_real_escape_string($conn, $_POST['room'] ?? '');
    $status   = 'Active';

    $check_query     = "SELECT * FROM `table_location` WHERE id = '$id'";
    $check_query_run = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        $query     = "UPDATE `table_location` SET `building`='$building', `floor`='$floor', `room`='$room', `status`='$status' WHERE id = '$id'";
        $query_run = mysqli_query($conn, $query);

        if (mysqli_affected_rows($conn) > 0) {
            $res = [
                'status'  => 200,
                'message' => 'Location updated successfully',
            ];
        } else {
            $res = [
                'status'  => 500,
                'message' => 'No changes made as the new values match the existing data.',
            ];
        }
    } else {
        $res = [
            'status'  => 404,
            'message' => 'Record not found for the provided ID.',
        ];
    }

    echo json_encode($res);
    exit;
}

//////////////////////////////////////////// UPDATE DEVICES || CATEGORY.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['update_category_device'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    $id          = mysqli_real_escape_string($conn, $_POST['id']);
    $device_name = mysqli_real_escape_string($conn, $_POST['device_name'] ?? '');
    $status      = 'Active';

    $check_query     = "SELECT * FROM `table_devices` WHERE id = '$id'";
    $check_query_run = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        $query     = "UPDATE `table_devices` SET `device_name`='$device_name', `status`='$status' WHERE id = '$id'";
        $query_run = mysqli_query($conn, $query);

        if (mysqli_affected_rows($conn) > 0) {
            $res = [
                'status'  => 200,
                'message' => 'Devices updated successfully',
            ];
        } else {
            $res = [
                'status'  => 500,
                'message' => 'No changes made as the new values match the existing data.',
            ];
        }
    } else {
        $res = [
            'status'  => 404,
            'message' => 'Record not found for the provided ID.',
        ];
    }

    echo json_encode($res);
    exit;
}

//////////////////////////////////////////// UPDATE CONSUMABLE || CATEGORY.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['update_category_consumable'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    $id          = mysqli_real_escape_string($conn, $_POST['id']);
    $consumable = mysqli_real_escape_string($conn, $_POST['consumable'] ?? '');
    $status      = 'Active';

    $check_query     = "SELECT * FROM `table_consumables` WHERE id = '$id'";
    $check_query_run = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        $query     = "UPDATE `table_consumables` SET `consumable`='$consumable', `status`='$status' WHERE id = '$id'";
        $query_run = mysqli_query($conn, $query);

        if (mysqli_affected_rows($conn) > 0) {
            $res = [
                'status'  => 200,
                'message' => 'Consumable updated successfully',
            ];
        } else {
            $res = [
                'status'  => 500,
                'message' => 'No changes made as the new values match the existing data.',
            ];
        }
    } else {
        $res = [
            'status'  => 404,
            'message' => 'Record not found for the provided ID.',
        ];
    }

    echo json_encode($res);
    exit;
}

//////////////////////////////////////////// UPDATE PERIPHERAL || CATEGORY.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['update_category_peripheral'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    $id          = mysqli_real_escape_string($conn, $_POST['id']);
    $peripheral = mysqli_real_escape_string($conn, $_POST['peripheral'] ?? '');
    $status      = 'Active';

    $check_query     = "SELECT * FROM `table_peripherals` WHERE id = '$id'";
    $check_query_run = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        $query     = "UPDATE `table_peripherals` SET `peripheral`='$peripheral', `status`='$status' WHERE id = '$id'";
        $query_run = mysqli_query($conn, $query);

        if (mysqli_affected_rows($conn) > 0) {
            $res = [
                'status'  => 200,
                'message' => 'Peripheral updated successfully',
            ];
        } else {
            $res = [
                'status'  => 500,
                'message' => 'No changes made as the new values match the existing data.',
            ];
        }
    } else {
        $res = [
            'status'  => 404,
            'message' => 'Record not found for the provided ID.',
        ];
    }

    echo json_encode($res);
    exit;
}

//////////////////////////////////////////// UPDATE CONSUMABLE || PERIPHERALS-CONSUMABLE.PHP  //////////////////////////////////////////////////////////////////////////

// WORKING
if (isset($_POST['update_consumable'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit();
    }

    $id              = mysqli_real_escape_string($conn, $_POST['id']);
    $consumable      = mysqli_real_escape_string($conn, $_POST['consumable'] ?? '');
    $brand           = mysqli_real_escape_string($conn, $_POST['brand'] ?? '');
    $model           = mysqli_real_escape_string($conn, $_POST['model'] ?? '');
    $quantity        = mysqli_real_escape_string($conn, $_POST['quantity'] ?? '');
    $location        = mysqli_real_escape_string($conn, $_POST['location'] ?? '');
    $accountable     = mysqli_real_escape_string($conn, $_POST['accountable'] ?? '');
    $department      = mysqli_real_escape_string($conn, $_POST['department'] ?? '');
    $date_requested  = mysqli_real_escape_string($conn, $_POST['date_requested'] ?? '');

    $check_query     = "SELECT * FROM `table_consumable` WHERE id = '$id'";
    $check_query_run = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        $query     = "UPDATE `table_consumable` SET `consumable`='$consumable', `brand`='$brand', `model`='$model', `quantity`='$quantity', `location`='$location', `accountable`='$accountable', `location`='$location', `department`='$department' , `date_requested`='$date_requested' WHERE id = '$id'";
        $query_run = mysqli_query($conn, $query);

        if (mysqli_affected_rows($conn) > 0) {
            $res = [
                'status'  => 200,
                'message' => 'Consumable updated successfully',
            ];
        } else {
            $res = [
                'status'  => 500,
                'message' => 'No changes made as the new values match the existing data.',
            ];
        }
    } else {
        $res = [
            'status'  => 404,
            'message' => 'Record not found for the provided ID.',
        ];
    }

    echo json_encode($res);
    exit;
}

//////////////////////////////////////////// UPDATE BORROWERS || CATEGORY.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['update_borrowers'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    $id         = mysqli_real_escape_string($conn, $_POST['id']);
    $firstname  = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname   = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $status     = 'Active';

    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $res = [
            'status'  => 422,
            'message' => 'Invalid email format.',
        ];
        echo json_encode($res);
        exit;
    }

    $check_query     = "SELECT * FROM `table_borrowers_users` WHERE id = '$id'";
    $check_query_run = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        $query     = "UPDATE table_borrowers_users SET firstname='$firstname', lastname='$lastname', email='$email', department='$department',  status='$status' WHERE id='$id'";
        $query_run = mysqli_query($conn, $query);

        if (mysqli_affected_rows($conn) > 0) {
            $res = [
                'status'  => 200,
                'message' => 'Borrowers updated successfully',
                'data'    => [
                    'firstname' => $firstname,
                    'lastname'  => $lastname,
                    'email'     => $email,
                    'status'    => $status,
                ],
            ];
        } else {
            $res = [
                'status'  => 500,
                'message' => 'No changes made as the new values match the existing data.',
            ];
        }
    } else {
        $res = [
            'status'  => 404,
            'message' => 'Record not found for the provided ID.',
        ];
    }
    echo json_encode($res);
    exit;
}

//////////////////////////////////////////// LOGOUT  //////////////////////////////////////////////////////////////////////////

if (isset($_GET['logout'])) {
    // Log the user activity before destroying the session
    logUserActivity($_SESSION['id'], $_SESSION['email'], 'Logged out', session_id());

    // Destroy the session and unset session variables
    session_destroy();
    unset($_SESSION['id']);
    unset($_SESSION['firstname']);
    unset($_SESSION['email']);
    unset($_SESSION['user_role']);

    // Redirect to login page
    header('Location: ../login.php');
    exit();
}

//////////////////////////////////////////// DEVICE REQUEST || REQUEST.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['devUpdateRequest'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit();
    }

    // Check if required fields are set and not empty
    if (empty($_POST['borrowers_email']) || empty($_POST['location'])) {
        $res = [
            'status'  => 400,
            'message' => 'Please fill in all required fields: Email and Location',
        ];
        echo json_encode($res);
        exit();
    }

    // Proceed with the update after validation
    header('Content-Type: application/json');
    $id              = mysqli_real_escape_string($conn, $_POST['id']);
    $location        = mysqli_real_escape_string($conn, $_POST['location'] ?? '');
    $selection       = mysqli_real_escape_string($conn, $_POST['selection'] ?? '');
    $borrowers_name  = mysqli_real_escape_string($conn, $_POST['borrowers_name']);
    $borrowers_email = mysqli_real_escape_string($conn, $_POST['borrowers_email']);
    $borrowers_date  = mysqli_real_escape_string($conn, $_POST['borrowers_date']);
    $status          = "Issued";
    $is_borrowed     = 1;
    $mark_borrowed   = 1;

    $query = "UPDATE `table_inventory` SET `location`='$location', `borrowers_name`='$borrowers_name',
     `borrowers_date`='$borrowers_date', `borrowers_email`='$borrowers_email', `status`='$status',
     `is_borrowed`='$is_borrowed', `mark_borrowed`='$mark_borrowed' WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        $res = [
            'status'  => 200,
            'message' => 'Requested Successfully',
        ];
    } else {
        $res = [
            'status'  => 500,
            'message' => 'Error, Please Try Again. Error: ' . mysqli_error($conn),
        ];
    }
    echo json_encode($res);
    exit;
}

//////////////////////////////////////////// ISSUED DEVICE TAB || REQUEST.PHP  //////////////////////////////////////////////////////////////////////////

// device Issued update request //category.php
if (isset($_POST['devUpdateIssuedRequest'])) {
    header('Content-Type: application/json');

    // Use isset() to handle missing variables and prevent errors
    $id                      = isset($_POST['id']) ? mysqli_real_escape_string($conn, $_POST['id']) : '';
    $location                = isset($_POST['location']) ? mysqli_real_escape_string($conn, $_POST['location']) : '';
    $borrowers_name          = isset($_POST['borrowers_name']) ? mysqli_real_escape_string($conn, $_POST['borrowers_name']) : '';
    $borrowers_email         = isset($_POST['borrowers_email']) ? mysqli_real_escape_string($conn, $_POST['borrowers_email']) : '';
    $borrowers_returned_date = isset($_POST['borrowers_returned_date']) ? mysqli_real_escape_string($conn, $_POST['borrowers_returned_date']) : '';
    $status                  = isset($_POST['status']) ? mysqli_real_escape_string($conn, $_POST['status']) : '';

    $query = "UPDATE `table_inventory` SET `location`='$location', `borrowers_name`='$borrowers_name',
     `borrowers_returned_date`='$borrowers_returned_date', `borrowers_email`='$borrowers_email', `status`='$status' WHERE id = '$id'";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        // Fixed undefined variable error by using $borrowers_returned_date instead of $borrowers_date
        logUserActivity($_SESSION['id'], $_SESSION['email'], 'Update Location: ' . $location . ' Name: ' . $borrowers_name . ' Date: ' . $borrowers_returned_date . ' Status: ' . $status, session_id());

        $res = [
            'status'  => 200,
            'message' => 'Requested Successfully',
        ];
        echo json_encode($res);
    } else {
        error_log("MySQL Error: " . mysqli_error($conn));

        $res = [
            'status'  => 500,
            'message' => 'Error, Please Try Again. Error: ' . mysqli_error($conn),
        ];
        echo json_encode($res);
    }

    exit;
}
//////////////////////////////////////////// REPAIR || REPAIR.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['update_repair'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    header('Content-Type: application/json');

    $id      = isset($_POST['id']) ? mysqli_real_escape_string($conn, $_POST['id']) : '';
    $remarks = isset($_POST['remarks']) ? mysqli_real_escape_string($conn, $_POST['remarks']) : '';
    $status  = isset($_POST['status']) ? mysqli_real_escape_string($conn, $_POST['status']) : '';

    $query     = "UPDATE `table_inventory` SET `remarks`='$remarks', `status`='$status' WHERE id = '$id'";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        // Fixed undefined variable error by using $borrowers_returned_date instead of $borrowers_date
        // logUserActivity($_SESSION['id'], $_SESSION['email'], 'Update Location: ' . $location . ' Name: ' . $borrowers_name . ' Date: ' . $borrowers_returned_date . ' Status: ' . $status, session_id());

        $res = [
            'status'  => 200,
            'message' => 'Requested Successfully',
        ];
        echo json_encode($res);
    } else {
        error_log("MySQL Error: " . mysqli_error($conn));

        $res = [
            'status'  => 500,
            'message' => 'Error, Please Try Again. Error: ' . mysqli_error($conn),
        ];
        echo json_encode($res);
    }

    exit;
}

//////////////////////////////////////////// ADD CONSUMABLE || PERIPHERALS-CONSUMABLE.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['save_consumable_periherals'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    // $id              = mysqli_real_escape_string($conn, $_POST['id']);
    $consumable      = mysqli_real_escape_string($conn, $_POST['consumable'] ?? '');
    $brand           = mysqli_real_escape_string($conn, $_POST['brand'] ?? '');
    $model           = mysqli_real_escape_string($conn, $_POST['model'] ?? '');
    $quantity        = mysqli_real_escape_string($conn, $_POST['quantity'] ?? '');
    $location        = mysqli_real_escape_string($conn, $_POST['location'] ?? '');
    $accountable     = mysqli_real_escape_string($conn, $_POST['accountable'] ?? '');
    $department      = mysqli_real_escape_string($conn, $_POST['department'] ?? '');
    $date_requested  = mysqli_real_escape_string($conn, $_POST['date_requested'] ?? '');


    // Check if the connection is established
    if (! $conn) {
        error_log("Database connection failed: " . mysqli_connect_error());
        $res = [
            'status'  => 500,
            'message' => 'Database connection failed',
        ];
        echo json_encode($res);
        exit();
    }

    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO table_consumable (consumable, brand, model, quantity, date_requested ) VALUES (?, ?, ?, ?, ?)");

    // Check if prepare was successful
    if ($stmt === false) {
        error_log("Prepare statement failed: " . $conn->error);
        $res = [
            'status'  => 500,
            'message' => 'Prepare statement failed',
        ];
        echo json_encode($res);
        exit();
    }

    // Bind the parameters
    if (! $stmt->bind_param("sssss", $consumable, $brand, $model, $quantity, $date_requested)) {
        error_log("Binding parameters failed: " . $stmt->error);
        $res = [
            'status'  => 500,
            'message' => 'Binding parameters failed',
        ];
        echo json_encode($res);
        exit();
    }

    // Execute the statement
    if ($stmt->execute()) {
        logUserActivity($_SESSION['id'], $_SESSION['email'], 'Set Consumable: ' . $consumable . ' Name: ' . $accountable . ' Brand: ' . $brand . ' model: ' . $model . ' location: ' . $location, session_id());
        $res = [
            'status'  => 200,
            'message' => 'Data added successfully',
        ];
    } else {
        error_log("Execute failed: " . $stmt->error);
        $res = [
            'status'  => 500,
            'message' => 'Execute failed: ' . $stmt->error,
        ];
    }

    // Close the statement
    $stmt->close();

    // Send response
    echo json_encode($res);
    exit();
}

//////////////////////////////////////////// ADD PERIPHERAL || PERIPHERALS-CONSUMABLE.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['add_peripheral'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo json_encode(['status' => 403, 'message' => 'Invalid CSRF token']);
        exit();
    }

    $peripheral = $_POST['peripheral'] ?? '';
    $brand = $_POST['brand'] ?? '';
    $model = $_POST['model'] ?? '';
    $measure = $_POST['measure'] ?? '';
    $measurement = $_POST['measurement'] ?? '';
    $date_requested = $_POST['date_requested'] ?? '';

    $stmt = $conn->prepare("INSERT INTO table_peripheral (peripheral, brand, model, measure, measurement, date_requested) VALUES (?, ?, ?, ?, ?, ?)");

    if ($stmt) {
        $stmt->bind_param("ssssss", $peripheral, $brand, $model, $measure, $measurement, $date_requested);
        if ($stmt->execute()) {
            echo json_encode(['status' => 200, 'message' => 'Data added successfully']);
        } else {
            echo json_encode(['status' => 500, 'message' => 'Database error: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['status' => 500, 'message' => 'SQL prepare error']);
    }
    exit();
}

//////////////////////////////////////////// ADD BORROWERS || CATEGORY.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['add_borrowers'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    $id         = mysqli_real_escape_string($conn, $_POST['id']);
    $firstname  = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname   = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    // $status     = mysqli_real_escape_string($conn, $_POST['status']);

    $check_email_query     = "SELECT * FROM table_borrowers_users WHERE email='$email'";
    $check_email_query_run = mysqli_query($conn, $check_email_query);

    if (mysqli_num_rows($check_email_query_run) > 0) {
        $res = [
            'status'  => 422,
            'message' => 'Email already exists',
        ];
        echo json_encode($res);
        return;
    } else {
        $query = "INSERT INTO table_borrowers_users (id, firstname, lastname, email, department)
                  VALUES ('$id', '$firstname', '$lastname', '$email', '$department')";

        $query_run = mysqli_query($conn, $query);

        if ($query_run) {
            logUserActivity($_SESSION['id'], $_SESSION['email'], 'Added Borrower: ' . $firstname . ' ' . $lastname, session_id());

            $res = [
                'status'  => 200,
                'message' => 'Borrower added successfully',
            ];
            echo json_encode($res);
            return;
        } else {
            $res = [
                'status'  => 500,
                'message' => 'Borrower not added. Error: ' . mysqli_error($conn),
            ];
            error_log($res['message']);
            echo json_encode($res);
            return;
        }
    }
}

//////////////////////////////////////////// ADD ROLE || CATEGORY.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['add_role'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    $role   = mysqli_real_escape_string($conn, $_POST['role']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $query     = "INSERT INTO table_user_role (role, status) VALUES ('$role', '$status')";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        // logUserActivity($_SESSION['id'], $_SESSION['email'], 'Added Borrower: ' .$firstname. ' ' .$lastname, session_id());

        $res = [
            'status'  => 200,
            'message' => 'Role added successfully',
        ];
        echo json_encode($res);
        return;
    } else {
        $res = [
            'status'  => 500,
            'message' => 'Role not added. Error: ' . mysqli_error($conn),
        ];
        error_log($res['message']);
        echo json_encode($res);
        return;
    }
}

//////////////////////////////////////////// ADD DEVICE || CATEGORY.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['add_device_category'])) {

    $user_role = $_SESSION['user_role'];

    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    // Process the form data
    $device_name = mysqli_real_escape_string($conn, $_POST['device_name']);

    // Make sure $status is wrapped in quotes for proper insertion (if it's a string column)
    $query     = "INSERT INTO table_devices (device_name, user_role) VALUES ('$device_name', '$user_role')";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        $res = [
            'status'  => 200,
            'message' => 'Device added successfully',
        ];
        echo json_encode($res);
        return;
    } else {
        $res = [
            'status'  => 500,
            'message' => 'Device not added. Error: ' . mysqli_error($conn),
        ];
        error_log($res['message']);
        echo json_encode($res);
        return;
    }
}

//////////////////////////////////////////// ADD CONSUMABLE || CATEGORY.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['add_consumable_category'])) {

    $user_role = $_SESSION['user_role'];

    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    // Process the form data
    $consumable = mysqli_real_escape_string($conn, $_POST['consumable']);

    // Make sure $status is wrapped in quotes for proper insertion (if it's a string column)
    $query     = "INSERT INTO table_consumables (consumable, user_role) VALUES ('$consumable', '$user_role')";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        $res = [
            'status'  => 200,
            'message' => 'Consumable added successfully',
        ];
        echo json_encode($res);
        return;
    } else {
        $res = [
            'status'  => 500,
            'message' => 'Consumable not added. Error: ' . mysqli_error($conn),
        ];
        error_log($res['message']);
        echo json_encode($res);
        return;
    }
}

//////////////////////////////////////////// ADD PERIPHERAL || CATEGORY.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['add_peripheral_category'])) {

    $user_role = $_SESSION['user_role'];

    // Check CSRF token validity
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    // Process the form data
    $peripheral = mysqli_real_escape_string($conn, $_POST['peripheral']);

    // Make sure $status is wrapped in quotes for proper insertion (if it's a string column)
    $query     = "INSERT INTO table_peripherals (peripheral, user_role) VALUES ('$peripheral', '$user_role')";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        $res = [
            'status'  => 200,
            'message' => 'Peripheral added successfully',
        ];
        echo json_encode($res);
        return;
    } else {
        $res = [
            'status'  => 500,
            'message' => 'Peripheral not added. Error: ' . mysqli_error($conn),
        ];
        error_log($res['message']);
        echo json_encode($res);
        return;
    }
}

//////////////////////////////////////////// ADD DEPARTMENT || CATEGORY.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['add_department_category'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    // Process the form data
    $department = mysqli_real_escape_string($conn, $_POST['department']);

    // Make sure $status is wrapped in quotes for proper insertion (if it's a string column)
    $query     = "INSERT INTO table_department (department) VALUES ('$department')";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        $res = [
            'status'  => 200,
            'message' => 'Department added successfully',
        ];
        echo json_encode($res);
        return;
    } else {
        $res = [
            'status'  => 500,
            'message' => 'Department not added. Error: ' . mysqli_error($conn),
        ];
        error_log($res['message']);
        echo json_encode($res);
        return;
    }
}

//////////////////////////////////////////// UPDATE DEPARTMENT || CATEGORY.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['update_department'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit(); // Stop further execution
    }

    $id         = mysqli_real_escape_string($conn, $_POST['id']);
    $department = mysqli_real_escape_string($conn, $_POST['department'] ?? '');
    $status = 'Active';

    $check_query     = "SELECT * FROM `table_department` WHERE id = '$id'";
    $check_query_run = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        $query     = "UPDATE `table_department` SET `department`='$department', `status`='$status'  WHERE id = '$id'";
        $query_run = mysqli_query($conn, $query);

        if (mysqli_affected_rows($conn) > 0) {
            $res = [
                'status'  => 200,
                'message' => 'Department updated successfully',
            ];
        } else {
            $res = [
                'status'  => 500,
                'message' => 'No changes made as the new values match the existing data.',
            ];
        }
    } else {
        $res = [
            'status'  => 404,
            'message' => 'Record not found for the provided ID.',
        ];
    }

    echo json_encode($res);
    exit;
}

//////////////////////////////////////////// RESET PASSWORD || RESET_PASSWORD.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['reset_password'])) {
    $user_id          = $_SESSION['id']; // Assuming the user is logged in and their ID is stored in the session
    $new_password     = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    if ($new_password === $confirm_password) {
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update the password in the database
        $query = "UPDATE table_users SET password='$hashed_password' WHERE id='$user_id'";
        if (mysqli_query($conn, $query)) {
            $res = [
                'status'  => 200,
                'message' => 'Password reset successfully',
            ];
        } else {
            $res = [
                'status'  => 500,
                'message' => 'Failed to reset password',
            ];
        }
    } else {
        $res = [
            'status'  => 400,
            'message' => 'Passwords do not match',
        ];
    }

    echo json_encode($res);
    exit;
}

//////////////////////////////////////////// ADD STUDENTS || STUDENTS.PHP  //////////////////////////////////////////////////////////////////////////

if (isset($_POST['add_students'])) {
    // Check CSRF token validity
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit();
    }

    $id        = mysqli_real_escape_string($conn, $_POST['id']);
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname  = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $status    = mysqli_real_escape_string($conn, $_POST['status']);

    $check_email_query     = "SELECT * FROM table_borrowers_users WHERE email='$email'";
    $check_email_query_run = mysqli_query($conn, $check_email_query);

    if (mysqli_num_rows($check_email_query_run) > 0) {
        $res = [
            'status'  => 422,
            'message' => 'Email already exists',
        ];
        echo json_encode($res);
        return;
    } else {
        $query = "INSERT INTO table_borrowers_users (id, firstname, lastname, email, status)
                  VALUES ('$id', '$firstname', '$lastname', '$email', '$status')";

        $query_run = mysqli_query($conn, $query);

        if ($query_run) {

            $res = [
                'status'  => 200,
                'message' => 'Borrower added successfully',
            ];
            echo json_encode($res);
            return;
        } else {
            $res = [
                'status'  => 500,
                'message' => 'Borrower not added. Error: ' . mysqli_error($conn),
            ];
            error_log($res['message']);
            echo json_encode($res);
            return;
        }
    }
}

///////////////////////////////////////////////////  ALL USER  ///////////////////////////////////////////////////

if (isset($_POST['update_all_inventory'])) {
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $res = [
            'status'  => 403,
            'message' => 'Invalid CSRF token',
        ];
        echo json_encode($res);
        exit();
    }

    $id                    = mysqli_real_escape_string($conn, $_POST['id']);
    $its_device            = mysqli_real_escape_string($conn, $_POST['its_device'] ?? '');
    $brand                 = mysqli_real_escape_string($conn, $_POST['brand'] ?? '');
    $model                 = mysqli_real_escape_string($conn, $_POST['model'] ?? '');
    $serial                = mysqli_real_escape_string($conn, $_POST['serial'] ?? '');
    $location              = mysqli_real_escape_string($conn, $_POST['location'] ?? '');
    $status                = mysqli_real_escape_string($conn, $_POST['status'] ?? '');
    $warranty              = mysqli_real_escape_string($conn, $_POST['warranty'] ?? '');
    $borrowers_name        = mysqli_real_escape_string($conn, $_POST['borrowers_name'] ?? '');
    $borrowers_email       = mysqli_real_escape_string($conn, $_POST['borrowers_email'] ?? '');
    $borrowers_date        = mysqli_real_escape_string($conn, $_POST['borrowers_date'] ?? '');
    $borrowers_return_date = mysqli_real_escape_string($conn, $_POST['borrowers_return_date'] ?? '');

    error_log("Updating Inventory ID: $id with Data: $its_device, $brand, $model, $serial, $location, $status, $warranty, $borrowers_name, $borrowers_email, $borrowers_date, $borrowers_return_date");

    $query = "UPDATE `table_inventory` SET
                `its_device`='$its_device',
                `brand`='$brand',
                `model`='$model',
                `serial`='$serial',
                `location`='$location',
                `status`='$status',
                `warranty`='$warranty',
                `borrowers_name`='$borrowers_name',
                `borrowers_email`='$borrowers_email',
                `borrowers_date`='$borrowers_date',
                `borrowers_returned_date`='$borrowers_return_date' WHERE id = '$id'";

    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        $res = [
            'status'  => 200,
            'message' => 'Device updated successfully',
        ];
        echo json_encode($res);
    } else {
        error_log("Error updating device: " . mysqli_error($conn));

        $res = [
            'status'  => 500,
            'message' => 'Device not updated. Error: ' . mysqli_error($conn),
        ];
        echo json_encode($res);
    }
    exit;
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////

if (isset($_POST['save_fts_inventory'])) {
    // Validate CSRF token
    if (! isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo json_encode(['status' => 403, 'message' => 'Invalid CSRF token']);
        exit();
    }

    // Collect and validate input
    $requiredFields = ['its_device', 'brand', 'model', 'serial', 'location'];
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            echo json_encode(['status' => 400, 'message' => "The field '$field' is required."]);
            exit();
        }
    }

    // Escape inputs
    $fts_device = mysqli_real_escape_string($conn, $_POST['its_device']);
    $brand      = mysqli_real_escape_string($conn, $_POST['brand']);
    $model      = mysqli_real_escape_string($conn, $_POST['model']);
    $serial     = mysqli_real_escape_string($conn, $_POST['serial']);
    $location   = mysqli_real_escape_string($conn, $_POST['location']);
    $status     = mysqli_real_escape_string($conn, $_POST['status'] ?? '');
    $price      = mysqli_real_escape_string($conn, $_POST['price'] ?? 0);
    $supplier   = mysqli_real_escape_string($conn, $_POST['supplier'] ?? '');
    $purchase   = mysqli_real_escape_string($conn, $_POST['purchase'] ?? null);
    $warranty   = mysqli_real_escape_string($conn, $_POST['warranty'] ?? null);
    $user_role  = mysqli_real_escape_string($conn, $_SESSION['user_role'] ?? null);

    // Prepare query
    $query = "INSERT INTO table_inventory (its_device, brand, model, serial, location, status, price, supplier, purchase, warranty, user_role)
              VALUES ('$fts_device', '$brand', '$model', '$serial', '$location', '$status', '$price', '$supplier', '$purchase', '$warranty', '$user_role')";

    if (mysqli_query($conn, $query)) {
        // Include user role in the response
        echo json_encode([
            'status'    => 200,
            'message'   => 'Device added successfully.',
            'user_role' => $user_role, // Return the user role
        ]);
    } else {
        echo json_encode(['status' => 500, 'message' => 'Error: ' . mysqli_error($conn)]);
    }

    exit();
}

////////////////////////////////////////////////  PC BUILD  ////////////////////////////////////////////////////////

if (isset($_POST['set_PcName'])) {

    $inv         = $_POST['inv_no'] ?? '';
    $po          = $_POST['po_no'] ?? '';
    $dr          = $_POST['dr_no'] ?? '';
    $rf          = $_POST['rf_no'] ?? '';
    $useful      = $_POST['useful'] ?? '';
    $pc_set_name = $_POST['pc_set_name'] ?? '';

    $monitor_id     = $_POST['monitor_id'] ?? '';
    $system_unit_id = $_POST['system_unit_id'] ?? '';
    $keyboard_id    = $_POST['keyboard_id'] ?? '';
    $mouse_id       = $_POST['mouse_id'] ?? '';
    $avr_id         = $_POST['avr_id'] ?? '';

    if (empty($inv) || empty($po) || empty($dr) || empty($rf) || empty($useful) || empty($pc_set_name)) {
        $response['message'] = 'All fields are required.';
        echo json_encode($response);
        exit;
    }

    mysqli_begin_transaction($conn);

    try {
        $query = "UPDATE table_inventory SET inv_no = ?, po_no = ?, dr_no = ?, rf_no = ?, useful_life = ?, pc_set_name = ? WHERE id = ?";
        $stmt  = $conn->prepare($query);

        // Update Monitor
        if (! empty($monitor_id)) {
            $stmt->bind_param('ssssssi', $inv, $po, $dr, $rf, $useful, $pc_set_name, $monitor_id);
            $stmt->execute();
        }

        // Update System Unit
        if (! empty($system_unit_id)) {
            $stmt->bind_param('ssssssi', $inv, $po, $dr, $rf, $useful, $pc_set_name, $system_unit_id);
            $stmt->execute();
        }

        // Update Keyboard
        if (! empty($keyboard_id)) {
            $stmt->bind_param('ssssssi', $inv, $po, $dr, $rf, $useful, $pc_set_name, $keyboard_id);
            $stmt->execute();
        }

        // Update Mouse
        if (! empty($mouse_id)) {
            $stmt->bind_param('ssssssi', $inv, $po, $dr, $rf, $useful, $pc_set_name, $mouse_id);
            $stmt->execute();
        }

        // Update AVR
        if (! empty($avr_id)) {
            $stmt->bind_param('ssssssi', $inv, $po, $dr, $rf, $useful, $pc_set_name, $avr_id);
            $stmt->execute();
        }

        mysqli_commit($conn);

        $response['success'] = true;
        $response['message'] = 'Devices successfully updated!';
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $response['success'] = false;
        $response['message'] = 'Error: ' . $e->getMessage();
    }

    echo json_encode($response);
    exit;
}


//////////////////////////////////////////////// UPDATE CLEARANCE ////////////////////////////////////////////////////////

if (isset($_POST['update_borrow_device'])) {
    // Get form data
    $id     = $_POST['id'];
    $status = $_POST['status'];

    // Check for CSRF token (Optional security measure)
    if ($_POST['csrf_token'] != $_SESSION['csrf_token']) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 403, 'message' => 'CSRF token mismatch']);
        exit;
    }

    // Validate required fields
    if (empty($id) || empty($status)) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 422, 'message' => 'Required fields are missing']);
        exit;
    }

    $conn->begin_transaction();

    try {
        // Update table_clearance
        $sql = "UPDATE table_clearance SET status = ? WHERE id = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param('si', $status, $id);
            $stmt->execute();
        } else {
            throw new Exception("Failed to prepare table_clearance update statement");
        }

        // Fetch device_name, device_id, and borrower info from table_clearance
        $get_device_info_query = "SELECT device_name, device_id, borrowers_email, borrowers_name, borrow_date, serial
                                  FROM table_clearance WHERE id = ?";
        if ($stmt = $conn->prepare($get_device_info_query)) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $result      = $stmt->get_result();
            $device_data = $result->fetch_assoc();
            if (! $device_data) {
                throw new Exception("Device data not found for ID: $id");
            }
        } else {
            throw new Exception("Failed to prepare statement to fetch device data");
        }

        $device_name     = $device_data['device_name'];
        $device_id       = $device_data['device_id'];
        $borrowers_email = $device_data['borrowers_email'];
        $borrowers_name  = $device_data['borrowers_name'];
        $borrow_date     = $device_data['borrow_date'];
        $serial          = $device_data['serial'];

        // Notify the property custodian
        $property_query = "SELECT firstname, email FROM table_users WHERE user_role = 'property custodian' AND status = 'active'";
        if ($stmt = $conn->prepare($property_query)) {
            $stmt->execute();
            $result        = $stmt->get_result();
            $property_user = $result->fetch_assoc();
            if (! $property_user) {
                throw new Exception("No active property custodian found");
            }
        } else {
            throw new Exception("Failed to fetch property custodian");
        }

        $custodian_name  = $property_user['firstname'];
        $custodian_email = $property_user['email'];

        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'feucavite.its@gmail.com';
        $mail->Password   = 'jztr kyjn easy vzhy';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('feucavite.its@gmail.com', 'ITS System');
        $mail->addAddress($custodian_email, $custodian_name);
        $mail->addCC($borrowers_email, $borrowers_name);

        $mail->isHTML(true);
        $mail->Subject = "Device Return Notification";
        $mail->Body    = "
            <p>Dear $custodian_name,</p>
            <p>The following device has been updated:</p>
            <ul>
                <li><strong>Device Name:</strong> $device_name</li>
                <li><strong>Serial:</strong> $serial</li>
                <li><strong>Borrower Name:</strong> $borrowers_name</li>
                <li><strong>Borrow Date:</strong> $borrow_date</li>
                <li><strong>Status:</strong> $status</li>
            </ul>
            <p>Please check the inventory system for more details.</p>
            <p>Best regards,<br>ITS Team</p>
        ";

        if (! $mail->send()) {
            throw new Exception("Mailer Error: " . $mail->ErrorInfo);
        }

        // Update table_devices
        $update_request_type_sql = "UPDATE table_devices SET request_type = 1 WHERE device_name = ?";
        if ($stmt = $conn->prepare($update_request_type_sql)) {
            $stmt->bind_param('s', $device_name);
            $stmt->execute();
        } else {
            throw new Exception("Failed to prepare table_devices update statement");
        }

        // Update table_inventory
        $update_inventory_sql = "UPDATE table_inventory
                                        SET status = 'active',
                                            borrowers_name = NULL,
                                            borrowers_email = NULL,
                                            borrowers_date = NULL,
                                            is_borrowed = 0,
                                            mark_borrowed = 0
                                        WHERE id = ?";
        if ($stmt = $conn->prepare($update_inventory_sql)) {
            $stmt->bind_param('i', $device_id);
            $stmt->execute();
        } else {
            throw new Exception("Failed to prepare table_inventory update statement");
        }

        $conn->commit();

        // Fetch updated data from table_clearance
        $updated_query = "SELECT * FROM table_clearance WHERE id = ?";
        if ($stmt = $conn->prepare($updated_query)) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $result       = $stmt->get_result();
            $updated_data = $result->fetch_assoc();

            echo json_encode([
                'status'  => 200,
                'message' => 'Device status updated and email notification sent successfully',
                'data'    => $updated_data,
            ]);
        } else {
            throw new Exception("Failed to fetch updated data from table_clearance");
        }
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['status' => 500, 'message' => $e->getMessage()]);
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }

        $conn->close();
    }
    exit;
}

////////////////////////////////////////////////// REQUEST CONSUMABLE ///////////////////////////////////////////////

if (isset($_POST['request_consumable']) && $_POST['request_consumable'] === "true") {
    // Validate CSRF token
    if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo json_encode(['icon' => 'error', 'message' => 'Invalid CSRF token.']);
        exit;
    }

    // Get and sanitize form data
    $consumableValue = $_POST['consumable_value'];
    $requestor = mysqli_real_escape_string($conn, $_POST['requestor']);
    $quantity = (int)$_POST['quantity']; // Cast quantity as integer
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $dateRequested = $_POST['date_requested'];

    // Validate date format
    if (!DateTime::createFromFormat('Y-m-d', $dateRequested)) {
        echo json_encode(['icon' => 'error', 'message' => 'Invalid date format.']);
        exit;
    }

    // Split the consumableValue and sanitize
    $consumableData = explode('|', $consumableValue);
    if (count($consumableData) < 4) {
        echo json_encode(['icon' => 'error', 'message' => 'Invalid consumable data.']);
        exit;
    }

    // Assign values to variables and sanitize them
    $consumable = mysqli_real_escape_string($conn, $consumableData[1]);
    $brand = mysqli_real_escape_string($conn, $consumableData[2]);
    $model = mysqli_real_escape_string($conn, $consumableData[3]);
    $availableQuantity = (int)$consumableData[4]; // Cast available quantity as integer

    // Check if requested quantity is valid
    if ($quantity > $availableQuantity) {
        echo json_encode(['icon' => 'error', 'message' => 'Requested quantity exceeds available stock.']);
        exit;
    }

    // Use a transaction for consistency
    mysqli_begin_transaction($conn);
    try {
        // Insert request into the requested consumable table
        $insertQuery = "INSERT INTO table_requested_consumable (consumable, requestor, quantity, department, date_requested) 
                        VALUES ('$consumable', '$requestor', '$quantity', '$department', '$dateRequested')";
        if (!mysqli_query($conn, $insertQuery)) {
            throw new Exception('Failed to insert request.');
        }

        // Update inventory: decrease available quantity
        $updateQuery = "UPDATE table_consumable 
                        SET quantity = quantity - $quantity 
                        WHERE id = " . (int)$consumableData[0]; // Use the consumable ID to update
        if (!mysqli_query($conn, $updateQuery)) {
            throw new Exception('Failed to update inventory.');
        }

        mysqli_commit($conn);
        echo json_encode(['icon' => 'success', 'message' => 'Request successfully processed.']);
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo json_encode(['icon' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['icon' => 'error', 'message' => 'Invalid request.']);
}

////////////////////////////////////////////// UPDATE PERIPHERAL ///////////////////////////////////////////////////////

if (isset($_POST['update_peripheral'])) {
    // Clear any output buffers
    if (ob_get_level()) ob_end_clean();

    // Set JSON header
    header('Content-Type: application/json');

    try {
        // Debug: Log the POST data
        error_log("POST data received: " . print_r($_POST, true));

        // Validate CSRF token
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            throw new Exception('Invalid CSRF token');
        }

        // Extract and sanitize inputs
        $id = mysqli_real_escape_string($conn, $_POST['peripheral_id'] ?? '');
        $peripheral = mysqli_real_escape_string($conn, $_POST['peripheral'] ?? '');
        $brand = mysqli_real_escape_string($conn, $_POST['brand'] ?? '');
        $model = mysqli_real_escape_string($conn, $_POST['model'] ?? '');
        $measure = mysqli_real_escape_string($conn, $_POST['measure'] ?? '');
        $measurement = mysqli_real_escape_string($conn, $_POST['measurement'] ?? '');
        $date_requested = mysqli_real_escape_string($conn, $_POST['date_requested'] ?? '');

        // Debug: Log the sanitized values
        error_log("Sanitized values - ID: $id, Peripheral: $peripheral, Brand: $brand, Model: $model");

        // Validate required fields
        if (empty($id)) {
            throw new Exception('Peripheral ID is missing');
        }

        // Construct the SQL query
        $query = "UPDATE table_peripheral 
                 SET peripheral = ?, 
                     brand = ?, 
                     model = ?, 
                     measure = ?, 
                     measurement = ?, 
                     date_requested = ?
                 WHERE id = ?";

        $stmt = $conn->prepare($query);

        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param(
            "ssssssi",
            $peripheral,
            $brand,
            $model,
            $measure,
            $measurement,
            $date_requested,
            $id
        );

        // Debug: Log the query
        error_log("Executing query with ID: $id");

        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }

        // Debug: Log the number of affected rows
        error_log("Affected rows: " . $stmt->affected_rows);

        if ($stmt->affected_rows === 0) {
            throw new Exception("No records were updated. Either the record doesn't exist or no changes were made.");
        }

        echo json_encode([
            'status' => 200,
            'message' => 'Peripheral updated successfully',
            'debug' => [
                'id' => $id,
                'affected_rows' => $stmt->affected_rows
            ]
        ]);
    } catch (Exception $e) {
        error_log("Update peripheral error: " . $e->getMessage());
        echo json_encode([
            'status' => 422,
            'message' => $e->getMessage(),
            'debug' => $_POST
        ]);
    }

    exit;
}

////////////////////////////////////////////// REQUEST PERIPHERAL ///////////////////////////////////////////////////////

if (isset($_POST['request_peripheral'])) {
    // Clear any previous output and set headers
    ob_clean();
    header('Content-Type: application/json');

    try {
        // Validate CSRF token
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            throw new Exception('Invalid CSRF token.');
        }

        // Get and sanitize form data
        if (!isset(
            $_POST['peripheral_value'],
            $_POST['requestor'],
            $_POST['measure'],
            $_POST['department'],
            $_POST['date_requested']
        )) {
            throw new Exception('Missing required fields.');
        }

        $peripheralValue = $_POST['peripheral_value'];
        $requestor = mysqli_real_escape_string($conn, $_POST['requestor']);
        $measure = (int)$_POST['measure'];
        $department = mysqli_real_escape_string($conn, $_POST['department']);
        $dateRequested = $_POST['date_requested'];

        // Validate date format
        if (!DateTime::createFromFormat('Y-m-d', $dateRequested)) {
            throw new Exception('Invalid date format.');
        }

        // Split the peripheralValue and validate
        $peripheralData = explode('|', $peripheralValue);
        if (count($peripheralData) < 4) {
            throw new Exception('Invalid peripheral data.');
        }

        // Assign values to variables and sanitize them
        $id = (int)$peripheralData[0];
        $peripheral = mysqli_real_escape_string($conn, $peripheralData[1]);
        $brand = mysqli_real_escape_string($conn, $peripheralData[2]);
        $model = mysqli_real_escape_string($conn, $peripheralData[3]);
        $availableMeasure = (int)$peripheralData[4];

        // Check if requested quantity is valid
        if ($measure <= 0) {
            throw new Exception('Invalid quantity requested.');
        }

        if ($measure > $availableMeasure) {
            throw new Exception('Requested quantity exceeds available stock.');
        }

        // Use prepared statements for better security
        mysqli_begin_transaction($conn);

        // Insert request
        $insertStmt = $conn->prepare("INSERT INTO table_requested_peripheral 
            (peripheral, requestor, measure, department, date_requested) 
            VALUES (?, ?, ?, ?, ?)");

        if (!$insertStmt) {
            throw new Exception('Failed to prepare insert statement: ' . $conn->error);
        }

        $insertStmt->bind_param(
            "ssiss",
            $peripheral,
            $requestor,
            $measure,
            $department,
            $dateRequested
        );

        if (!$insertStmt->execute()) {
            throw new Exception('Failed to insert request: ' . $insertStmt->error);
        }

        // Update inventory
        $updateStmt = $conn->prepare("UPDATE table_peripheral 
            SET measure = measure - ? 
            WHERE id = ? AND measure >= ?");

        if (!$updateStmt) {
            throw new Exception('Failed to prepare update statement: ' . $conn->error);
        }

        $updateStmt->bind_param(
            "iii",
            $measure,
            $id,
            $measure
        );

        if (!$updateStmt->execute()) {
            throw new Exception('Failed to update inventory: ' . $updateStmt->error);
        }

        if ($updateStmt->affected_rows === 0) {
            throw new Exception('Failed to update inventory: Insufficient stock or invalid ID.');
        }

        mysqli_commit($conn);

        // Log the activity
        logUserActivity(
            $_SESSION['id'] ?? 0,
            $_SESSION['email'] ?? 'unknown',
            "Requested Peripheral: $peripheral (Quantity: $measure)",
            session_id()
        );

        $response = [
            'status' => 200,
            'icon' => 'success',
            'message' => 'Request successfully processed.'
        ];
    } catch (Exception $e) {
        mysqli_rollback($conn);
        error_log("Request peripheral error: " . $e->getMessage());

        $response = [
            'status' => 422,
            'icon' => 'error',
            'message' => $e->getMessage()
        ];
    }

    // Clean output and send JSON response
    if (ob_get_length()) ob_clean();
    echo json_encode($response);
    exit;
}


////////////////////////////////////////// UPDATE PC SET NAME ///////////////////////////////////////////////////////


header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$deviceType = $input['deviceType'] ?? null;

if ($deviceType) {
    $query = "SELECT id, name FROM table_inventory WHERE its_device = ? AND pc_set_name IS NULL";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $deviceType);
    $stmt->execute();
    $result = $stmt->get_result();

    $devices = [];
    while ($row = $result->fetch_assoc()) {
        $devices[] = $row;
    }

    echo json_encode(['success' => true, 'devices' => $devices]);
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid device type']);
}

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$deviceId = $input['deviceId'] ?? null;
$newPcSetName = $input['newPcSetName'] ?? null;

if ($deviceId && $newPcSetName) {
    $query = "UPDATE table_inventory SET pc_set_name = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $newPcSetName, $deviceId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
}
