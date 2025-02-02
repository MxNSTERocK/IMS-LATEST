<form id="updateForm">
    <input type="text" name="firstname" id="firstname" placeholder="First Name">
    <input type="text" name="lastname" id="lastname" placeholder="Last Name">
    <input type="email" name="email" id="email" placeholder="Email">
    <input type="text" name="contact" id="contact" placeholder="Contact">
    
    <select name="status" id="status">
        <option value="">Select Status</option>
        <option value="available">Available</option>
        <option value="defective">Defective</option>
        <option value="dispose">Dispose</option>
        <option value="repair">Repair</option>
    </select>
    
    <button type="submit" id="submitBtn" disabled>Submit</button>
</form>
 
<!-- Modal for Device Remarks -->
<div id="remarksModal" style="display:none;">
    <h2>Device Remarks</h2>
    <input type="text" id="deviceRemarks" placeholder="Enter device remark">
    <button type="button" id="saveRemarks">Save</button>
</div>
 
<script>
    $(document).ready(function() {
    $('#status').on('change', function() {
        const status = $(this).val();
        
        // Check status value and handle conditions
        if (status === 'repair') {
            $('#remarksModal').show(); // Show modal for repair status
            $('#submitBtn').prop('disabled', true); // Disable submit button
        } else if (status === 'available' || status === 'defective' || status === 'dispose') {
            $('#remarksModal').hide(); // Hide modal if not 'repair'
            $('#submitBtn').prop('disabled', false); // Enable submit button
        } else {
            $('#submitBtn').prop('disabled', true); // Disable if no valid option selected
        }
    });
 
    // When 'Save' button in modal is clicked
    $('#saveRemarks').on('click', function() {
        const deviceRemark = $('#deviceRemarks').val().trim();
        
        if (deviceRemark !== '') {
            $('#remarksModal').hide(); // Hide modal if remark is filled
            $('#submitBtn').prop('disabled', false); // Enable submit button
        } else {
            alert("Device Remark is required for repair status."); // Alert if blank
            $('#submitBtn').prop('disabled', true); // Keep submit button disabled
        }
    });
 
    // Submit form using AJAX
    $('#updateForm').on('submit', function(e) {
        e.preventDefault();
        
        // Collect form data
        const formData = $(this).serialize();
        
        $.ajax({
            type: "POST",
            url: "your_update_url.php",
            data: formData,
            success: function(response) {
                // Handle success
                alert("Data updated successfully!");
            },
            error: function() {
                // Handle error
                alert("There was an error updating the data.");
            }
        });
    });
});
</script>