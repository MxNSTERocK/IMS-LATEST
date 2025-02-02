<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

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

    //////////////////////////////////////////// LOGIN  //////////////////////////////////////////////////////////////////////////

    $(document).ready(function() {
        $('#loginForm').on('submit', function(e) {
            e.preventDefault();

            $('#loginBtn').prop('disabled', true); // Disable button

            var email = $('#email').val();
            var password = $('#password').val();

            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: {
                    email: email,
                    password: password,
                    login_user: true
                },
                success: function(response) {
                    var res = jQuery.parseJSON(response);

                    // Handle rate limiting error
                    if (res.status === 429) {
                        // Display the rate-limiting message
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'Too many requests. Please try again later.'
                        });
                    } else if (res.status === 200) {
                        // Successful login without 2FA
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Login successful'
                        });
                        setTimeout(function() {
                            window.location.href = 'index.php';
                        }, 1000);
                    } else if (res.status === 2) {
                        // Prompt for verification code if 2FA is required
                        var verificationCode = prompt(res.message);
                        if (verificationCode) {
                            verifyCode(email, verificationCode);
                        }
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'Invalid login credentials'
                        });
                    }

                    $('#loginBtn').prop('disabled', false); // Re-enable button
                },
                error: function(xhr, status, error) {
                    // Handle AJAX errors
                    console.error('AJAX Error:', error);
                    $('#loginBtn').prop('disabled', false); // Re-enable button
                }
            });
        });

        function verifyCode(email, code) {
            $.ajax({
                type: 'POST',
                url: 'query/verify_totp.php',
                data: {
                    code: code
                },
                success: function(response) {
                    var res = jQuery.parseJSON(response);
                    if (res.status === 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: 'Verification successful, logging in...'
                        });
                        setTimeout(function() {
                            window.location.href = 'index.php';
                        }, 1000);
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message
                        });
                    }
                }
            });
        }
    });

    //////////////////////////////////////////// ADD USER //////////////////////////////////////////////////////////////////////////

    $(document).ready(function() {
        $('#addUserForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            formData.append("save_user", true);

            // Password validation
            if ($('input[name="password"]').val() !== $('input[name="confirm_password"]').val()) {
                toastMixin.fire({
                    icon: 'error',
                    title: 'Passwords do not match'
                });
                return;
            }

            $('#submitBtn').prop('disabled', true);

            // AJAX request
            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    var res = jQuery.parseJSON(response);

                    if (res.status === 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message
                        });
                        $('#addUserModal').modal('hide');
                        $('#addUserForm')[0].reset();
                        $('#users').load(location.href + " #users");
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
                        title: 'An error occurred: ' + error
                    });
                },
                complete: function() {
                    $('#submitBtn').prop('disabled', false);
                }
            });
        });
    });

    //////////////////////////////////////////// FETCH USERS  //////////////////////////////////////////////////////////////////////////

    $(document).on('click', '.editUserBtn', function() {
        var id = $(this).val();

        $.ajax({
            type: "GET",
            url: "query/code.php?id=" + id,
            success: function(response) {
                var res = jQuery.parseJSON(response);
                if (res.status == 404) {
                    alert(res.message);
                } else if (res.status == 200) {
                    $('#id').val(res.data.id);
                    $('#employee_id').val(res.data.employee_id);
                    $('#firstname').val(res.data.firstname);
                    $('#lastname').val(res.data.lastname);
                    $('#email').val(res.data.email);

                    // Mask the password fields
                    $('#password').val('*****'); // Masked value
                    $('#confirm_password').val('*****'); // Masked value

                    // Store the actual hashed password in a hidden field
                    $('#current_password').val(res.data.password);

                    $('#status').val(res.data.status);
                    $('#user_role').val(res.data.user_role);
                    $('#userEditModal').modal('show');
                }
            }
        });
    });



    //////////////////////////////////////////// UPDATE USERS  //////////////////////////////////////////////////////////////////////////

    $(document).on('submit', '#updateUser', function(e) {
        e.preventDefault(); // Prevent the form from submitting normally

        // Get the password and confirm password values
        var password = $('#password').val();
        var confirmPassword = $('#confirm_password').val();

        // Check if the passwords match
        if (password !== confirmPassword) {
            toastMixin.fire({
                icon: 'error',
                title: 'Password and Confirm Password do not match!'
            });
            return; // Prevent the form from being submitted
        }

        // If passwords match, proceed with form submission
        var formData = new FormData(this);
        formData.append("update_user", true);

        $.ajax({
            type: "POST",
            url: "query/code.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var res = jQuery.parseJSON(response);

                if (res.status == 200) {
                    toastMixin.fire({
                        icon: 'success',
                        title: res.message || 'User updated successfully'
                    });

                    // Hide the modal and reset the form
                    $('#userEditModal').modal('hide');
                    $('#updateUser')[0].reset();

                    // Reload the users list (if needed)
                    $('#users').load(location.href + " #users");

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


    //////////////////////////////////////////// EDIT FETCH ROLE  //////////////////////////////////////////////////////////////////////////

    $(document).on('click', '.editRoleBtn', function() {
        var id = $(this).val();
        var tableName = 'table_user_role'; // Set the table name dynamically as needed
        console.log("Editing ID:", id);

        $.ajax({
            type: "GET",
            url: "query/code.php?id=" + id,
            data: { id: id, table_name: tableName }, // Pass both id and table_name

            success: function(response) {
                var res = jQuery.parseJSON(response);
                if (res.status === 404) {
                    alert(res.message);
                } else if (res.status === 200) {
                    $('#role_id').val(res.data.id || id);
                    $('#role_role').val(res.data.role || '');
                    $('#role_status').val(res.data.status || '');

                    $('#modalUpdateRole').modal('show');
                }
            }
        });
    });

    //////////////////////////////////////////// UPDATE ROLE  //////////////////////////////////////////////////////////////////////////

    $(document).on('submit', '#updateRoleForm', function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        formData.append("update_role", true);

        $('#submitUpdateBtn').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "query/code.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var res = jQuery.parseJSON(response);

                if (res.status == 200) {
                    toastMixin.fire({
                        icon: 'success',
                        title: res.message || 'Role updated successfully'
                    });

                    $('#modalUpdateRole').modal('hide');
                    $('#updateRoleForm')[0].reset();

                    $('#tableRole').load(location.href + " #tableRole");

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
                $('#submitUpdateBtn').prop('disabled', false);
            }
        });
    });



    //////////////////////////////////////////// UPDATE DEVICE CATEGORY  //////////////////////////////////////////////////////////////////////////

    $(document).on('submit', '#UpdateCategoryDeviceForm', function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        formData.append("update_category_device", true);

        $('#submitUpdateDeviceBtn').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "query/code.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var res = jQuery.parseJSON(response);

                if (res.status == 200) {
                    toastMixin.fire({
                        icon: 'success',
                        title: res.message || 'Role updated successfully'
                    });

                    $('#modalUpdateDevice').modal('hide');
                    $('#UpdateCategoryDeviceForm')[0].reset();

                    $('#deviceTable').load(location.href + " #deviceTable");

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
                $('#submitUpdateDeviceBtn').prop('disabled', false);
            }
        });
    });

    //////////////////////////////////////////// UPDATE PERIPHERAL CATEGORY  //////////////////////////////////////////////////////////////////////////

        $(document).on('submit', '#UpdateCategoryConsumableForm', function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        formData.append("update_category_consumable", true);

        $('#submitUpdateConsumableBtn').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "query/code.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var res = jQuery.parseJSON(response);

                if (res.status == 200) {
                    toastMixin.fire({
                        icon: 'success',
                        title: res.message || 'Role updated successfully'
                    });

                    $('#modalUpdateConsumable').modal('hide');
                    $('#UpdateCategoryConsumableForm')[0].reset();

                    $('#consumableTable').load(location.href + " #consumableTable");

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
                $('#submitUpdateConsumableBtn').prop('disabled', false);
            }
        });
    });

    //////////////////////////////////////////// UPDATE PERIPHERAL CATEGORY  //////////////////////////////////////////////////////////////////////////

    $(document).on('submit', '#UpdateCategoryPeripheralForm', function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        formData.append("update_category_peripheral", true);

        $('#submitUpdatePeripheralBtn').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "query/code.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var res = jQuery.parseJSON(response);

                if (res.status == 200) {
                    toastMixin.fire({
                        icon: 'success',
                        title: res.message || 'Role updated successfully'
                    });

                    $('#modalUpdatePeripheral').modal('hide');
                    $('#UpdateCategoryPeripheralForm')[0].reset();

                    $('#peripheralTable').load(location.href + " #peripheralTable");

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
                $('#submitUpdatePeripheralBtn').prop('disabled', false);
            }
        });
    });


    //////////////////////////////////////////// FETCH BORROWERS /////////////////////////////////////////////////////////////

    $(document).on('click', '.editBorrowersBtn', function() {
        var id = $(this).val();
        var tableName = 'table_borrowers_users'; // Set the table name dynamically as needed
        console.log("Editing ID:", id);

        $.ajax({
            type: "GET",
            url: "query/code.php?id=" + id,
            data: { id: id, table_name: tableName }, // Pass both id and table_name

            success: function(response) {
                console.log("Raw Response:", response); // Log raw response for debugging

                var res = jQuery.parseJSON(response);
                if (res.status === 404) {
                    alert(res.message);
                } else if (res.status === 200) {
                    $('#borrowers_id').val(res.data.id || id);
                    $('#borrowers_firstname').val(res.data.firstname || '');
                    $('#borrowers_lastname').val(res.data.lastname || '');
                    $('#borrowers_email').val(res.data.email || '');
                    $('#borrowers_department').val(res.data.department || '');
                    // $('#borrowers_status').val(res.data.borrowers_status || '');

                    $('#modalUpdateBorrowers').modal('show');
                }
            }
        });
    });

    //////////////////////////////////////////// UPDATE BORROWERS  //////////////////////////////////////////////////////////////////////////

    $(document).on('submit', '#updateBorrowersForm', function(e) {
        e.preventDefault();

        if (!$('#borrowers_firstname').val() || !$('#borrowers_lastname').val() || !$('#borrowers_email').val()) {
            toastMixin.fire({
                icon: 'error',
                title: 'Please fill in all required fields.'
            });
            return;
        }

        var formData = new FormData(this);
        formData.append("update_borrowers", true);

        $('#updateBorrowersBtn').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "query/code.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var res = jQuery.parseJSON(response);

                if (res.status === 200) {
                    toastMixin.fire({
                        icon: 'success',
                        title: res.message || 'Borrower updated successfully'
                    });
                    $('#modalUpdateBorrowers').modal('hide');
                    $('#updateBorrowersForm')[0].reset();

                    $('#tableBarrower').load(location.href + " #tableBarrower > *"); // Reload only the table content
                } else if (res.status === 422) {
                    toastMixin.fire({
                        icon: 'error',
                        title: res.message || 'Validation error'
                    });
                } else if (res.status === 500) {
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
                $('#updateBorrowersBtn').prop('disabled', false);
            }
        });
    });


    //////////////////////////////////////////// FETCH LOCATION //////////////////////////////////////////////////////////////////////////

    $(document).on('click', '.editLocationBtn', function() {
        var id = $(this).val(); // Get the ID from the clicked button
        var tableName = 'table_location'; // Set the table name dynamically as needed
        console.log("Editing ID:", id);

        $.ajax({
            type: "GET",
            url: "query/code.php?id=" + id, // Correct URL structure
            data: { id: id, table_name: tableName }, // Pass both id and table_name
            success: function(response) {

                var res = JSON.parse(response); // Parse the JSON response correctly
                if (res.status == 404) {
                    alert(res.message); // Show alert if location not found
                } else if (res.status == 200) {
                    // Populate modal fields with fetched data
                    $('#location_id').val(res.data.id); // Set ID
                    $('#location_building').val(res.data.building); // Set Building dropdown
                    $('#location_floor').val(res.data.floor); // Set Floor dropdown
                    $('#location_room').val(res.data.room); // Set Room input
                    $('#location_status').val(res.data.status); // Set Status dropdown
                    $('#updateLocationModal').modal('show'); // Show modal
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching location:', error);
                alert('An error occurred while fetching the location data.');
            }
        });
    });

    //////////////////////////////////////////// EDIT FETCH CONSUMABLE //////////////////////////////////////////////////////////////////////////

    $(document).on('click', '.editConsumableBtn', function() {
        var id = $(this).val();

        $.ajax({
            type: "GET",
            url: "query/other_code.php?id=" + id,
            success: function(response) {
                console.log('Server Response:', response);
                var res = jQuery.parseJSON(response);
                if (res.status == 404) {
                    alert(res.message);
                } else if (res.status == 200) {
                    // Clear the form before populating
                    $('#updateConsumableForm')[0].reset();

                    $('#consumable_id').val(res.data.id);
                    $('#consumable_name').val(res.data.consumable);
                    $('#consumable_brand').val(res.data.brand);
                    $('#consumable_model').val(res.data.model);
                    $('#consumable_quantity').val(res.data.quantity);
                    $('#consumable_location').val(res.data.location);
                    $('#consumable_accountable').val(res.data.accountable);
                    $('#consumable_department').val(res.data.department);
                    $('#consumable_date_requested').val(res.data.date_requested);

                    $('#updateConsumableModal').modal('show');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching Consumable:', error);
                alert('An error occurred while fetching the consumable data.');
            }
        });
    });

    //////////////////////////////////////////// EDIT FETCH CONSUMABLE //////////////////////////////////////////////////////////////////////////

    $(document).on('click', '.editPeripheralBtn', function() {
        var id = $(this).val();

        $.ajax({
            type: "GET",
            url: "query/code.php?id=" + id,
            success: function(response) {
                console.log('Server Response:', response);
                var res = jQuery.parseJSON(response);
                if (res.status == 404) {
                    alert(res.message);
                } else if (res.status == 200) {
                    // Clear the form before populating
                    $('#updatePeripheralForm')[0].reset();

                    $('#peripheral_id').val(res.data.id);
                    $('#peripheral_peripheral').val(res.data.peripheral);
                    $('#peripheral_brand').val(res.data.brand);
                    $('#peripheral_model').val(res.data.model);
                    $('#peripheral_measure').val(res.data.measure);
                    $('#peripheral_measurement').val(res.data.measurement);
                    $('#peripheral_date_requested').val(res.data.date_requested);

                    $('#updatePeripheralModal').modal('show');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching Consumable:', error);
                alert('An error occurred while fetching the consumable data.');
            }
        });
    });


    //////////////////////////////////////////// UPDATE CONSUMABLE  //////////////////////////////////////////////////////////////////////////

    $(document).on('submit', '#updateConsumableForm', function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        formData.append("update_consumable", true);

        $('#updateConsumableBtn').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "query/code.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var res = jQuery.parseJSON(response);
                console.log(response);

                if (res.status == 200) {
                    toastMixin.fire({
                        icon: 'success',
                        title: res.message || 'Consumable updated successfully'
                    });

                    $('#updateConsumableModal').modal('hide');
                    $('#updateConsumableForm')[0].reset();

                    // Refresh the table or update the view
                    $('#consumableTable').load(location.href + " #consumableTable > *"); // Reload only the table content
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
                $('#updateConsumableBtn').prop('disabled', false);
            }
        });
    });

    //////////////////////////////////////////// UPDATE PERIPHERAL //////////////////////////////////////////////////////////////////////////

    $(document).on('submit', '#updatePeripheralForm', function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        formData.append("update_peripheral", true);

        // Debug: Log the form data
        for (var pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }

        $('#updatePeripheralBtn').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "query/code.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                try {
                    var res = typeof response === 'object' ? response : JSON.parse(response);
                    console.log("Server response:", res); // Debug: Log the server response

                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message
                        });

                        $('#updatePeripheralModal').modal('hide');
                        $('#updatePeripheralForm')[0].reset();
                        $('#peripheralTable').load(location.href + " #peripheralTable > *");
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'An error occurred'
                        });
                    }
                } catch (e) {
                    console.error("JSON parsing error:", e);
                    console.log("Raw response:", response);
                    toastMixin.fire({
                        icon: 'error',
                        title: 'Invalid server response'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error("Ajax error:", error);
                toastMixin.fire({
                    icon: 'error',
                    title: 'An error occurred: ' + error
                });
            },
            complete: function() {
                $('#updatePeripheralBtn').prop('disabled', false);
            }
        });
    });

    //////////////////////////////////////////// UPDATE LOCATION  //////////////////////////////////////////////////////////////////////////

    $(document).on('submit', '#updateLocationForm', function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        console.log([...formData.entries()]); // Log all form data
        formData.append("update_location", true);

        $('#updateLocationBtn').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "query/code.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log('Server Response:', response);
                var res = jQuery.parseJSON(response);

                if (res.status == 200) {
                    toastMixin.fire({
                        icon: 'success',
                        title: res.message || 'Location updated successfully'
                    });

                    $('#updateLocationModal').modal('hide');
                    $('#updateLocationForm')[0].reset();

                    // Refresh the table or update the view
                    $('#tableLocation').load(location.href + " #tableLocation > *"); // Reload only the table content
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
                $('#updateLocationBtn').prop('disabled', false);
            }
        });
    });

    $('#viewUserModal').on('hidden.bs.modal', function() {
        $(this).find('form').trigger('reset');
    });

    //////////////////////////////////////////// VIEW CONSUMABLE || PERIPHERALS-CONSUMABLE.PHP  //////////////////////////////////////////////////////////////////////////

    $(document).on('click', '.viewUserBtn', function() {

        var id = $(this).val();
        $.ajax({
            type: "GET",
            url: "query/code.php?id=" + id,
            success: function(response) {

                var res = jQuery.parseJSON(response);
                if (res.status == 404) {

                    alert(res.message);
                } else if (res.status == 200) {

                    $('#view_employee_id').val(res.data.employee_id);
                    $('#view_firstname').val(res.data.firstname);
                    $('#view_lastname').val(res.data.lastname);
                    $('#view_email').val(res.data.email);
                    $('#view_status').val(res.data.status);
                    $('#view_role').val(res.data.user_role);

                    $('#viewUserModal').modal('show');
                }
            }
        });
    });

    //////////////////////////////////////////// ADD INVENTORY  //////////////////////////////////////////////////////////////////////////

    $(document).ready(function() {
        $('#addDeviceForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            formData.append("save_device", true);

            $('#submitDeviceBtn').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    var res = jQuery.parseJSON(response);

                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Device added successfully'
                        });

                        setTimeout(function() {
                            window.location.href = 'its-inventory.php';
                        }, 1500);
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'An error occurred'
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
                    $('#submitDeviceBtn').prop('disabled', false);
                }
            });
        });
    });

    //////////////////////////////////////////// UPDATE INVENTORY  //////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////// LATEST INVENTORY  //////////////////////////////////////////////////////////////////////////

    $(document).ready(function() {
        let remarksEntered = false;

        $('#status').change(function() {
            if ($(this).val() === 'Repair') {
                Swal.fire({
                    title: 'Please enter remarks',
                    icon: 'warning',
                    input: 'textarea',
                    inputPlaceholder: 'Enter remarks here...',
                    inputAttributes: {
                        'aria-label': 'Enter remarks here'
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Submit',
                    cancelButtonText: 'Cancel',
                    preConfirm: (remarks) => {
                        if (!remarks.trim()) {
                            Swal.showValidationMessage('Please enter remarks before submitting');
                            return false;
                        }
                        $('#remarks').val(remarks);
                        remarksEntered = true;
                        return remarks;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#updateDeviceForm').submit();
                    }
                });
            }
        });

        $('#updateDeviceForm').on('submit', function(e) {
            e.preventDefault();

            if ($('#status').val() === 'Repair' && !remarksEntered) {
                toastMixin.fire({
                    icon: 'error',
                    title: 'Please enter remarks before submitting'
                });
                return;
            }

            var formData = new FormData(this);

            // Add logic to set is_borrowed to 0 if status is 'Active'
            if ($('#status').val() === 'Active') {
                formData.append('is_borrowed', 0); // Add is_borrowed field to the form data
            }

            formData.append("update_device", true);

            $('#submitUpdateBtn').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    var res = jQuery.parseJSON(response);
                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Device updated successfully'
                        });

                        setTimeout(function() {
                            window.location.href = 'its-inventory.php';
                        }, 2000);
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'An error occurred while updating the device'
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
                    $('#submitUpdateBtn').prop('disabled', false);
                }
            });
        });
    });

    /////////////////////////////////////////// AVAILABLE DEVICE REQUEST TAB  //////////////////////////////////////////////////////////////////////////

    $(document).ready(function() {
        $('#devUpdateRequestForm').on('submit', function(e) {
            e.preventDefault();
            $('#borrowers_email, #location').css('border', '');

            var borrowersEmail = $('#borrowers_email').val();
            var location = $('#location').val();


            if (!borrowersEmail || !location) {
                toastMixin.fire({
                    icon: 'error',
                    title: 'Please fill out all required fields: Email and Location'
                });

                // Add red border to the fields that are missing data (for visual feedback)
                if (!borrowersEmail) {
                    $('#borrowers_email').css('border', '2px solid red');
                }
                if (!location) {
                    $('#location').css('border', '2px solid red');
                }

                return; // Prevent form submission if validation fails
            }

            // If fields are valid, prepare form data and make AJAX request
            var formData = new FormData(this);
            formData.append("devUpdateRequest", true);

            $('#submitUpdateRequest').prop('disabled', true); // Disable the submit button to avoid double submissions

            $.ajax({
                type: 'POST',
                url: 'query/code.php', // Path to PHP file that handles the update
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    console.log('Raw response:', response); // Log raw response

                    var res = response;

                    // Check response status
                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Device Requested successfully'
                        });

                        setTimeout(function() {
                            window.location.href = 'deploy.php';
                        }, 2000);
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'An error occurred'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error: Status:', status, 'Error:', error);
                    console.error('AJAX request failed. Response Text:', xhr.responseText);

                    toastMixin.fire({
                        icon: 'error',
                        title: 'An error occurred: ' + error
                    });
                },
                complete: function() {
                    $('#submitUpdateRequest').prop('disabled', false);
                }
            });
        });
    });


    //////////////////////////////////////////// ISSUED DEVICE REQUEST TAB  //////////////////////////////////////////////////////////////////////////

    $(document).ready(function() {
        $('#deviceIssuedUpdateRequestForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this); // This will collect all the form data
            formData.append("devUpdateIssuedRequest", true); // Append custom flag to indicate it's a device update request

            $('#submitIssuedUpdateRequestBtn').prop('disabled', true); // Disable submit button while processing

            $.ajax({
                type: 'POST',
                url: 'query/code.php', // Your PHP file handling the request
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    console.log('Raw response:', response);

                    var res = response;

                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Device Requested successfully'
                        });

                        setTimeout(function() {
                            window.location.href = 'request.php'; // Redirect after success
                        }, 2000);
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'An error occurred'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error: Status:', status, 'Error:', error);
                    console.error('AJAX request failed. Response Text:', xhr.responseText);

                    toastMixin.fire({
                        icon: 'error',
                        title: 'An error occurred: ' + error
                    });
                },

                complete: function() {
                    $('#submitIssuedUpdateRequestBtn').prop('disabled', false); // Re-enable the submit button
                }
            });
        });
    });

    //////////////////////////////////////////// ADD CONSUMABLE  //////////////////////////////////////////////////////////////////////////

    $('#itemForm').on('submit', function(e) {
        e.preventDefault();
        console.log("Form submitted successfully");

        var formData = new FormData(this);
        formData.append("save_consumable_periherals", true);

        for (var [key, value] of formData.entries()) {
            if (!value) {
                formData.set(key, null);
            }
        }
        for (var pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }

        $('#peripherals_consumanleBtn').prop('disabled', true);
        console.log("Submit button disabled");

        $.ajax({
            type: 'POST',
            url: 'query/code.php',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log("AJAX request successful. Response:", response);

                try {
                    var res = jQuery.parseJSON(response);
                    console.log("Parsed response:", res);

                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Data added successfully'
                        });
                        $('#itemModal').modal('hide');
                        $('#itemForm')[0].reset();
                        $('#consumableTable').load(location.href + " #consumableTable");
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
                } catch (e) {
                    toastMixin.fire({
                        icon: 'error',
                        title: 'Error parsing response'
                    });
                    console.error("Error parsing JSON response:", e);
                }
            },
            error: function(xhr, status, error) {
                toastMixin.fire({
                    icon: 'error',
                    title: 'AJAX error: ' + error
                });
                console.error("AJAX error occurred:", error);
            },
            complete: function() {
                $('#peripherals_consumanleBtn').prop('disabled', false);
                console.log("Submit button re-enabled");
            }
        });
    });

    //////////////////////////////////////////// ADD PERIPHERAL  //////////////////////////////////////////////////////////////////////////

    $('#addPeripheralForm').on('submit', function(e) {
        e.preventDefault();
        console.log("Form submitted successfully");

        var formData = new FormData(this);
        formData.append("add_peripheral", true);

        $('#addPeripheralBtn').prop('disabled', true);

        $.ajax({
            type: 'POST',
            url: 'query/code.php',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                try {
                    var res = JSON.parse(response);
                    if (res.status === 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message
                        });
                        $('#addPeripheralModal').modal('hide');
                        $('#addPeripheralForm')[0].reset();
                        $('#peripheralTable').load(location.href + " #peripheralTable");
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'Error occurred'
                        });
                    }
                } catch (e) {
                    console.error("Error parsing JSON response:", e, "Response:", response);
                    toastMixin.fire({
                        icon: 'error',
                        title: 'Invalid server response'
                    });
                }
            },
            error: function(xhr, status, error) {
                toastMixin.fire({
                    icon: 'error',
                    title: 'AJAX error: ' + error
                });
            },
            complete: function() {
                $('#addPeripheralBtn').prop('disabled', false);
            }
        });
    });
    //////////////////////////////////////////// STATUS TOGGLE || USERS.PHP  //////////////////////////////////////////////////////////////////////////

    $(document).on('change', '.status-toggle', function() {
        var user_id = $(this).data('id');
        var new_status = $(this).is(':checked') ? 'active' : 'inactive';
        var table = $(this).data('table'); // Retrieve table name dynamically
        var $toggle = $(this);

        $toggle.prop('disabled', true);

        $.ajax({
            url: 'query/toggle.php',
            type: 'POST',
            data: {
                toggle: true,
                id: user_id,
                status: new_status,
                table: table
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 200) {
                    toastMixin.fire({
                        icon: 'success',
                        title: response.message
                    });
                } else if (response.status === 204) {
                    toastMixin.fire({
                        icon: 'info',
                        title: 'No changes were made'
                    });
                } else if (response.status === 404) {
                    toastMixin.fire({
                        icon: 'warning',
                        title: 'Record not found'
                    });
                } else {
                    toastMixin.fire({
                        icon: 'error',
                        title: response.message
                    });
                }
            },

            error: function(xhr, status, error) {
                console.error('AJAX Error:', {
                    status: xhr.status,
                    response: xhr.responseText,
                    error: error
                });
                toastMixin.fire({
                    icon: 'error',
                    title: 'AJAX error: ' + error
                });
            },
            complete: function() {
                $toggle.prop('disabled', false);
            }
        });
    });


    //////////////////////////////////////////// ADD LOCATION  //////////////////////////////////////////////////////////////////////////

    $(document).ready(function() {
        $('#formLocation').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            formData.append("save_location", true);

            // Disable the submit button to prevent multiple submissions
            $('#addLocationButton').prop('disabled', true);

            // AJAX request
            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    var res = JSON.parse(response); // Parse JSON response

                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Location added successfully'
                        });
                        $('#addLocationModal').modal('hide');
                        $('#formLocation')[0].reset(); // Reset form after success
                        $('#tableLocation').load(location.href + " #tableLocation"); // Reload table content
                    } else if (res.status == 422) {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'Location already exists'
                        });
                    } else if (res.status == 500) {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'Internal server error'
                        });
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'An unexpected error occurred'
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
                    $('#addLocationButton').prop('disabled', false); // Re-enable the button
                }
            });
        });

        $('#addLocationModal').on('hidden.bs.modal', function() {
            $(this).find('form').trigger('reset'); // Reset form on modal close
        });
    });


    //////////////////////////////////////////// ADD BORROWERS  //////////////////////////////////////////////////////////////////////////

    $(document).ready(function() {
        $('#addBorrowersForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            formData.append("add_borrowers", true);

            $('#addBorrowersBtn').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    let res;
                    try {
                        res = jQuery.parseJSON(response);
                    } catch (e) {
                        toastMixin.fire({
                            icon: 'error',
                            title: 'Invalid response format'
                        });
                        return;
                    }

                    if (res.status === 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Borrower added successfully'
                        });
                        $('#modalBorrowers').modal('hide');
                        $('#addBorrowersForm')[0].reset();
                        $('#tableBarrower').load(location.href + " #tableBarrower");
                    } else if (res.status === 422) {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'Validation error'
                        });
                    } else if (res.status === 500) {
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
                    $('#addBorrowersBtn').prop('disabled', false);
                }
            });
        });

        $('#modalBorrowers').on('hidden.bs.modal', function() {
            $(this).find('form').trigger('reset');
        });
    });

    ////////////////////////////////////////////  ADD ROLE  //////////////////////////////////////////////////////////////////////////

    $(document).ready(function() {
        $('#addRoleForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            formData.append("add_role", true);

            $('#addRoleBtn').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    let res;
                    try {
                        res = jQuery.parseJSON(response);
                    } catch (e) {
                        toastMixin.fire({
                            icon: 'error',
                            title: 'Invalid response format'
                        });
                        return;
                    }

                    if (res.status === 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Role added successfully'
                        });
                        $('#modalRole').modal('hide');
                        $('#addRoleForm')[0].reset();
                        $('#tableRole').load(location.href + " #tableRole");
                    } else if (res.status === 422) {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'Validation error'
                        });
                    } else if (res.status === 500) {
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
                    $('#addRoleBtn').prop('disabled', false);
                }
            });
        });

        $('#modalRole').on('hidden.bs.modal', function() {
            $(this).find('form').trigger('reset');
        });
    });

    //////////////////////////////////////////// ISSUED DEVICE REQUEST TAB  //////////////////////////////////////////////////////////////////////////

    $(document).ready(function() {
        $('#repairUpdateForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            formData.append("update_repair", true);

            $('#submitRepairBtn').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    console.log('Raw response:', response);
                    var res = response;

                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Repair Status successfully'
                        });

                        setTimeout(function() {
                            window.location.href = 'repair.php';
                        }, 2000);
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'An error occurred'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error: Status:', status, 'Error:', error);
                    console.error('AJAX request failed. Response Text:', xhr.responseText);

                    toastMixin.fire({
                        icon: 'error',
                        title: 'An error occurred: ' + error
                    });
                },

                complete: function() {
                    $('#submitRepairBtn').prop('disabled', false);
                }
            });
        });
    });

    ///////////////////////////////////////////////// ADD DEVICE //////////////////////////////////////////////////// 

    $(document).ready(function() {
        $('#AddCategoryDeviceForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            formData.append("add_device_category", true);

            $('#submitAddDeviceBtn').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    var res = jQuery.parseJSON(response);

                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Device added successfully'
                        });

                        // Close the modal and reset the form
                        $('#modalDevice').modal('hide');
                        $('#AddCategoryDeviceForm')[0].reset();
                        // $('#tableDevice').load(location.href + " #tableDevice");

                        setTimeout(function() {
                            window.location.href = 'category.php';
                        }, 1500);
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'An error occurred'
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
                    $('#submitAddDeviceBtn').prop('disabled', false);
                }
            });
        });
    });

    ///////////////////////////////////////////////// ADD CONSUMABLE //////////////////////////////////////////////////// 

    $(document).ready(function() {
        $('#AddCategoryConsumableForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            formData.append("add_consumable_category", true);

            $('#submitAddConsumableBtn').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    var res = jQuery.parseJSON(response);

                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Device added successfully'
                        });

                        // Close the modal and reset the form
                        $('#modalConsumable').modal('hide');
                        $('#AddCategoryConsumableForm')[0].reset();
                        $('#consumableTable').load(location.href + " #consumableTable");

                        setTimeout(function() {
                            window.location.href = 'category.php';
                        }, 1500);
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'An error occurred'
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
                    $('#submitAddConsumableBtn').prop('disabled', false);
                }
            });
        });
    });

    ///////////////////////////////////////////////// ADD PERIPHERAL //////////////////////////////////////////////////// 

    $(document).ready(function() {
        $('#AddCategoryPeripheralForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            formData.append("add_peripheral_category", true);

            $('#submitAddPeripheralBtn').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    var res = jQuery.parseJSON(response);

                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Device added successfully'
                        });

                        // Close the modal and reset the form
                        $('#modalPeripheral').modal('hide');
                        $('#AddCategoryPeripheralForm')[0].reset();
                        $('#peripheralTable').load(location.href + " #peripheralTable");

                        setTimeout(function() {
                            window.location.href = 'category.php';
                        }, 1500);
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'An error occurred'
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
                    $('#submitAddConsumableBtn').prop('disabled', false);
                }
            });
        });
    });

    ///////////////////////////////////////////////// ADD DEPARTMENT //////////////////////////////////////////////////// 

    $(document).ready(function() {
        $('#AddCategoryDepartmentForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            formData.append("add_department_category", true);

            $('#submitAddDepartmentBtn').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    var res = jQuery.parseJSON(response);

                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Device added successfully'
                        });

                        // Close the modal and reset the form
                        $('#modalDepartment').modal('hide');
                        $('#AddCategoryDepartmentForm')[0].reset();

                        $('#tableDepartment').load(location.href + " #tableDepartment");
                        setTimeout(function() {
                            window.location.href = 'category.php';
                        }, 1500);
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'An error occurred'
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
                    $('#submitAddDepartmentBtn').prop('disabled', false);
                }
            });
        });
    });

    ///////////////////////////////////////////////// FETCH CATEGORY DEVICE //////////////////////////////////////////////////// 

    $(document).on('click', '.editDeviceBtn', function() {
        var id = $(this).val();
        var tableName = 'table_devices'; // Set the table name dynamically as needed
        console.log("Editing ID:", id);

        $.ajax({
            type: "GET",
            url: "query/code.php?id=" + id,
            data: { id: id, table_name: tableName }, // Pass both id and table_name

            success: function(response) {
                var res = jQuery.parseJSON(response);
                if (res.status == 404) {
                    alert(res.message);
                } else if (res.status == 200) {
                    // Clear the form before populating
                    $('#UpdateCategoryDeviceForm')[0].reset();

                    $('#update_device_id').val(res.data.id);
                    $('#update_device_name').val(res.data.device_name);
                    $('#update_device_user_role').val(res.data.user_role);
                    $('#update_device_name_status').val(res.data.status);

                    $('#modalUpdateDevice').modal('show');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching Device:', error);
                alert('An error occurred while fetching the Device data.');
            }
        });
    });

    ///////////////////////////////////////////////// FETCH CATEGORY CONSUMABLE //////////////////////////////////////////////////// 

    $(document).on('click', '.editConsumablesBtn', function() {
        var id = $(this).val();
        var tableName = 'table_consumables'; // Set the table name dynamically as needed
        console.log("Editing ID:", id);

        $.ajax({
            type: "GET",
            url: "query/code.php?id=" + id,
            data: { id: id, table_name: tableName }, // Pass both id and table_name
            success: function(response) {
                var res = jQuery.parseJSON(response);
                console.log(response);
                if (res.status == 404) {
                    alert(res.message);
                } else if (res.status == 200) {
                    // Clear the form before populating
                    $('#UpdateCategoryConsumableForm')[0].reset();

                    $('#update_consumable_id').val(res.data.id);
                    $('#update_consumable_name').val(res.data.consumable);
                    $('#update_consumable_user_role').val(res.data.user_role);
                    $('#update_consumable_name_status').val(res.data.status);

                    $('#modalUpdateConsumable').modal('show');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching Device:', error);
                alert('An error occurred while fetching the Device data.');
            }
        });
    });

    ///////////////////////////////////////////////// FETCH CATEGORY PERIPHERAL //////////////////////////////////////////////////// 

    $(document).on('click', '.editperipheralsBtn', function() {
        var id = $(this).val();
        var tableName = 'table_peripherals'; // Set the table name dynamically as needed
        console.log("Editing ID:", id);

        $.ajax({
            type: "GET",
            url: "query/code.php?id=" + id,
            data: { id: id, table_name: tableName }, // Pass both id and table_name

            success: function(response) {
                var res = jQuery.parseJSON(response);
                console.log(response);
                if (res.status == 404) {
                    alert(res.message);
                } else if (res.status == 200) {
                    // Clear the form before populating
                    $('#UpdateCategoryPeripheralForm')[0].reset();

                    $('#update_peripheral_id').val(res.data.id);
                    $('#update_peripheral_name').val(res.data.peripheral);
                    $('#update_peripheral_user_role').val(res.data.user_role);
                    $('#update_peripheral_name_status').val(res.data.status);

                    $('#modalUpdatePeripheral').modal('show');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching Device:', error);
                alert('An error occurred while fetching the Device data.');
            }
        });
    });

    ///////////////////////////////////////////////// FETCH CATEGORY DEPARTMENT //////////////////////////////////////////////////// 

    $(document).on('click', '.editDepartmentBtn', function() {
    var id = $(this).val();
    var tableName = 'table_department'; // Set the table name dynamically as needed
    console.log("Editing ID:", id);

    $.ajax({
        type: "GET",
        url: "query/code.php",
        data: { id: id, table_name: tableName }, // Pass both id and table_name
        success: function(response) {
            console.log("Raw Response:", response); // Log raw response for debugging

            try {
                var res = jQuery.parseJSON(response); // Ensure response is valid JSON
                console.log("Parsed Response:", res);

                if (res.status === 404) {
                    alert(res.message);
                } else if (res.status === 200) {
                    $('#UpdateCategoryDepartmentForm')[0].reset();
                    $('#update_department_id').val(res.data.id);
                    $('#update_department').val(res.data.department);
                    $('#modalUpdateDepartment').modal('show');
                }
            } catch (error) {
                console.error("JSON Parsing Error:", error, response);
                alert("An error occurred while processing the data.");
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", error);
        }
    });
});

    ///////////////////////////////////////////////// UPDATE DEPARTMENT //////////////////////////////////////////////////// 

    $(document).on('submit', '#UpdateCategoryDepartmentForm', function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        formData.append("update_department", true);

        $('#submitUpdateDepartmentBtn').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "query/code.php", // Ensure this is the correct backend file
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var res = jQuery.parseJSON(response);

                if (res.status == 200) {
                    toastMixin.fire({
                        icon: 'success',
                        title: res.message || 'Department updated successfully'
                    });

                    $('#modalUpdateDepartment').modal('hide');
                    $('#UpdateCategoryDepartmentForm')[0].reset();

                    $('#tableDepartment').load(location.href + " #tableDepartment"); // Reload table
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
                $('#submitUpdateDepartmentBtn').prop('disabled', false);
            }
        });
    });

    ///////////////////////////////////////////////// RESET PASSWORD FOR USER LOGGED IN //////////////////////////////////////////////////// 

    $(document).ready(function() {
        $('#reset_password, #reset_confirm_password').on('input', function() {
            var password = $('#reset_password').val();
            var confirmPassword = $('#reset_confirm_password').val();

            // Show the password indicators when the user starts typing
            if (password.length > 0) {
                $('#passwordIndicators').show();
            } else {
                $('#passwordIndicators').hide();
            }

            var lengthValid = password.length >= 8;
            var uppercaseValid = /[A-Z]/.test(password);
            var lowercaseValid = /[a-z]/.test(password);
            var numberValid = /[0-9]/.test(password);
            var specialValid = /[!@#$%^&*(),.?":{}|<>]/.test(password);

            // Update password strength indicators
            $('#lengthIndicator').toggleClass('valid', lengthValid).toggleClass('invalid', !lengthValid);
            $('#uppercaseIndicator').toggleClass('valid', uppercaseValid).toggleClass('invalid', !uppercaseValid);
            $('#lowercaseIndicator').toggleClass('valid', lowercaseValid).toggleClass('invalid', !lowercaseValid);
            $('#numberIndicator').toggleClass('valid', numberValid).toggleClass('invalid', !numberValid);
            $('#specialIndicator').toggleClass('valid', specialValid).toggleClass('invalid', !specialValid);

            // Enable the submit button if passwords match and all requirements are met
            if (lengthValid && uppercaseValid && lowercaseValid && numberValid && specialValid && password === confirmPassword) {
                $('.ResetBtn').prop('disabled', false);
            } else {
                $('.ResetBtn').prop('disabled', true);
            }
        });

        $('#ResetPasswordForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            formData.append("reset_password", true);

            $('.ResetBtn').prop('disabled', true);


            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    // Check if response is an object and directly use it
                    var res = response; // If response is already an object

                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Password reset successfully'
                        });

                        setTimeout(function() {
                            window.location.href = 'reset_password.php';
                        }, 1500);
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'An error occurred'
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
                    $('.ResetBtn').prop('disabled', false);
                }
            });
        });
    });

    ///////////////////////////////////////////////// STUDENT REQUEST //////////////////////////////////////////////////// 

    async function submitStudentRequest() {
        const selectedDevicesDiv = document.getElementById('selectedDevices');
        const devices = Array.from(selectedDevicesDiv.children).map(box => ({
            id: box.getAttribute('data-id'),
            type: box.getAttribute('data-type')
        }));

        const borrowerName = document.getElementById('student_borrowers_name').value.trim();
        const borrowerEmail = document.getElementById('student_borrowers_email').value.trim();
        const dateDeployed = document.getElementById('student_date_deployed').value.trim();

        // Validate the form data
        if (!borrowerName || !borrowerEmail || !dateDeployed || devices.length === 0) {
            alert("Please fill all fields and select at least one device.");
            return;
        }

        $('#submitStudentRequestBtn').prop('disabled', true);

        const formData = {
            borrowerName,
            borrowerEmail,
            dateDeployed,
            devices
        };

        try {
            // Send the form data via AJAX
            const response = await $.ajax({
                type: 'POST',
                url: 'query/request_code.php',
                data: JSON.stringify(formData),
                contentType: 'application/json',
            });

            if (response.success) {
                // Show success toast and reload the page when the toast closes
                await showToast('success', 'Request Successfully Processed');
            } else {
                showToast('error', 'Error. Please try again!');
            }
        } catch (error) {
            showToast('error', 'AJAX request failed: ' + error);
        } finally {
            $('#submitStudentRequestBtn').prop('disabled', false);
        }
    }

    // Show toast notification (success/error)
    function showToast(icon, message) {
        toastMixin.fire({
            icon: icon,
            title: message
        }).then(() => {
            // Reload the page when the toast is closed
            location.reload();
        });
    }

    // Fetch the updated device list
    function fetchUpdatedDevices() {
        $.ajax({
            type: 'GET',
            url: 'query/fetch_devices.php',
            success: function(response) {
                if (response && response.consumable && response.peripheral) {
                    // Update the HTML for consumable and peripheral devices
                    document.getElementById('deviceButtonsConsumable').innerHTML = response.consumable;
                    document.getElementById('deviceButtonsPeripheral').innerHTML = response.peripheral;
                } else {
                    console.error('Invalid response:', response);
                    alert('Failed to update device lists.');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX request failed:', error);
                alert('Error fetching updated device lists.');
            }
        });
    }

    // Clear the form
    function clearForm() {
        document.getElementById('selectedDevices').innerHTML = '';
        document.getElementById('student_borrowers_name').value = '';
        document.getElementById('student_borrowers_email').value = '';
        document.getElementById('student_date_deployed').value = '';
    }

    //////////////////////////////////////////// SELECT CONSUMABLE || REQUEST-BULK.PHP  //////////////////////////////////////////////////////////////////////////

    function insertValue(id, name, serial) {
        const selectedDevicesDiv = document.getElementById('selectedDevices');
        const existingDeviceBox = Array.from(selectedDevicesDiv.children).find(box => box.getAttribute('data-id') === id);

        if (existingDeviceBox) {
            toastMixin.fire({
                icon: 'error',
                title: `${name} is already selected!`
            });
            return;
        }

        // Create a new device box and add it to the selected devices div
        const deviceBox = document.createElement('div');
        deviceBox.className = 'device-box vibrate'; // Add vibrate class initially
        deviceBox.innerHTML = `${name.toLowerCase()}<br>${serial.toLowerCase()}`;
        deviceBox.setAttribute('data-id', id);

        // Remove the vibrate class after the animation (300ms)
        setTimeout(() => {
            deviceBox.classList.remove('vibrate');
        }, 300);

        deviceBox.onclick = function() {
            selectedDevicesDiv.removeChild(deviceBox);
        };

        selectedDevicesDiv.appendChild(deviceBox);
    }

    function fetchUpdatedDevices() {
        $.ajax({
            type: 'GET',
            url: 'fetch_devices.php',
            success: function(response) {
                const jsonResponse = JSON.parse(response);
                const deviceButtonsDiv = document.getElementById('deviceButtons');
                deviceButtonsDiv.innerHTML = ''; // Clear existing devices

                if (jsonResponse.devices && jsonResponse.devices.length > 0) {
                    jsonResponse.devices.forEach(device => {
                        const button = document.createElement('button');
                        button.className = 'device-button';
                        button.onclick = function() {
                            insertValue(device.id, device.name, device.serial);
                        };
                        button.innerHTML = `${device.name}<br>${device.serial}`;
                        deviceButtonsDiv.appendChild(button);
                    });
                } else {
                    // Show message when no devices are available
                    const noDevicesMessage = document.createElement('div');
                    noDevicesMessage.className = 'no-devices-message';
                    noDevicesMessage.innerHTML = 'No available consumables.';
                    deviceButtonsDiv.appendChild(noDevicesMessage);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching updated devices:', error);
                // Optional: Show error message to the user
                const errorMessage = document.createElement('div');
                errorMessage.className = 'error-message';
                errorMessage.innerHTML = 'Error fetching devices. Please try again later.';
                deviceButtonsDiv.appendChild(errorMessage);
            }
        });
    }


    function clearInput() {
        const selectedDevicesDiv = document.getElementById('selectedDevices');
        selectedDevicesDiv.innerHTML = '';
    }

    //////////////////////////////////////////// UPDATE CONSUMABLE || REQUEST-BULK.PHP  //////////////////////////////////////////////////////////////////////////

    function submitRequest() {
        const selectedDevicesDiv = document.getElementById('selectedDevices');
        const devices = Array.from(selectedDevicesDiv.children).map(box => {
            return {
                id: box.getAttribute('data-id')
            };
        });

        const borrowerNameInput = document.getElementById('borrowers_name');
        const borrowerName = borrowerNameInput.value.trim();

        const borrowerEmailInput = document.getElementById('borrowers_email');
        const borrowerEmail = borrowerEmailInput.value.trim();

        const dateDeployedInput = document.getElementById('date_deployed');
        const dateDeployed = dateDeployedInput.value.trim();

        // Check if the required fields are filled
        if (!borrowerName || !borrowerEmail || !dateDeployed || devices.length === 0) {
            toastMixin.fire({
                icon: 'error',
                title: "Please fill all fields and select at least one device."
            });
            return;
        }

        // Disable the submit button to prevent multiple submissions
        $('#submitRequestBtn').prop('disabled', true);

        // Prepare data to send
        const formData = {
            borrowerName,
            borrowerEmail,
            dateDeployed,
            devices
        };

        // Perform the AJAX request
        $.ajax({
            type: 'POST',
            url: 'query/code.php',
            data: JSON.stringify(formData),
            contentType: 'application/json',
            processData: false,
            success: function(response) {
                console.log("AJAX request successful. Response:", response);

                try {
                    const jsonResponse = typeof response === 'string' ? JSON.parse(response) : response;

                    if (jsonResponse.success) {
                        // Show success toast
                        toastMixin.fire({
                            icon: 'success',
                            title: 'Devices updated successfully!'
                        });

                        // Clear the input fields and selected devices
                        clearForm();

                        // Fetch updated devices to refresh the view
                        fetchUpdatedDevices();
                    } else {
                        // Show error toast with response message
                        toastMixin.fire({
                            icon: 'error',
                            title: 'Error: ' + (jsonResponse.error || 'Unknown error')
                        });
                    }
                } catch (e) {
                    console.error('Response is not valid JSON:', e);
                    toastMixin.fire({
                        icon: 'error',
                        title: 'Response parsing error: ' + e.message
                    });
                }
            },
            error: function(xhr, status, error) {
                // Show error toast
                toastMixin.fire({
                    icon: 'error',
                    title: 'AJAX error: ' + error
                });
            },
            complete: function() {
                // Re-enable the submit button
                $('#submitRequestBtn').prop('disabled', false);
            }
        });
    }

    function clearForm() {
        // Clear the selected devices
        document.getElementById('selectedDevices').innerHTML = '';

        // Clear the text input fields
        document.getElementById('borrowers_name').value = '';
        document.getElementById('borrowers_email').value = '';
        document.getElementById('date_deployed').value = '';
    }

    //////////////////////////////////////////// ADD STUDENTS  //////////////////////////////////////////////////////////////////////////

    $(document).ready(function() {
        $('#addStudentsForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            formData.append("add_students", true);

            $('#addStudentsBtn').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    let res;
                    try {
                        res = jQuery.parseJSON(response);
                    } catch (e) {
                        toastMixin.fire({
                            icon: 'error',
                            title: 'Invalid response format'
                        });
                        return;
                    }

                    if (res.status === 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Borrower added successfully'
                        });
                        $('#addNewStudentModal').modal('hide');
                        $('#addStudentsForm')[0].reset();

                        // Reload the page after a delay to allow the toast to display
                        setTimeout(() => {
                            location.reload();
                        }, 1500); // Adjust the delay as needed

                    } else if (res.status === 422) {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'Validation error'
                        });
                    } else if (res.status === 500) {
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
                    $('#addStudentsBtn').prop('disabled', false);
                }
            });
        });

        $('#addNewStudentModal').on('hidden.bs.modal', function() {
            $(this).find('form').trigger('reset');
        });
    });

    ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////  ALL INVENTORY  ////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    $(document).ready(function() {
        $('#AddFtsInventoryForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            formData.append("save_fts_inventory", true);

            $('#addFtsInventoryBtn').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: 'query/code.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    try {
                        var res = JSON.parse(response);

                        if (res.status === 200) {
                            toastMixin.fire({
                                icon: 'success',
                                title: res.message || 'FTS Device added successfully'
                            });

                            var redirectUrl = '';

                            // Redirect based on user role
                            switch (res.user_role) {
                                case 'fts custodian':
                                    redirectUrl = 'fts-inventory.php';
                                    break;
                                case 'nursing custodian':
                                    redirectUrl = 'nursing_inventory.php';
                                    break;
                                case 'hrm custodian':
                                    redirectUrl = 'hrm_inventory.php';
                                    break;
                                case 'eao custodian':
                                    redirectUrl = 'eao_inventory.php';
                                    break;
                                case 'deans custodian':
                                    redirectUrl = 'dean_inventory.php';
                                    break;
                                default:
                                    redirectUrl = 'fts-inventory.php';
                            }

                            setTimeout(function() {
                                window.location.href = redirectUrl;
                            }, 1500);
                        } else {
                            toastMixin.fire({
                                icon: 'error',
                                title: res.message || 'An error occurred'
                            });
                        }
                    } catch (err) {
                        console.error('Error parsing response:', response);
                        toastMixin.fire({
                            icon: 'error',
                            title: 'Unexpected response from the server'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('XHR:', xhr);
                    console.error('Status:', status);
                    console.error('Error:', error);

                    toastMixin.fire({
                        icon: 'error',
                        title: 'An error occurred: ' + error
                    });
                },
                complete: function() {
                    $('#addFtsInventoryBtn').prop('disabled', false);
                }
            });
        });
    });

    //////////////////////////////////////////////////////   FETCH ALL-INVENTORY   ////////////////////////////////////////////////////////////////////

    $(document).on('click', '.allEditInventoryBtn', function() {
        console.log('Update button clicked');
        var id = $(this).val();
        console.log("ID to be updated: ", id); // Check the ID
        $.ajax({
            type: "GET",
            url: "query/code.php?id=" + id,
            success: function(response) {
                var res = jQuery.parseJSON(response);
                if (res.status == 200) {
                    $('#id').val(res.data.id);
                    $('#all_its_device').val(res.data.its_device);
                    $('#all_brand').val(res.data.brand);
                    $('#all_model').val(res.data.model);
                    $('#all_serial').val(res.data.serial);
                    $('#all_location').val(res.data.location);
                    $('#all_status').val(res.data.status);
                    $('#all_price').val(res.data.price);
                    $('#all_warranty').val(res.data.warranty);
                    $('#all_borrowers_name').val(res.data.borrowers_name);
                    $('#all_borrowers_email').val(res.data.borrowers_email);
                    $('#all_borrowers_date').val(res.data.borrowers_date);
                    $('#all_borrowers_return_date').val(res.data.borrowers_return_date);
                    $('#updateAllInventoryUsersModal').modal('show');
                }
            }
        });
    });

    //////////////////////////////////////////////////// UPDATE ALL INVENTORY FOR ALL USERS ///////////////////////////////////////////////////////////////////////

    $(document).on('submit', '#updateAllInventoryForm', function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        formData.append("update_all_inventory", true);

        $('#update_AllUser_Inventory').prop('disabled', true);

        $.ajax({
            type: "POST",
            url: "query/code.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var res = jQuery.parseJSON(response);

                if (res.status == 200) {
                    toastMixin.fire({
                        icon: 'success',
                        title: res.message || 'Inventory Updated successfully'
                    });

                    $('#updateAllInventoryUsersModal').modal('hide');
                    $('#updateAllInventoryForm')[0].reset();

                    $('#ftsInventoryTable').load(location.href + " #ftsInventoryTable");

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
                $('#update_allInventoryBtn').prop('disabled', false);
            }
        });
    });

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

    document.addEventListener('DOMContentLoaded', function() {
        // Your existing submitItsRequest function here
        function submitItsRequest(event) {
            event.preventDefault();

            const selectedDevicesDiv = document.getElementById('selectedDevices');
            const devices = Array.from(selectedDevicesDiv.children).map(device => ({
                id: device.getAttribute('data-id'),
            }));

            const borrowerName = document.getElementById('borrowers_name').value.trim();
            let borrowerEmail = document.getElementById('borrowers_email').value.trim(); // Get email value
            const dateDeployed = document.getElementById('date_deployed').value.trim();
            const returnDate = document.getElementById('borrowers_returned_date').value.trim();

            // Append the domain if the email doesn't contain '@'
            const domain = '@feucavite.edu.ph';
            if (borrowerEmail && !borrowerEmail.includes('@')) {
                borrowerEmail += domain; // Append domain if no '@' is found
            } else if (borrowerEmail && !borrowerEmail.endsWith(domain)) {
                borrowerEmail += domain; // Append domain if not already included
            }

            // Debugging: Log the email after appending the domain
            console.log("Formatted Email: ", borrowerEmail);

            if (!borrowerName || !borrowerEmail || !dateDeployed || !returnDate || devices.length === 0) {
                toastMixin.fire({
                    icon: 'error',
                    title: 'Please fill all fields and select at least one device.'
                });
                return;
            }

            // Set the updated email back to the input field
            document.getElementById('borrowers_email').value = borrowerEmail;

            const formData = {
                borrowerName,
                borrowerEmail,
                dateDeployed,
                devices,
                dateReturn: returnDate
            };

            $('#submitItsRequestBtn').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: 'query/request_code.php',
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
                            updateActiveDevicesList(jsonResponse.activeDevices);

                            setTimeout(() => {
                                location.reload();
                            }, 2000);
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
                }
            });
        }
    });

    function updateActiveDevicesList(activeDevices) {
        const deviceButtonsDiv = document.getElementById('deviceButtons');
        deviceButtonsDiv.innerHTML = '';

        if (activeDevices.length > 0) {
            activeDevices.forEach(device => {
                const button = document.createElement('button');
                button.classList.add('device-button', 'btn', 'btn-secondary', 'm-1');
                button.type = 'button';
                button.onclick = function() {
                    addDevice(device.id, device.name, device.serial);
                };
                button.innerHTML = `${device.name}<br>${device.serial}`;
                deviceButtonsDiv.appendChild(button);
            });
        } else {
            deviceButtonsDiv.innerHTML = '<p>No active devices available.</p>';
        }
    }

    ///////////////////////////////////////////  PC BUILD USEFUL  ////////////////////////////////////////////////////////////

    document.body.addEventListener('click', (event) => {
        if (event.target.classList.contains('device-item')) {
            const targetInputId = event.target.getAttribute('data-target-input');
            const value = event.target.getAttribute('data-value');
            const deviceId = event.target.getAttribute('data-id');

            const inputField = document.getElementById(targetInputId);
            if (inputField) {
                inputField.value = value;
            }

            const deviceType = targetInputId
                .replace('selected', '')
                .trim()
                .toLowerCase();

            const normalizedDeviceType = deviceType.replace(/\s+/g, '');

            const deviceIdField = document.getElementById(`${normalizedDeviceType}Id`);
            if (deviceIdField) {
                deviceIdField.value = deviceId;
            } else {
                console.error(`Device ID field for ${deviceType} not found.`);
            }

            const offcanvas = event.target.closest('.offcanvas');
            if (offcanvas) {
                const bootstrapOffcanvas = bootstrap.Offcanvas.getInstance(offcanvas);
                bootstrapOffcanvas.hide();
            }
        }
    });

    document.getElementById('UpdatePcBuild')?.addEventListener('click', (event) => {
        event.preventDefault();

        const form = document.getElementById('selectedFormDevices');
        if (!form) {
            console.error('Form not found!');
            return;
        }

        const formData = new FormData(form);
        formData.append('set_PcName', true);

        console.log("Form Data:", formData); // Log the form data for debugging

        fetch('query/code.php', {
                method: 'POST',
                body: formData,
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }
                console.log("Fetch Response:", response); // Log the response
                return response.json(); // Ensure we convert the response to JSON
            })
            .then(data => {
                console.log("Fetch Data:", data); // Log the parsed response

                if (data.success) {
                    toastMixin.fire({
                        icon: 'success',
                        title: data.message || 'Update successful',
                    });

                    form.reset();
                    document.querySelectorAll('.form-control').forEach(input => input.value = '');

                    const offcanvasElements = document.querySelectorAll('.offcanvas.show');
                    offcanvasElements.forEach(offcanvas => {
                        const bootstrapOffcanvas = bootstrap.Offcanvas.getInstance(offcanvas);
                        bootstrapOffcanvas.hide();
                    });

                } else {
                    toastMixin.fire({
                        icon: 'error',
                        title: data.message || 'Error occurred',
                    });
                }
            })
            .catch(error => {
                toastMixin.fire({
                    icon: 'error',
                    title: `An error occurred: ${error}`,
                });
                console.error('Error:', error); // Log the full error
            });
    });


    //////////////////////////////////////////// CLEARANCE //////////////////////////////////////////////////

    $(document).on('click', '.editBorrowDeviceBtn', function() {
        // console.log("Button clicked"); // Logs the button click
        var id = $(this).val(); // Captures the ID
        // console.log("Captured ID:", id); // Log the captured ID for debugging

        $.ajax({
            type: "GET",
            url: "query/code.php?id=" + id, // The request to fetch device data
            success: function(response) {
                // console.log("Response from server:", response); // Log raw response
                try {
                    var res = jQuery.parseJSON(response); // Parse the response
                    // console.log("Parsed Response:", res); // Log the parsed response

                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {
                        $('#id').val(res.data.id); // Prepopulate form fields with ID
                        $('#status').val(res.data.status); // Prepopulate the status dropdown based on the fetched value

                        // If the current status in the database is "Borrowed", it will select that option
                        $('#editBorrowDeviceModal').modal('show'); // Show the modal
                    }
                } catch (error) {
                    console.error("Error parsing JSON response:", error); // Log any JSON parse errors
                }
            }
        });
    });


    $(document).on('submit', '#updateBorrowDeviceForm', function(e) {
        e.preventDefault(); // Prevent form submission

        var formData = new FormData(this); // Collect form data
        formData.append("update_borrow_device", true); // Append extra data for identification

        console.log("Form Data being sent:", formData); // Log form data to ensure it's correct

        $.ajax({
            type: "POST",
            url: "query/code.php", // URL to handle POST request
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                // console.log("Response from server:", response); // Log response from server

                try {
                    var res = jQuery.parseJSON(response); // Parse the response
                    // console.log("Parsed Response:", res); // Log parsed response

                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Device status updated successfully'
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
                } catch (error) {
                    console.error("Error parsing JSON response:", error); // Log any parsing errors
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


    //////////////////////////////////////////// IMPORT AND EXPORT //////////////////////////////////////////////////

    $(document).ready(function() {
        $('#importForm').on('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);
            let selectedTable = $('#tableSelect').val();

            formData.append('table', selectedTable);

            $.ajax({
                url: 'query/importExport.php',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    console.log("Response: ", response);
                    let data = JSON.parse(response);
                    let feedback = $('#feedback');
                    if (data.status === 'success') {
                        feedback.html(`<div class="alert alert-success">${data.message}</div>`);

                        // Reset form
                        $('#importForm')[0].reset();
                        $('#tableSelect').val('table_inventory'); // Reset dropdown to default
                    } else {
                        feedback.html(`<div class="alert alert-danger">${data.message}</div>`);
                    }
                },
                error: function() {
                    console.log("AJAX Error: An error occurred during the file upload.");
                    $('#feedback').html('<div class="alert alert-danger">An error occurred during the file upload.</div>');
                }
            });
        });
    });


    /////////////////////////////////////////////// REQUEST CONSUMABLE /////////////////////////////////////////////////

    $(document).ready(function() {
        $("#requestConsumableForm").on("submit", function(event) {
            event.preventDefault(); // Prevent the default form submission

            // Collect form data using FormData
            var formData = new FormData(this);
            formData.append("request_consumable", true); // Append extra data for identification

            // AJAX request
            $.ajax({
                url: "query/other_code.php", // Change to your PHP processing file
                type: "POST",
                data: formData,
                processData: false, // Prevent jQuery from automatically transforming the data into a query string
                contentType: false, // Prevent jQuery from setting the Content-Type header
                success: function(response) {
                    // Assuming `response` is JSON; parse it if not automatically parsed
                    try {
                        var res = typeof response === "string" ? JSON.parse(response) : response;

                        // Handle success
                        toastMixin.fire({
                            icon: res.icon || 'success',
                            title: res.message || 'Device status updated successfully'
                        });

                        // Reset form if needed
                        $("#requestConsumableForm")[0].reset();
                        $('#requestConsumableModal').modal('hide');
                        $('#consumableTable').load(location.href + " #consumableTable");

                        // Delay page reload by 3 seconds (3000 milliseconds)
                        setTimeout(function() {
                            location.reload();
                        }, 2000);

                    } catch (e) {
                        console.error("Response parsing error: ", e);
                        toastMixin.fire({
                            icon: 'error',
                            title: 'Unexpected response format.'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    // Handle error
                    console.error("AJAX Error: " + status + " - " + error);
                    toastMixin.fire({
                        icon: 'error',
                        title: 'An error occurred: ' + error
                    });
                },
            });
        });
    });

    /////////////////////////////////////////////// REQUEST PERIPHERAL /////////////////////////////////////////////////

    $(document).ready(function() {
        $("#requestPeripheralForm").on("submit", function(event) {
            event.preventDefault();

            // Disable submit button to prevent double submission
            const submitBtn = $(this).find('button[type="submit"]');
            submitBtn.prop('disabled', true);

            const formData = new FormData(this);
            formData.append("request_peripheral", "true"); // Send as string "true"

            $.ajax({
                url: "query/peripheral_code.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    try {
                        console.log('Raw response:', response);

                        // Ensure response is a string before attempting to parse
                        if (typeof response === "string") {
                            response = JSON.parse(response);
                        }

                        toastMixin.fire({
                            icon: response.icon || 'error',
                            title: response.message || 'Unknown error occurred'
                        });

                        if (response.icon === 'success') {
                            $("#requestPeripheralForm")[0].reset();
                            $('#requestPeripheralModal').modal('hide');
                            $('#peripheralTable').load(location.href + " #peripheralTable");

                            setTimeout(function() {
                                location.reload();
                            }, 3000);
                        }
                    } catch (e) {
                        console.error("Response parsing error:", e);
                        console.log("Raw response:", response);
                        toastMixin.fire({
                            icon: 'error',
                            title: 'Invalid server response'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", {
                        status: status,
                        error: error,
                        response: xhr.responseText
                    });
                    toastMixin.fire({
                        icon: 'error',
                        title: 'Network error occurred'
                    });
                },
                complete: function() {
                    // Re-enable submit button
                    submitBtn.prop('disabled', false);
                }
            });
        });
    });

    ///////////////////////////////////////////// PULLOUT ////////////////////////////////////////////////////////////

    $(document).on('click', '.pulloutDeployedBtn', function() {
        var id = $(this).val(); // Capture the ID

        // Log the ID for debugging
        console.log("Captured ID:", id);

        $.ajax({
            type: "GET",
            url: "query/code.php?id=" + id, // Request to fetch device data
            success: function(response) {
                try {
                    var res = jQuery.parseJSON(response); // Parse the response
                    console.log("Parsed Response:", res); // Log parsed response

                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {
                        $('#pullout_id').val(res.data.id);
                        $('#pullout_its_device').val(res.data.its_device);
                        $('#pullout_serial').val(res.data.serial);
                        $('#pullout_brand').val(res.data.brand);
                        $('#pullout_borrowers_date').val(res.data.borrowers_date);
                        $('#pullout_status').val(res.data.status);

                        $('#pulloutModal').modal('show');
                    }
                } catch (error) {
                    console.error("Error parsing JSON response:", error);
                }
            }
        });
    });

    // In your AJAX script
    $(document).on('submit', '#pulloutDeployedForm', function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        formData.append("pullout_deploy_device", true);

        $.ajax({
            type: "POST",
            url: "query/pullout.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                try {
                    // Force parsing as JSON, handle both string and object responses
                    var res = typeof response === 'string' ?
                        JSON.parse(response) :
                        response;

                    console.log("Parsed Response:", res);

                    if (res.status == 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'Pullout successful'
                        });

                        $('#pulloutModal').modal('hide');
                        $('#pulloutDeployedForm')[0].reset();
                        $('#deployTable').load(location.href + " #deployTable");
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'An error occurred'
                        });
                    }
                } catch (error) {
                    console.error("JSON Parsing Error:", error);
                    console.error("Raw Response:", response);

                    toastMixin.fire({
                        icon: 'error',
                        title: 'Response processing failed'
                    });
                }
            },
            error: function(xhr, status, error) {
                toastMixin.fire({
                    icon: 'error',
                    title: 'Request failed: ' + error
                });
            }
        });
    });


    ////////////////////////////////////////////////// UPDATE PC SET NAME ///////////////////////////////////////////////////////////////

    document.addEventListener('DOMContentLoaded', function() {
        // Handle clicks on all device items
        document.querySelectorAll('.list-group-item-action').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();

                const deviceType = this.getAttribute('data-device-type');
                const pcSetName = this.getAttribute('data-pc-set-name');

                // For debugging
                console.log('Device Type:', deviceType);
                console.log('PC Set Name:', pcSetName);

                showDevices(deviceType, pcSetName);
            });
        });

        // Global functions
        window.showDevices = function(deviceType, pcSetName = null) {
            const modal = new bootstrap.Modal(document.getElementById('deviceModal'));
            const modalTitle = document.getElementById('deviceModalLabel');
            const tableBody = document.getElementById('deviceTableBody');

            modalTitle.textContent = pcSetName ?
                `${deviceType} for PC Set: ${pcSetName}` :
                `Unassigned ${deviceType} Devices`;

            // For debugging
            console.log('Fetching devices for:', deviceType, 'PC Set:', pcSetName);

            // Fetch devices based on type and PC set
            const formData = new FormData();
            formData.append('action', 'get_devices');
            formData.append('device_type', deviceType);
            if (pcSetName) {
                formData.append('pc_set_name', pcSetName);
            }

            fetch('update_pc_set.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Response:', data); // For debugging

                    if (data.success) {
                        displayDevices(data.devices, deviceType, pcSetName);
                    } else {
                        console.error('Server error:', data.message);
                        tableBody.innerHTML = `
                    <tr>
                        <td colspan="4" class="text-center text-danger">
                            Error: ${data.message || 'Failed to fetch devices.'}
                        </td>
                    </tr>`;
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    tableBody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-danger">
                        Error connecting to server. Please try again.
                    </td>
                </tr>`;
                });

            modal.show();
        };

        window.displayDevices = function(devices, deviceType, pcSetName) {
            const tableBody = document.getElementById('deviceTableBody');
            tableBody.innerHTML = '';

            if (!devices || devices.length === 0) {
                tableBody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center">
                        No ${pcSetName ? '' : 'unassigned '}${deviceType} devices found.
                    </td>
                </tr>`;
                return;
            }

            devices.forEach(device => {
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
        };

        window.removeDevice = function(deviceId) {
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
        };

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>