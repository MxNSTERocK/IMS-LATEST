<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';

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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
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
        border-radius: 5px;
        cursor: pointer;
        font-size: 12px;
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
        padding: 10px;
        min-height: 100px;
        overflow: auto;
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        background-color: #f9f9f9;
        border-radius: 5px;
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

    #spinner {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
    }
</style>

<div class="container">
    <div class="page-inner">
        <div class="page-header position-relative">
            <h3 class="fw-bold mb-3">Nursing Request</h3>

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
                    <a href="#">Tables</a>
                </li>a
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Request List</a>
                </li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Request Devices</h4>
                            <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#addNewStudentModal">
                                <i class="fa fa-plus"></i> New Student
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <form id="itsRequestForm">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title">Nursing Request Devices</h4>
                                            </div>
                                            <div class="card-body">
                                                <!-- Scrolling Device Selector -->
                                                <div class="d-flex flex-row mb-3 align-items-center">
                                                    <button class="btn btn-outline-primary me-2" id="scrollLeft" type="button" aria-label="Scroll Left">
                                                        &#8592;
                                                    </button>
                                                    <div class="scroll-container flex-grow-1" id="scrollContainer">
                                                        <div class="d-inline-flex" id="deviceButtons">
                                                            <?php
                                                            $sql = "SELECT * FROM table_inventory WHERE status = 'Active' AND user_role = 'nursing custodian'";
                                                            $result = $conn->query($sql);

                                                            if ($result && $result->num_rows > 0) {
                                                                while ($row = $result->fetch_assoc()) {
                                                                    $id = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');
                                                                    $name = htmlspecialchars($row['its_device'], ENT_QUOTES, 'UTF-8');
                                                                    $serial = htmlspecialchars($row['serial'], ENT_QUOTES, 'UTF-8');
                                                                    echo "<button class='device-button btn btn-success m-1' type='button' 
                                                    onclick=\"addDevice('$id', '$name', '$serial')\" aria-label='Add Device'>
                                                    $name<br>$serial</button>";
                                                                }
                                                            } else {
                                                                echo "<p>No active devices available.</p>";
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <button class="btn btn-outline-primary ms-2" id="scrollRight" type="button" aria-label="Scroll Right">
                                                        &#8594;
                                                    </button>
                                                </div>

                                                <!-- Selected Devices -->
                                                <div class="form-group form-group-default">
                                                    <label>Request Device</label>
                                                    <div id="selectedDevices" class="selected-devices"></div>
                                                    <button id="clearBtn" type="button" onclick="clearInput()">X</button>
                                                </div>

                                                <!-- Borrower Email -->
                                                <div class="form-group form-group-default">
                                                    <label for="borrowers_email">Borrower's Email</label>
                                                    <select class="form-select" name="borrowers_email" id="borrowers_email" required>
                                                        <option value="" disabled selected>Select borrower</option>
                                                        <?php
                                                        $query = "SELECT * FROM table_borrowers_users";
                                                        $query_run = mysqli_query($conn, $query);
                                                        while ($row = mysqli_fetch_assoc($query_run)) {
                                                            echo '<option value="' . htmlspecialchars($row['email']) . '" 
                                            data-firstname="' . htmlspecialchars($row['firstname']) . '" 
                                            data-lastname="' . htmlspecialchars($row['lastname']) . '">' . htmlspecialchars($row['email']) . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <!-- Borrower Name -->
                                                <div class="form-group form-group-default">
                                                    <label>Borrower's Name</label>
                                                    <input type="text" name="borrowers_name" id="borrowers_name" placeholder="Enter borrower's name" class="form-control" disabled>
                                                </div>

                                                <!-- Deployment and Return Dates -->
                                                <div class="form-group form-group-default">
                                                    <label>Date Deploy</label>
                                                    <input type="date" name="date_deployed" id="date_deployed" class="form-control" required>
                                                </div>
                                                <div class="form-group form-group-default">
                                                    <label>Expected Return Date</label>
                                                    <input type="date" name="borrowers_returned_date" id="borrowers_returned_date" class="form-control" required>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Form Actions -->
                                        <div class="card-action">
                                            <a href="request-bulk.php" class="btn btn-danger">Cancel</a>
                                            <button class="btn btn-primary" id="submitItsRequestBtn" onclick="submitItsRequest(event)">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="addNewStudentModal" tabindex="-1" aria-labelledby="addNewStudentModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="addNewStudentModal">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addStudentsForm">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                    <label>Employee or Student ID</label>
                                    <input type="text" name="id" class="form-control" placeholder="" />
                                </div>
                            </div>
                            <div class="col-md-6 pe-0">
                                <div class="form-group form-group-default">
                                    <label>First name</label>
                                    <input type="text" name="firstname" class="form-control" placeholder="" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group form-group-default">
                                    <label>Last name</label>
                                    <input type="text" name="lastname" class="form-control" placeholder="" />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group form-group-default">
                                    <label>Email Address</label>
                                    <input type="text" name="email" class="form-control" placeholder="" />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label for="status">Status</label>
                                <select class="form-select" name="status"
                                    aria-label="Default select example" required>
                                    <option value="" disabled selected>Open to select status</option>
                                    <option value="active">Available</option>
                                    <option value="inactive">Not Available</option>
                                </select>
                            </div>
                        </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    <button type="submit" id="addStudentsBtn" class="btn btn-primary">Add</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Spinner for loading -->
<div id="spinner" class="spinner-border text-primary" role="status" style="display: none;">
    <span class="visually-hidden">Loading...</span>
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
include 'query/all_ajax.php';
include 'layouts/script.php';
?>