<script>
    // Toast Notification
    // const toastMixin = Swal.mixin({
    //     toast: true,
    //     position: 'top-end',
    //     showConfirmButton: false,
    //     timer: 3000,
    //     timerProgressBar: true,
    //     didOpen: (toast) => {
    //         toast.addEventListener('mouseenter', Swal.stopTimer);
    //         toast.addEventListener('mouseleave', Swal.resumeTimer);
    //     }
    // });

    function addDevice(id, name, serial) {
        const selectedDevicesDiv = document.getElementById('selectedDevices');

        if (selectedDevicesDiv.querySelector(`[data-id="${id}"]`)) {
            toastMixin.fire({
                icon: 'warning',
                title: 'Device already selected!'
            });
            return;
        }

        const deviceElement = document.createElement('div');
        deviceElement.classList.add('device-item', 'badge', 'bg-primary', 'text-white', 'm-1');
        deviceElement.setAttribute('data-id', id);
        deviceElement.innerHTML = `
        ${name} (${serial})
        <button type="button" class="btn-close btn-sm ms-1" onclick="removeDevice('${id}')"></button>
    `;
        selectedDevicesDiv.appendChild(deviceElement);
    }

    function removeDevice(id) {
        const selectedDevicesDiv = document.getElementById('selectedDevices');
        const deviceElement = selectedDevicesDiv.querySelector(`[data-id="${id}"]`);
        if (deviceElement) {
            selectedDevicesDiv.removeChild(deviceElement);
        }
    }

    function clearInput() {
        document.getElementById('selectedDevices').innerHTML = '';
    }

    function submitItsRequest(event) {
        event.preventDefault();

        // Show the spinner when the request is being processed
        document.getElementById('spinner').style.display = 'block';

        const selectedDevicesDiv = document.getElementById('selectedDevices');
        const devices = Array.from(selectedDevicesDiv.children).map(device => ({
            id: device.getAttribute('data-id'),
        }));

        const borrowerName = document.getElementById('borrowers_name').value.trim();
        const borrowerEmail = document.getElementById('borrowers_email').value.trim();
        const borrowersDate = document.getElementById('date_deployed').value.trim();
        const returnDate = document.getElementById('borrowers_returned_date').value.trim();

        if (!borrowerName || !borrowerEmail || !borrowersDate || !returnDate || devices.length === 0) {
            toastMixin.fire({
                icon: 'error',
                title: 'Please fill all fields and select at least one device.'
            });
            // Hide the spinner if validation fails
            document.getElementById('spinner').style.display = 'none';
            return;
        }

        const formData = {
            borrowerName,
            borrowerEmail,
            borrowersDate,
            devices,
            dateReturn: returnDate
        }; 

        $('#submitItsRequestBtn').prop('disabled', true);

        $.ajax({
            type: 'POST',
            url: 'query/all_request.php',
            data: JSON.stringify(formData),
            contentType: 'application/json',
            success: function(response) {
                try {
                    const jsonResponse = JSON.parse(response);
                    if (jsonResponse.success) {
                        toastMixin.fire({
                            icon: 'success',
                            title: 'Request submitted successfully!'
                        });

                        clearInput();
                        // updateActiveDevicesList(jsonResponse.activeDevices);

                        // Reload the page after a delay to allow the toast to display
                        setTimeout(() => {
                            location.reload();
                        }, 1500); // Adjust the delay as needed
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: `Error: ${jsonResponse.error}`
                        });
                    }
                } catch (error) {
                    console.error('Response parsing error:', error);
                    toastMixin.fire({
                        icon: 'error',
                        title: 'Unexpected error occurred!'
                    });
                }
            },
            error: function(xhr, status, error) {
                toastMixin.fire({
                    icon: 'error',
                    title: `AJAX error: ${error}`
                });
            },
            complete: function() {
                $('#submitItsRequestBtn').prop('disabled', false);
                // Hide the spinner after the AJAX request is completed (whether successful or not)
                document.getElementById('spinner').style.display = 'none';
            }
        });
    }

    // function updateActiveDevicesList(activeDevices) {
    //     const deviceButtonsDiv = document.getElementById('deviceButtons');
    //     deviceButtonsDiv.innerHTML = '';

    //     if (activeDevices.length > 0) {
    //         activeDevices.forEach(device => {
    //             const button = document.createElement('button');
    //             button.classList.add('device-button', 'btn', 'btn-secondary', 'm-1');
    //             button.type = 'button';
    //             button.onclick = function() {
    //                 addDevice(device.id, device.name, device.serial);
    //             };
    //             button.innerHTML = `${device.name}<br>${device.serial}`;
    //             deviceButtonsDiv.appendChild(button);
    //         });
    //     } else {
    //         deviceButtonsDiv.innerHTML = '<p>No active devices available.</p>';
    //     }
    // }
</script>