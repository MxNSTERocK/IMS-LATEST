<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<style>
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

    @keyframes shake {
        0% {
            transform: translate(0);
        }

        25% {
            transform: translate(-2px, 0);
        }

        50% {
            transform: translate(2px, 0);
        }

        75% {
            transform: translate(-2px, 0);
        }

        100% {
            transform: translate(0);
        }
    }

    .device-box {
        background-color: #4CAF50;
        padding: 5px 10px;
        border-radius: 5px;
        display: inline-block;
        cursor: pointer;
        font-size: 14px;
        color: white;
        opacity: 0;
        transform: translateY(-10px);
        transition: opacity 0.3s ease, transform 0.3s ease;
    }

    .device-box.show {
        opacity: 1;
        transform: translateY(0);
    }

    .device-box.vibrate {
        animation: shake 0.3s ease forwards;
    }

    .device-button {
        background-color: #4CAF50;
        /* Green */
        color: white;
        /* Text color */
        border: none;
        /* Remove border */
        padding: 10px 15px;
        /* Add padding */
        border-radius: 5px;
        /* Rounded corners */
        cursor: pointer;
        /* Pointer cursor on hover */
        transition: background-color 0.3s;
        /* Smooth transition */
    }

    .device-button:hover {
        background-color: #45a049;
        /* Darker green on hover */
    }
</style>

<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Request Bulk</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="#"><i class="icon-home"></i></a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Request Bulk</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Request</a></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="container text-center">
                            <div class="row row-cols-12">
                                <div class="col-12">
                                    <div class="input-container">
                                        <div id="selectedDevices" class="selected-devices" placeholder="Selected device IDs"></div>
                                        <button id="clearBtn" onclick="clearInput()">✖</button>
                                    </div>
                                </div>
                                <hr style="color:aliceblue">
                                <div class="col">
                                    <div class="input-container">
                                        <input name="borrowers_name" id="borrowers_name" placeholder="Enter borrower's name">
                                    </div>
                                </div>
                                <div id="deviceButtons">
                                    <?php
                                    $sql = "SELECT * FROM table_inventory WHERE device_selection = 'No' AND consumed = 'No'";
                                    $result = $conn->query($sql);

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<button onclick=\"insertValue('{$row['its_device']}', 
                                            '{$row['id']}{$row['serial']}')\" class='device-button' style='margin: 5px;'>{$row['its_device']}</button>";
                                        }
                                    }
                                    ?>
                                </div>

                                <div class="card-action">
                                    <button class="btn btn-primary" id="submitRequestBtn" onclick="submitRequest()">Submit</button>
                                    <a href="its-inventory.php" class="btn btn-danger">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Bulk Request</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="users" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Device</th>
                                        <th>S/N</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    require 'database.php';

                                    $query = "SELECT * FROM table_inventory";
                                    $query_run = mysqli_query($conn, $query);

                                    if (mysqli_num_rows($query_run) > 0) {
                                        foreach ($query_run as $user) {
                                    ?>
                                            <tr>
                                                <td><?= $user['its_device'] ?></td>
                                                <td><?= $user['serial'] ?></td>
                                                <td>
                                                    <button type="button" class="viewUserBtn btn btn-primary btn-sm" value="<?= $user['id']; ?>"><i class="fa fa-eye"></i></button>
                                                    <button type="button" class="editUserBtn btn btn-success btn-sm" value="<?= $user['id']; ?>"><i class="fa fa-edit"></i></button>
                                                </td>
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

<script>
    function insertValue(serial, its_device) {
        const selectedDevicesDiv = document.getElementById('selectedDevices');

        const existingDeviceBox = Array.from(selectedDevicesDiv.children).find(box => box.textContent === its_device);
        if (existingDeviceBox) {
            alert(`${its_device} is already selected!`);
            return;
        }

        const deviceBox = document.createElement('div');
        deviceBox.className = 'device-box';
        deviceBox.textContent = its_device;
        deviceBox.setAttribute('data-serial', serial);

        selectedDevicesDiv.appendChild(deviceBox);

        setTimeout(() => {
            deviceBox.classList.add('show');
            deviceBox.classList.add('vibrate'); // Add vibration effect
        }, 10);

        deviceBox.onclick = function() {
            selectedDevicesDiv.removeChild(deviceBox);
        };
    }

    function clearInput() {
        const selectedDevicesDiv = document.getElementById('selectedDevices');
        const deviceBoxes = Array.from(selectedDevicesDiv.children);

        deviceBoxes.forEach(box => {
            box.classList.remove('show'); // Start fade-out
            setTimeout(() => {
                selectedDevicesDiv.removeChild(box);
            }, 300); // Wait for animation to finish before removing
        });
    }

    function submitRequest() {
        const selectedDevicesDiv = document.getElementById('selectedDevices');
        const devices = Array.from(selectedDevicesDiv.children).map(box => box.textContent);
        const borrowerNameInput = document.getElementById('borrowers_name');
        const borrowerName = borrowerNameInput.value.trim();

        if (!borrowerName || devices.length === 0) {
            alert("Please enter borrower's name and select at least one device.");
            return;
        }

        fetch('submit.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    borrowerName,
                    devices
                }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Devices updated successfully!");
                    clearInput();
                    borrowerNameInput.value = '';
                    fetchUpdatedDevices();
                } else {
                    alert("Error: " + data.error);
                }
            })
            .catch((error) => {
                console.error('Error:', error);
            });
    }

    function fetchUpdatedDevices() {
        fetch('fetch_devices.php')
            .then(response => response.json())
            .then(data => {
                const deviceContainer = document.getElementById('deviceButtons');
                deviceContainer.innerHTML = '';

                data.devices.forEach(device => {
                    const button = document.createElement('button');
                    button.textContent = device.its_device;
                    button.onclick = () => insertValue(device.serial, device.its_device);
                    button.style.margin = '5px';
                    deviceContainer.appendChild(button);
                });
            })
            .catch((error) => {
                console.error('Error fetching devices:', error);
            });
    }
</script>


<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>