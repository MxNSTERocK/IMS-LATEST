<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<!-- swal.fire || toast notification -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- switch -->
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css"
    rel="stylesheet">
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.jqueryui.css">

<div class="container">
    <div class="page-inner">
        <div class="page-header position-relative">
            <h3 class="fw-bold mb-3">Set Table</h3>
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
                    <a href="#">Set</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Set List</a>
                </li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Set List Management</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="container mt-4">
                            <div class="row">

                                <?php
                                $query = "SELECT * FROM table_inventory";
                                $query_run = mysqli_query($conn, $query);

                                if (mysqli_num_rows($query_run) > 0) {
                                    $devices_by_pc_set = [];
                                    $devices_with_null_pc_set = [
                                        'System Unit' => [],
                                        'Monitor' => [],
                                        'Keyboard' => [],
                                        'Mouse' => [],
                                        'Avr' => []
                                    ];

                                    // Store all devices data for modal
                                    $all_devices = [];

                                    while ($row = mysqli_fetch_assoc($query_run)) {
                                        // Store in all_devices array
                                        $all_devices[] = $row;

                                        if (empty($row['pc_set_name'])) {
                                            $devices_with_null_pc_set[$row['its_device']][] = $row;
                                        } else {
                                            $devices_by_pc_set[$row['pc_set_name']][] = $row['its_device'];
                                        }
                                    }
                                ?>
                                    <div class="container">
                                        <div class="row">
                                            <?php
                                            foreach ($devices_by_pc_set as $pc_set_name => $devices) { ?>
                                                <div class="col-md-3">
                                                    <div class="list-group mb-4">
                                                        <button type="button" class="btn btn-secondary" data-bs-toggle="tooltip"
                                                            data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                                                            data-bs-title="PC Set Name">
                                                            <?php echo htmlspecialchars($pc_set_name); ?>
                                                        </button>
                                                        <br>
                                                        <?php
                                                        $device_types = [
                                                            'System Unit' => 'list-group-item-info',
                                                            'Monitor' => 'list-group-item-success',
                                                            'Keyboard' => 'list-group-item-primary',
                                                            'Mouse' => 'list-group-item-warning',
                                                            'Avr' => 'list-group-item-dark'
                                                        ];
                                                        foreach ($device_types as $type => $class) {
                                                            $device_class = in_array($type, $devices) ? $class : 'list-group-item-danger';
                                                            $device_label = in_array($type, $devices) ? $type : 'Null';
                                                        ?>
                                                            <a href="#"
                                                                class="list-group-item list-group-item-action <?php echo $device_class; ?>"
                                                                data-device-type="<?php echo htmlspecialchars($type); ?>"
                                                                data-pc-set-name="<?php echo htmlspecialchars($pc_set_name); ?>"
                                                                onclick="showDevices('<?php echo $type; ?>', '<?php echo htmlspecialchars($pc_set_name); ?>')">
                                                                <?php echo $device_label; ?>
                                                            </a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            <?php } ?>

                                            <!-- Display unassigned devices -->
                                            <div class="col-md-3">
                                                <div class="list-group mb-4">
                                                    <button type="button" class="btn btn-secondary" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                                                        data-bs-title="No Pc Set Name">
                                                        <small>No PC Set Name</small>
                                                    </button>
                                                    <br>
                                                    <?php
                                                    foreach ($devices_with_null_pc_set as $device_name => $devices) {
                                                        if (count($devices) > 0) {
                                                    ?>
                                                            <a href="#"
                                                                class="list-group-item list-group-item-action list-group-item-warning d-flex justify-content-between align-items-center"
                                                                data-device-type="<?php echo htmlspecialchars($device_name); ?>"
                                                                onclick="showDevices('<?php echo $device_name; ?>')">
                                                                <?php echo htmlspecialchars($device_name); ?>
                                                                <span class="badge bg-danger"><?php echo count($devices); ?></span>
                                                            </a>
                                                    <?php }
                                                    } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal for displaying devices -->
                                    <div class="modal fade" id="deviceModal" tabindex="-1" aria-labelledby="deviceModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="deviceModalLabel">Devices</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Device Name</th>
                                                                    <th>PC Set Name</th>
                                                                    <th>Status</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="deviceTableBody">
                                                                <!-- Data will be populated here -->
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Add this modal HTML after your existing deviceModal -->
                                    <div class="modal fade" id="assignDeviceModal" tabindex="-1" aria-labelledby="assignDeviceModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="assignDeviceModalLabel">Assign Device to PC Set</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="assignDeviceForm">
                                                        <div class="mb-3">
                                                            <label for="pcSetSelect" class="form-label">Select PC Set</label>
                                                            <select class="form-select" id="pcSetSelect" required>
                                                                <option value="">Choose a PC Set...</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="newPcSetCheck">
                                                                <label class="form-check-label" for="newPcSetCheck">
                                                                    Create New PC Set
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3" id="newPcSetInputGroup" style="display: none;">
                                                            <label for="newPcSetInput" class="form-label">New PC Set Name</label>
                                                            <input type="text" class="form-control" id="newPcSetInput">
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="button" class="btn btn-primary" id="confirmAssign">Assign</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <script>
                                        // Store PHP data in JavaScript
                                        const allDevices = <?php echo json_encode($all_devices); ?>;

                                        function showDevices(deviceType, pcSetName = null) {
                                            const modal = new bootstrap.Modal(document.getElementById('deviceModal'));
                                            const modalTitle = document.getElementById('deviceModalLabel');
                                            const tableBody = document.getElementById('deviceTableBody');

                                            modalTitle.textContent = pcSetName ?
                                                `${deviceType} for PC Set: ${pcSetName}` :
                                                `Unassigned ${deviceType} Devices`;

                                            tableBody.innerHTML = '';

                                            // Filter devices based on device type and pc_set_name
                                            const filteredDevices = allDevices.filter(device => {
                                                if (pcSetName) {
                                                    return device.its_device === deviceType && device.pc_set_name === pcSetName;
                                                } else {
                                                    return device.its_device === deviceType && !device.pc_set_name;
                                                }
                                            });

                                            if (filteredDevices.length === 0) {
                                                tableBody.innerHTML = `
                    <tr>
                        <td colspan="4" class="text-center">No ${pcSetName ? '' : 'unassigned '}${deviceType} devices found.</td>
                    </tr>`;
                                            } else {
                                                filteredDevices.forEach(device => {
                                                    const row = document.createElement('tr');
                                                    row.innerHTML = `
                        <td>${device.its_device}</td>
                        <td>${device.pc_set_name || '<span class="text-danger">Unassigned</span>'}</td>
                        <td>
                            <span class="badge bg-${device.pc_set_name ? 'success' : 'warning'}">
                                ${device.pc_set_name ? 'Assigned' : 'Unassigned'}
                            </span>
                        </td>
                        <td>
                            ${pcSetName ? 
                                `<button class="btn btn-sm btn-danger" onclick="removeDevice('${device.id}')">
                                    Remove
                                </button>` :
                                `<button class="btn btn-sm btn-primary" onclick="assignDevice('${device.id}')">
                                    Assign
                                </button>`
                            }
                        </td>
                    `;
                                                    tableBody.appendChild(row);
                                                });
                                            }

                                            modal.show();
                                        }

                                        function assignDevice(deviceId) {
    // Get the modals
    const deviceModal = bootstrap.Modal.getInstance(document.getElementById('deviceModal'));
    const assignModal = new bootstrap.Modal(document.getElementById('assignDeviceModal'));
    
    // Get form elements
    const pcSetSelect = document.getElementById('pcSetSelect');
    const newPcSetInput = document.getElementById('newPcSetInput');
    const newPcSetCheck = document.getElementById('newPcSetCheck');
    const newPcSetInputGroup = document.getElementById('newPcSetInputGroup');
    
    // Fetch existing PC sets
    fetch('get_pc_sets.php')
        .then(response => response.json())
        .then(data => {
            pcSetSelect.innerHTML = '<option value="">Choose a PC Set...</option>';
            data.forEach(pcSet => {
                if (pcSet.pc_set_name) {
                    const option = document.createElement('option');
                    option.value = pcSet.pc_set_name;
                    option.textContent = pcSet.pc_set_name;
                    pcSetSelect.appendChild(option);
                }
            });
        })
        .catch(error => {
            console.error('Error fetching PC sets:', error);
            alert('Error loading PC sets. Please try again.');
        });
    
    // Handle new PC Set checkbox
    newPcSetCheck.addEventListener('change', function() {
        pcSetSelect.style.display = this.checked ? 'none' : 'block';
        newPcSetInputGroup.style.display = this.checked ? 'block' : 'none';
        pcSetSelect.required = !this.checked;
        newPcSetInput.required = this.checked;
    });
    
    // Handle confirm button click
    document.getElementById('confirmAssign').onclick = function() {
        const pcSetName = newPcSetCheck.checked ? 
            newPcSetInput.value.trim() : 
            pcSetSelect.value;
            
        if (!pcSetName) {
            alert('Please select or enter a PC Set name');
            return;
        }
        
        const formData = new FormData();
        formData.append('device_id', deviceId);
        formData.append('pc_set_name', pcSetName);
        
        fetch('update_pc_set.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Device assigned successfully!');
                assignModal.hide();
                deviceModal.hide();
                location.reload();
            } else {
                alert(`Error: ${data.message || 'Failed to assign device.'}`);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error connecting to server. Please check the console for details.');
        });
    };
    
    // Hide the devices modal and show the assign modal
    deviceModal.hide();
    assignModal.show();
}

                                        function removeDevice(deviceId) {
                                            if (confirm('Are you sure you want to remove this device from its PC Set?')) {
                                                const formData = new FormData();
                                                formData.append('device_id', deviceId);
                                                formData.append('pc_set_name', 'null');

                                                fetch('update_pc_set.php', {
                                                        method: 'POST',
                                                        body: formData
                                                    })
                                                    .then(response => response.json())
                                                    .then(data => {
                                                        if (data.success) {
                                                            alert('Device removed successfully!');
                                                            location.reload();
                                                        } else {
                                                            alert(`Error: ${data.message || 'Failed to remove device.'}`);
                                                        }
                                                    })
                                                    .catch(error => {
                                                        console.error('Error:', error);
                                                        alert('Error connecting to server. Please check the console for details.');
                                                    });
                                            }
                                        }

                                        // Initialize tooltips
                                        document.addEventListener('DOMContentLoaded', function() {
                                            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                                            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                                                return new bootstrap.Tooltip(tooltipTriggerEl);
                                            });
                                        });
                                    </script>
                                <?php
                                } else {
                                    echo "<p class='text-center'>No records found.</p>";
                                }
                                ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            html: true // Enable HTML content in tooltips
        });
    });
</script>

<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>