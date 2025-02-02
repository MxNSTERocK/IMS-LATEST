



















<!-- Update your JavaScript code -->
<script>
const allDevices = <?php echo json_encode($all_devices); ?>;
let currentPcSetName = '';

function showDevices(deviceType, pcSetName) {
    const modal = new bootstrap.Modal(document.getElementById('deviceModal'));
    const modalTitle = document.getElementById('deviceModalLabel');
    const tableBody = document.getElementById('deviceTableBody');
    
    currentPcSetName = pcSetName; // Store the current PC set name
    modalTitle.textContent = `${deviceType} - ${pcSetName || 'No PC Set'}`;
    tableBody.innerHTML = '';
    
    // Filter devices based on device type only
    const filteredDevices = allDevices.filter(device => device.its_device === deviceType);
    
    filteredDevices.forEach(device => {
        const row = document.createElement('tr');
        const isCurrentPcSet = device.pc_set_name === pcSetName;
        
        row.innerHTML = `
            <td>${device.its_device}</td>
            <td>${device.pc_set_name || '<span class="text-danger">Unassigned</span>'}</td>
            <td>
                <span class="badge bg-${device.pc_set_name ? 'success' : 'warning'}">
                    ${device.pc_set_name ? 'Assigned' : 'Unassigned'}
                </span>
            </td>
            <td>
                ${isCurrentPcSet ? 
                    '<span class="badge bg-success">Current Set</span>' :
                    `<button class="btn btn-sm btn-primary" onclick="assignDevice('${device.id}', '${deviceType}')">
                        Assign to ${pcSetName}
                    </button>`
                }
            </td>
        `;
        tableBody.appendChild(row);
    });
    
    modal.show();
}

function assignDevice(deviceId, deviceType) {
    if (!currentPcSetName) {
        alert('No PC Set selected!');
        return;
    }
    
    // Show confirmation dialog
    if (confirm(`Are you sure you want to assign this ${deviceType} to ${currentPcSetName}?`)) {
        // Create form data
        const formData = new FormData();
        formData.append('device_id', deviceId);
        formData.append('pc_set_name', currentPcSetName);
        
        // Send update request
        fetch('update_pc_set.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Update local data
                const deviceIndex = allDevices.findIndex(device => device.id === deviceId);
                if (deviceIndex !== -1) {
                    allDevices[deviceIndex].pc_set_name = currentPcSetName;
                }
                
                // Refresh the modal display
                showDevices(deviceType, currentPcSetName);
                
                // Show success message
                alert('Device assigned successfully!');
                
                // Reload the page to refresh the PC sets display
                window.location.reload();
            } else {
                alert('Error assigning device: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error assigning device. Please try again.');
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