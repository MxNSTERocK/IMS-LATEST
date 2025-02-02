<script>
    const toastMixin = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    function addDevice(deviceName, deviceCount) {
        console.log('Device Added:', deviceName, 'Count:', deviceCount); // Debug log

        const selectedDevicesDiv = document.getElementById('selectedDevices');

        // Check if device is already selected
        if (selectedDevicesDiv.querySelector(`[data-type="${deviceName}"]`)) {
            toastMixin.fire({
                icon: 'warning',
                title: `${deviceName} already selected!`
            });
            return;
        }

        // Check if device is out of stock
        if (deviceCount <= 0) {
            toastMixin.fire({
                icon: 'error',
                title: `${deviceName} is no longer available!`
            });
            return;
        }

        // Add device to the selection
        const deviceElement = document.createElement('div');
        deviceElement.classList.add('device-item', 'badge', 'bg-primary', 'text-white', 'm-1');
        deviceElement.setAttribute('data-type', deviceName);
        deviceElement.innerHTML = `
        ${deviceName}
        <button type="button" class="btn-close btn-sm ms-1" onclick="removeDevice('${deviceName}', ${deviceCount})"></button>
    `;
        selectedDevicesDiv.appendChild(deviceElement);

        // Update button text and availability
        const button = document.getElementById(`btn-${deviceName}`);
        const updatedCount = deviceCount - 1;
        button.innerHTML = updatedCount > 0 ? deviceName : `${deviceName} (Out of Stock)`;
        button.disabled = updatedCount <= 0; // Disable button if stock is zero
    }

    function removeDevice(deviceName, deviceCount) {
        const selectedDevicesDiv = document.getElementById('selectedDevices');
        const deviceElement = selectedDevicesDiv.querySelector(`[data-type="${deviceName}"]`);
        selectedDevicesDiv.removeChild(deviceElement);

        const button = document.getElementById(`btn-${deviceName}`);
        button.disabled = false;
        button.innerHTML = deviceName;

        // Send PUT request to return the device
        $.ajax({
            type: 'PUT',
            url: 'query/request_device.php',
            data: {
                deviceName: deviceName
            },
            success: function(response) {
                const res = JSON.parse(response);
                if (res.success) {
                    toastMixin.fire({
                        icon: 'success',
                        title: res.message
                    });
                } else {
                    toastMixin.fire({
                        icon: 'error',
                        title: res.message
                    });
                }
            },
            error: function(xhr, status, error) {
                toastMixin.fire({
                    icon: 'error',
                    title: `Error: ${error}`
                });
            }
        });
    }

    function clearInput() {
        // Clear selected devices
        document.getElementById('selectedDevices').innerHTML = '';

        // Enable all buttons and reset text
        const buttons = document.querySelectorAll('.device-button');
        buttons.forEach(button => {
            button.disabled = false;
            button.innerHTML = button.id.replace('btn-', '').replace(/-/g, ' ');
        });
    }

    function requestDevice(deviceName) {
        console.log('Requesting device:', deviceName);

        $.ajax({
            type: 'POST', 
            url: 'query/request_device.php',
            data: {
                deviceName: deviceName
            },
            success: function(response) {
                const res = JSON.parse(response);

                if (res.success) {
                    toastMixin.fire({
                        icon: 'success',
                        title: `${deviceName} requested successfully!`
                    });

                    // Update the button state based on the remaining devices
                    updateDeviceButton(deviceName, res.deviceCount);
                } else {
                    toastMixin.fire({
                        icon: 'error',
                        title: res.message || 'Error occurred while processing the request.'
                    });
                }
            },
            error: function(xhr, status, error) {
                toastMixin.fire({
                    icon: 'error',
                    title: `Error: ${error}`
                });
            }
        });
    }

    // Function to update the button state
    function updateDeviceButton(deviceName, deviceCount) {
        const button = document.getElementById(`btn-${deviceName}`);

        if (deviceCount <= 0) {
            button.innerHTML = `${deviceName} (Out of Stock)`;
            button.disabled = true;
        } else {
            button.innerHTML = deviceName;
            button.disabled = false;
        }
    }

    function submitItsRequest(event) {
        event.preventDefault();

        const selectedDevices = document.getElementsByClassName('device-item');
        const selectedDeviceNames = [];
        for (let i = 0; i < selectedDevices.length; i++) {
            selectedDeviceNames.push(selectedDevices[i].innerText.trim());
        }

        // Make AJAX calls for each selected device 
        selectedDeviceNames.forEach(deviceName => {
            requestDevice(deviceName);
        });

        // Include user_role value
        const userRole = document.querySelector('input[name="user_role"]').value;
        const gatePass = document.querySelector('input[name="gatepass"]').value;

        // Proceed to submit the borrow request after all devices are processed
        const payload = {
            borrowers_email: document.getElementById('borrowers_email').value,
            borrowers_name: document.getElementById('borrowers_name').value,
            date_deployed: document.getElementById('date_deployed').value,
            borrowers_returned_date: document.getElementById('borrowers_returned_date').value,
            selectedDevices: selectedDeviceNames, // Sending an array directly
            user_role: userRole, // Include user_role in the payload
            gatepass: gatePass // Include gatepass in the payload
        };

        $.ajax({
            url: 'query/borrow_code.php',
            type: 'POST',
            data: JSON.stringify(payload), // Convert object to JSON string
            contentType: 'application/json',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    toastMixin.fire({
                        icon: 'success',
                        title: response.message
                    });

                    document.getElementById('itsRequestForm').reset();
                    document.getElementById('selectedDevices').innerHTML = '';

                    setTimeout(() => {
                        location.reload();
                    }, 3000); // Adjust delay time as needed

                } else {
                    toastMixin.fire({
                        icon: 'error',
                        title: response.message
                    });
                }
            },
            error: function(xhr, status, error) {
                toastMixin.fire({
                    icon: 'error',
                    title: `Error: ${error}`
                });
            }
        });
    }

    // Fetch the borrow history based on the borrower email
    function fetchBorrowHistory(borrowersEmail) {
        $.ajax({
            type: 'GET',
            url: 'query/fetch_borrow_history.php',
            data: {
                borrowers_email: borrowersEmail
            },
            success: function(response) {
                const res = JSON.parse(response);
                if (res.success) {
                    displayBorrowHistory(res.borrowHistory);
                } else {
                    toastMixin.fire({
                        icon: 'error',
                        title: res.message || 'Error fetching borrow history.'
                    });
                }
            },
            error: function(xhr, status, error) {
                toastMixin.fire({
                    icon: 'error',
                    title: `Error: ${error}`
                });
            }
        });
    }

    function displayBorrowHistory(history) {
        const historyContainer = document.getElementById('borrowHistoryContainer');
        historyContainer.innerHTML = ''; // Clear previous history

        history.forEach(item => {
            const historyItem = document.createElement('div');
            historyItem.classList.add('history-item');
            historyItem.innerHTML = `
            <p>Device: ${item.device_name}</p>
            <p>Status: ${item.status}</p>
            <p>Borrowed on: ${item.borrow_date}</p>
            ${item.return_date ? `<p>Returned on: ${item.return_date}</p>` : ''}
        `;
            historyContainer.appendChild(historyItem);
        });
    }
</script>