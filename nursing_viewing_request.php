<?php
session_start();
include 'database.php';
include 'layouts/header.php';

// Generate CSRF token if not set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!-- swal.fire || toast notification -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<style>
    body {
        margin: 0;
        font-family: 'Roboto', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background: linear-gradient(-45deg, #ff9a9e, #fad0c4, #fbc2eb, #a1c4fd);
        background-size: 400% 400%;
        animation: gradientBG 8s ease infinite;
    }

    @keyframes gradientBG {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    @keyframes vibrate {
        0% {
            transform: translateX(0);
        }

        20% {
            transform: translateX(-2px);
        }

        40% {
            transform: translateX(2px);
        }

        60% {
            transform: translateX(-2px);
        }

        80% {
            transform: translateX(2px);
        }

        100% {
            transform: translateX(0);
        }
    }

    .vibrate {
        animation: vibrate 0.3s ease-in-out;
    }

    .device-button {
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        margin: 5px;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        font-size: 13px;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .device-button:hover {
        background-color: #45a049;
        transform: scale(1.05);
    }

    .device-button:active {
        background-color: #3e8e41;
    }

    .device-button br {
        margin-bottom: 5px;
    }

    #clearBtn {
        position: absolute;
        right: 10px;
        top: 10px;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 16px;
        color: gray;
    }

    #clearBtn:hover {
        color: black;
    }

    .selected-devices {
        border: 1px solid #ccc;
        /* padding: 10px; */
        min-height: 100px;
        overflow: auto;
        /* display: flex; */
        flex-wrap: wrap;
        gap: 5px;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        background-color: #f9f9f9;
        /* border-radius: 5px; */
        display: inline-block;
        margin: 5px;
        padding: 5px;
        /* background-color: #007bff; */
        color: white;
        border-radius: 4px;


    }

    .device-box {
        background-color: #4CAF50;
        padding: 5px 10px;
        border-radius: 5px;
        display: inline-block;
        cursor: pointer;
        font-size: 14px;
        color: white;
    }

    .device-container {
        display: flex;
        align-items: center;
        position: relative;
    }

    .p-1 {
        display: flex;
        overflow: hidden;
        width: 100%;
        white-space: nowrap;
    }

    .device-button {
        flex: 0 0 auto;
    }

    .arrow {
        cursor: pointer;
        font-size: 24px;
        padding: 10px;
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid #ccc;
        border-radius: 5px;
        display: block;
        position: relative;
        z-index: 10;
    }

    .arrow:hover {
        background: rgba(255, 255, 255, 1);
    }


    .loading-spinner {
        border: 4px solid #f3f3f3;
        border-radius: 50%;
        border-top: 4px solid #3498db;
        width: 20px;
        height: 20px;
        animation: spin 1s linear infinite;
    }

    .scroll-container {
        overflow-x: scroll;
        overflow-y: hidden;
        white-space: nowrap;
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .scroll-container::-webkit-scrollbar {
        display: none;
    }

    .device-button {
        min-width: 100px;
        text-align: center;
    }

    .scroll-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .scroll-container {
        overflow-x: scroll;
        overflow-y: hidden;
        white-space: nowrap;
        -ms-overflow-style: none;
        scrollbar-width: none;
        flex-grow: 1;
    }

    .scroll-container::-webkit-scrollbar {
        display: none;
    }

    .scroll-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 10;
    }

    .left-arrow {
        left: 0;
    }

    .right-arrow {
        right: 0;
    }

    .device-button {
        min-width: 100px;
        text-align: center;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>

<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3"></h3>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-info-gradient">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">ITS Borrow Devices</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <form id="itsRequestForm">
                                <input type="hidden" name="user_role" value="nursing custodian">
                                <input type="hidden" name="gatepass" value="yes">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <div class="d-flex align-items-center">
                                                    <h4 class="card-title">Borrow Devices</h4>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="d-flex flex-row mb-3 align-items-center">
                                                    <button class="btn btn-outline-primary me-2" id="scrollLeft" type="button">
                                                        &#8592;
                                                    </button>
                                                    <div class="scroll-container" id="scrollContainer">

                                                        <div class="d-inline-flex" id="deviceButtons">
                                                            <!-- Show Available Device -->
                                                            <?php
                                                            $sql = "SELECT td.device_name, td.request_type,
                                                            (SELECT COUNT(*) FROM table_inventory ti
                                                                WHERE ti.its_device = td.device_name
                                                                AND ti.user_role IN ('Admin', 'its custodian')) as device_count
                                                                FROM table_devices td
                                                                WHERE td.user_role IN ('Admin', 'its custodian')";

                                                            $result = $conn->query($sql);

                                                            if ($result && $result->num_rows > 0) {
                                                                while ($row = $result->fetch_assoc()) {
                                                                    $deviceName = htmlspecialchars($row['device_name'], ENT_QUOTES, 'UTF-8');
                                                                    $deviceCount = $row['device_count'];
                                                                    $isActive = $row['request_type'] == 1;

                                                                    $buttonDisabled = $deviceCount > 0 && $isActive ? '' : 'disabled';
                                                                    $buttonText = $deviceCount > 0 ? $deviceName : "$deviceName (Out of Stock)";

                                                                    echo "<button class='device-button btn btn-primary m-1' id='btn-$deviceName' type='button'
                                                                    $buttonDisabled onclick=\"addDevice('$deviceName', $deviceCount)\">
                                                                    $buttonText</button>";
                                                                }
                                                            } else {
                                                                echo "<p>No devices available.</p>";
                                                            }
                                                            ?>
                                                        </div>

                                                    </div>
                                                    <button class="btn btn-outline-primary ms-2" id="scrollRight" type="button">
                                                        &#8594;
                                                    </button>
                                                </div>

                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group form-group-default">
                                                            <label>Request Device</label>
                                                            <div id="selectedDevices" class="selected-devices" placeholder="Selected device IDs"></div>
                                                            <button id="clearBtn" onclick="clearInput()">✖</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="col-sm-12">
                                                    <div class="form-group form-group-default">
                                                        <label for="borrowers_email">Borrower's Email</label>
                                                        <select class="form-select" name="borrowers_email" id="borrowers_email" required>
                                                            <option value="" disabled selected>Select borrower</option>
                                                            <?php
                                                            $query = "SELECT * FROM table_borrowers_users";
                                                            $query_run = mysqli_query($conn, $query);
                                                            while ($row = mysqli_fetch_assoc($query_run)) {
                                                                echo '<option value="' . htmlspecialchars($row['email']) . '" data-firstname="' . htmlspecialchars($row['firstname']) . '" data-lastname="' . htmlspecialchars($row['lastname']) . '">' . htmlspecialchars($row['email']) . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group form-group-default">
                                                            <label>Borrowers Name</label>
                                                            <input type="text" name="borrowers_name" id="borrowers_name" placeholder="Enter borrower's name" class="form-control" disabled>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group form-group-default">
                                                            <label>Date Deploy</label>
                                                            <input type="date" name="date_deployed" id="date_deployed" placeholder="Employee ID" class="form-control" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group form-group-default">
                                                            <label>Expected Return Date</label>
                                                            <input type="date" name="borrowers_returned_date" id="borrowers_returned_date" placeholder="Employee ID" class="form-control" required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-action">
                                        <a href="request-bulk.php" class="btn btn-danger">Cancel</a>
                                        <button class="btn btn-primary" id="submitItsRequestBtn" onclick="submitItsRequest(event)">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById("scrollLeft").addEventListener("click", function() {
        const container = document.getElementById("scrollContainer");
        container.scrollBy({
            left: -200,
            behavior: "smooth"
        });
    });

    document.getElementById("scrollRight").addEventListener("click", function() {
        const container = document.getElementById("scrollContainer");
        container.scrollBy({
            left: 200,
            behavior: "smooth"
        });
    });

    jQuery(document).ready(function($) {
        $('#borrowers_email').on('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const firstName = selectedOption.getAttribute('data-firstname');
            const lastName = selectedOption.getAttribute('data-lastname');
            document.getElementById('borrowers_name').value = `${firstName} ${lastName}`;
        });
    });

    jQuery(document).ready(function($) {
        $('#borrowers_email').select2({
            placeholder: 'Select a email',
            allowClear: true
        });
    });
</script>

<?php
include 'query/borrow_ajax.php';
include 'layouts/script.php';
?>