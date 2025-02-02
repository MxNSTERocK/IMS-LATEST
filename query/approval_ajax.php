<script>
    $(document).ready(function() {
        // Function to get the query parameter
        function getQueryParam(name) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(name);
        }

        // Event listener for approve/disapprove buttons
        $(document).on('click', '.approveRequestBtn, .disapproveRequestBtn', function() {
            const approvalStatus = $(this).data('status'); // "approve" or "disapprove"
            const selectedDeviceId = $('#deviceSelect').val(); // Get the selected device ID

            if (approvalStatus === 'approve' && !selectedDeviceId) {
                toastMixin.fire({
                    icon: 'error',
                    title: 'Please select a device before approving'
                });
                return;
            }

            // Disable button to prevent multiple submissions
            const $btn = $(this);
            $btn.prop('disabled', true);

            // Prepare data for AJAX
            const requestData = {
                update_approval: true,
                id: getQueryParam('id'),
                approval_status: approvalStatus,
                device_value: (approvalStatus === 'approve') ? selectedDeviceId : '',
                its_device: $('#its_device').val(),
                borrow_date: getQueryParam('borrow_date'), // Added borrow_date here
                returned_date: getQueryParam('returned_date') // Added returned_date here
            };


            // AJAX request
            $.ajax({
                type: 'POST',
                url: 'query/approval_code.php', // Backend endpoint for handling approvals
                data: requestData,
                success: function(response) {
                    $btn.prop('disabled', false); // Re-enable the button

                    try {
                        const res = JSON.parse(response); // Parse the JSON response
                        if (res.status === 200) {
                            toastMixin.fire({
                                icon: 'success',
                                title: res.message || 'Action completed successfully'
                            });

                            // Redirect to index.php after a delay
                            setTimeout(() => {
                                window.location.href = 'index.php';
                            }, 3000);
                        } else {
                            toastMixin.fire({
                                icon: 'error',
                                title: res.message || 'An error occurred'
                            });
                        }
                    } catch (e) {
                        console.error('Error parsing response:', e, response);
                        toastMixin.fire({
                            icon: 'error',
                            title: 'Unexpected response from the server.'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error, xhr.responseText);
                    toastMixin.fire({
                        icon: 'error',
                        title: 'Failed to process the request.'
                    });
                    $btn.prop('disabled', false); // Re-enable the button
                }
            });
        });
    });
</script>

<script>
    $(document).ready(function() {
        // Event listener for approve/disapprove buttons
        $(document).on('click', '.approveGatePassBtn, .disapproveGatePassRequestBtn', function() {
            const approvalStatus = $(this).data('status'); // "approve" or "disapprove"

            // Disable button to prevent multiple submissions
            const $btn = $(this);
            $btn.prop('disabled', true);

            // Prepare data for AJAX
            const requestData = {
                property_approval: true,
                id: $('#id').val(),
                approval_status: approvalStatus,
                its_device: $('#its_device').val(),
                borrowers_email: $('input[name="emp_email"]').val(), // Corrected key
                borrowers_name: $('input[name="emp_name"]').val(), // Corrected key
                device_serial: $('input[name="serial"]').val(), // Corrected key
                borrow_date: $('input[name="date_deployed"]').val(), // Corrected key
                returned_date: $('input[name="returned_date"]').val() // Corrected key
            };

            // AJAX request
            $.ajax({
                type: 'POST',
                url: 'query/approval_code.php', // Backend endpoint for handling approvals
                data: requestData,
                success: function(response) {
                    $btn.prop('disabled', false); // Re-enable the button

                    try {
                        const res = JSON.parse(response); // Parse the JSON response
                        if (res.status === 200) {
                            toastMixin.fire({
                                icon: 'success',
                                title: res.message || 'Action completed successfully'
                            });

                            // Redirect to index.php after a delay
                            setTimeout(() => {
                                window.location.href = 'index.php';
                            }, 3000);
                        } else {
                            toastMixin.fire({
                                icon: 'error',
                                title: res.message || 'An error occurred'
                            });
                        }
                    } catch (e) {
                        console.error('Error parsing response:', e, response);
                        toastMixin.fire({
                            icon: 'error',
                            title: 'Unexpected response from the server.'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error, xhr.responseText);
                    toastMixin.fire({
                        icon: 'error',
                        title: 'Failed to process the request.'
                    });
                    $btn.prop('disabled', false); // Re-enable the button
                }
            });
        });
    });
</script>