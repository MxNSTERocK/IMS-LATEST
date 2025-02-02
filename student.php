<?php
session_start();
include 'database.php';
include 'layouts/header.php';
?>

<!-- swal.fire || toast notification -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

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
</style>

<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3"></h3>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Request Consumable and Peripherals</h4>
                            <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#addNewStudentModal">
                                <i class="fa fa-plus"></i> New Student
                            </button>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="searchDevices">Search Devices</label>
                                <input type="text" id="searchDevices" class="form-control" placeholder="Search by name or serial" onkeyup="filterDevices()">
                            </div>
                            <div class="device-container">
                                <div class="arrow left" id="leftArrowConsumable">❮</div>
                                <div class="p-1" id="deviceButtonsConsumable">
                                    <?php
                                    $sql = "SELECT * FROM table_consumable_and_peripherals WHERE selection = 'consumable' AND status = 'Active'";
                                    $result = $conn->query($sql);
                                    if ($result && $result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            $id = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');
                                            $name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
                                            $serial = htmlspecialchars($row['serial'], ENT_QUOTES, 'UTF-8');
                                            echo "<button class='device-button' data-serial='$serial' onclick=\"insertValue('$id', '$name', '$serial', 'consumable')\">$name<br>$serial</button>";
                                        }
                                    } else {
                                        echo "<p>No active consumable available.</p>";
                                    }
                                    ?>
                                </div>
                                <div class="arrow right" id="rightArrowConsumable">❯</div>
                            </div>

                            <div class="device-container">
                                <div class="arrow left" id="leftArrowPeripheral">❮</div>
                                <div class="p-1" id="deviceButtonsPeripheral">
                                    <?php
                                    $sql = "SELECT * FROM table_consumable_and_peripherals WHERE selection = 'Peripheral' AND status = 'Active'";
                                    $result = $conn->query($sql);
                                    if ($result && $result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            $id = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');
                                            $name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
                                            $serial = htmlspecialchars($row['serial'], ENT_QUOTES, 'UTF-8');
                                            echo "<button class='device-button' data-serial='$serial' onclick=\"insertValue('$id', '$name', '$serial', 'peripheral')\">$name<br>$serial</button>";
                                        }
                                    } else {
                                        echo "<p>No active Peripherals available.</p>";
                                    }
                                    ?>
                                </div>
                                <div class="arrow right" id="rightArrowPeripheral">❯</div>
                            </div>

                            <div id="selectedDevices" class="selected-devices" placeholder="Selected device IDs"></div>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group form-group-default">
                                        <label for="borrowers_email">Borrower's Email</label>
                                        <select class="form-select" name="borrowers_email" id="student_borrowers_email" required>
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
                                <div class="col-md-6 pe-0">
                                    <div class="form-group form-group-default">
                                        <label>Borrowers Name</label>
                                        <input type="text" name="borrowers_name" id="student_borrowers_name" placeholder="Borrower's Name" class="form-control" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Date Deploy</label>
                                        <input type="date" name="date_deployed" id="student_date_deployed" class="form-control" required>
                                    </div>
                                </div>
                                <div class="card-action">
                                    <a href="login.php" class="btn btn-danger">Back to Login</a>
                                    <button class="btn btn-primary" id="submitStudentRequestBtn" onclick="submitStudentRequest()">Submit</button>
                                </div>
                            </div>
                        </div>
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
                        <div class="col-md-6">
                            <div class="form-group form-group-default">
                                <label>Status</label>
                                <input type="text" name="status" class="form-control" placeholder="" />
                            </div>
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

<script>
    function insertValue(id, name, serial, type) {
        const selectedDevicesDiv = document.getElementById('selectedDevices');
        if (!document.getElementById(`device-${id}`)) {
            const deviceDiv = document.createElement('div');
            deviceDiv.id = `device-${id}`;
            deviceDiv.className = 'selected-device';
            deviceDiv.setAttribute('data-id', id);
            deviceDiv.setAttribute('data-type', type);
            deviceDiv.innerHTML = `${name} - ${serial} <button onclick="removeDevice('${id}')">Remove</button>`;
            selectedDevicesDiv.appendChild(deviceDiv);
        }
    }

    document.getElementById('student_borrowers_email').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const firstName = selectedOption.getAttribute('data-firstname');
        const lastName = selectedOption.getAttribute('data-lastname');
        document.getElementById('student_borrowers_name').value = `${firstName} ${lastName}`;
    });

    function filterDevices() {
        const searchValue = document.getElementById('searchDevices').value.toLowerCase();

        // Filter consumable buttons
        const consumableButtons = document.querySelectorAll('#deviceButtonsConsumable .device-button');
        consumableButtons.forEach(button => {
            const name = button.innerText.toLowerCase();
            const serial = button.getAttribute('data-serial').toLowerCase();
            if (name.includes(searchValue) || serial.includes(searchValue)) {
                button.style.display = '';
            } else {
                button.style.display = 'none';
            }
        });

        // Filter peripheral buttons
        const peripheralButtons = document.querySelectorAll('#deviceButtonsPeripheral .device-button');
        peripheralButtons.forEach(button => {
            const name = button.innerText.toLowerCase();
            const serial = button.getAttribute('data-serial').toLowerCase();
            if (name.includes(searchValue) || serial.includes(searchValue)) {
                button.style.display = '';
            } else {
                button.style.display = 'none';
            }
        });
    }

    function updateArrowVisibility(containerId) {
        const container = document.getElementById(containerId);
        const leftArrow = container.previousElementSibling; // Get the left arrow
        const rightArrow = container.nextElementSibling; // Get the right arrow
        const isOverflowing = container.scrollWidth > container.clientWidth;

        leftArrow.style.display = isOverflowing ? 'block' : 'none';
        rightArrow.style.display = isOverflowing ? 'block' : 'none';
    }

    function scrollLeft(containerId) {
        const container = document.getElementById(containerId);
        container.scrollBy({
            top: 0,
            left: -150,
            behavior: 'smooth'
        });
        updateArrowVisibility(containerId);
    }

    function scrollRight(containerId) {
        const container = document.getElementById(containerId);
        container.scrollBy({
            top: 0,
            left: 150,
            behavior: 'smooth'
        });
        updateArrowVisibility(containerId);
    }

    // Add event listeners for arrows
    document.getElementById('leftArrowConsumable').onclick = function() {
        scrollLeft('deviceButtonsConsumable');
    };

    document.getElementById('rightArrowConsumable').onclick = function() {
        scrollRight('deviceButtonsConsumable');
    };

    document.getElementById('leftArrowPeripheral').onclick = function() {
        scrollLeft('deviceButtonsPeripheral');
    };

    document.getElementById('rightArrowPeripheral').onclick = function() {
        scrollRight('deviceButtonsPeripheral');
    };

    document.addEventListener('DOMContentLoaded', function() {
        updateArrowVisibility('deviceButtonsConsumable');
        updateArrowVisibility('deviceButtonsPeripheral');
    });

    // jQuery(document).ready(function($) {
    //     $('#student_borrowers_email').select2({
    //         placeholder: 'Select a location',
    //         allowClear: true
    //     });
    // });
</script>

<?php
include 'query/ajax.php';
include 'layouts/script.php';
?>