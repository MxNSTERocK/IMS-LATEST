<script>
    //////////////////////////////////////////// CLEARANCE //////////////////////////////////////////////////

    $(document).on('click', '.editBorrowDeviceBtn', function() {
    console.log("Button clicked");
    var id = $(this).val(); // Captures the ID
    console.log(id); // For debugging the ID
    $.ajax({
        type: "GET",
        url: "query/code.php?id=" + id, // The request to fetch device data
        success: function(response) {
            console.log("Response from server:", response); // Check the raw response
            var res = jQuery.parseJSON(response); // Parse the response
            console.log(res); // Log parsed response
            if (res.status == 404) {
                alert(res.message);
            } else if (res.status == 200) {
                // Prepopulate form fields
                $('#id').val(res.data.id); // Ensure you have an input field with this ID
                $('#status').val(res.data.status);
                $('#editBorrowDeviceModal').modal('show'); // Show the modal
            }
        }
    });
});


//////////////////////////////////////// UPDATE BORROWER DEVICE ////////////////////////////////////////////////

    $(document).on('submit', '#updateBorrowDeviceForm', function(e) {
    e.preventDefault(); // Prevent form submission

    var formData = new FormData(this); // Collect form data
    formData.append("update_borrow_device", true); // Append extra data for identification

    $.ajax({
        type: "POST",
        url: "query/code.php", // URL to handle POST request
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            var res = jQuery.parseJSON(response); // Parse the response

            if (res.status == 200) {
                toastMixin.fire({
                    icon: 'success',
                    title: res.message || 'User updated successfully'
                });

                // Hide the modal and reset form
                $('#editBorrowDeviceModal').modal('hide');
                $('#updateBorrowDeviceForm')[0].reset();

                // Reload the table with updated data
                $('#cleranceTable').load(location.href + " #cleranceTable");
            } else if (res.status == 422) {
                toastMixin.fire({
                    icon: 'error',
                    title: res.message || 'Validation error'
                });
            } else if (res.status == 500) {
                toastMixin.fire({
                    icon: 'error',
                    title: res.message || 'Internal server error'
                });
            }
        },
        error: function(xhr, status, error) {
            toastMixin.fire({
                icon: 'error',
                title: 'An error occurred: ' + error
            });
        },
        complete: function() {
            $('#submitBtn').prop('disabled', false);
        }
    });
});
</script>