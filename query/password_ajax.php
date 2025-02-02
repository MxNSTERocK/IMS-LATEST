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

    //////////////////////////////////////////// FORGOT PASSWORD  //////////////////////////////////////////////////////////////////////////

    $('#forgotPasswordForm').on('submit', function(e) {
    e.preventDefault();

    var email = $('#forgot_email').val();
    var newPassword = $('#forgot_password').val();
    var confirmPassword = $('#forgot_confirm_password').val();

    if (newPassword !== confirmPassword) {
        toastMixin.fire({
            icon: 'error',
            title: 'Passwords do not match.'
        });
        return;
    }

    $.ajax({
        type: 'POST',
        url: 'query/reset_password.php',
        data: {
            action: 'reset_password', // Add the action explicitly
            email: email,
            password: newPassword
        },
        success: function(response) {
            var res = jQuery.parseJSON(response);
            if (res.status === 200) {
                toastMixin.fire({
                        icon: 'success',
                        title: res.message || 'Password reset successful.'
                    })
                    .then(() => {
                        setTimeout(function() {
                            window.location.href = 'login.php';
                        }, 1000);
                    });
            } else {
                toastMixin.fire({
                    icon: 'error',
                    title: res.message || 'Error resetting password.'
                });
            }
        },
        error: function() {
            toastMixin.fire({
                icon: 'error',
                title: 'An error occurred. Please try again.'
            });
        }
    });
});


    //////////////////////////////////////////// PASSWORD VALIDATION //////////////////////////////////////////////////////////////////////////

    $(document).ready(function() {
        // Step 1: Send OTP
        $('#sendOtpBtn').on('click', function() {
            var email = $('#forgot_email').val();
            console.log('Send OTP button clicked, email:', email);

            $.ajax({
                type: 'POST',
                url: 'query/reset_password.php',
                data: {
                    action: 'send_otp',
                    email: email
                },
                success: function(response) {
                    var res = jQuery.parseJSON(response);
                    console.log('Response from server:', res);

                    if (res.status === 200) {
                        toastMixin.fire({
                                icon: 'success',
                                title: res.message || 'An OTP has been sent to your email.'
                            })
                            .then(() => {
                                $('#emailGroup').hide(); // Hide email input group
                                $('#otpGroup').show(); // Show OTP input group
                            });
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'Unable to send OTP. Please try again.'
                        })
                    }
                },
                error: function() {
                    toastMixin.fire({
                        icon: 'error',
                        title: res.message || 'Error sending OTP. Please try again.'
                    })
                }
            });
        });

        // Step 2: Verify OTP
        $('#verifyOtpBtn').on('click', function() {
            var otp = $('#otp').val();
            var email = $('#forgot_email').val();

            $.ajax({
                type: 'POST',
                url: 'query/verify_otp.php',
                data: {
                    otp: otp,
                    email: email
                },
                success: function(response) {
                    var res = jQuery.parseJSON(response);
                    if (res.status === 200) {
                        toastMixin.fire({
                            icon: 'success',
                            title: res.message || 'You can now reset your password.'
                        }).then(() => {
                            $('#otpGroup').hide();
                            $('#passwordGroup').show();
                            $('#confirmPasswordGroup').show();
                            $('#passwordIndicators').show();
                        });
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'Invalid OTP. Please try again.'
                        })
                    }
                },
                error: function() {
                    toastMixin.fire({
                        icon: 'error',
                        title: res.message || 'Error verifying OTP. Please try again.'
                    })
                }
            });
        });

        // Step 3: Password validation
        $('#forgot_password, #forgot_confirm_password').on('input', function() {
            var password = $('#forgot_password').val();
            var confirmPassword = $('#forgot_confirm_password').val();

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

            // Show the submit button if passwords match and all requirements are met
            if (lengthValid && uppercaseValid && lowercaseValid && numberValid && specialValid && password === confirmPassword) {
                $('.forgotBtn').show();
            } else {
                $('.forgotBtn').hide();
            }
        });

        // Form submission logic to handle password reset
        $('#forgotPasswordForm').on('submit', function(e) {
            e.preventDefault();

            var email = $('#forgot_email').val();
            var newPassword = $('#forgot_password').val();
            var confirmPassword = $('#forgot_confirm_password').val();

            if (newPassword !== confirmPassword) {
                toastMixin.fire({
                    icon: 'error',
                    title: res.message || 'Passwords do not match.'
                })
                return;
            }

            $.ajax({
                type: 'POST',
                url: 'query/reset_password.php',
                data: {
                    action: 'reset_password',
                    email: email,
                    password: newPassword
                },
                success: function(response) {
                    var res = jQuery.parseJSON(response);
                    if (res.status === 200) {

                        toastMixin.fire({
                                icon: 'success',
                                title: res.message || 'Password reset successful.'
                            })
                            .then(() => {
                                setTimeout(function() {
                                    window.location.href = 'login.php';
                                }, 1000);
                            });
                    } else {
                        toastMixin.fire({
                            icon: 'error',
                            title: res.message || 'Error resetting password.'
                        })
                    }
                },
                error: function() {
                    toastMixin.fire({
                        icon: 'error',
                        title: res.message || 'An error occurred. Please try again.'
                    })
                }
            });
        });
    });

</script>