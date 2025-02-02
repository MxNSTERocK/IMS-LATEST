<script>
    // Toast Notification Configuration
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
 
    $(document).ready(function () {
        loadNotifications();

        $(document).on('click', '.approveBtn, .disapproveBtn', function () {
            const id = $(this).val();
            const approvalStatus = $(this).data('status');

            $.ajax({
                type: 'POST',
                url: 'query/testing.php', 
                data: {
                    update_approval: true,
                    id: id,
                    approval_status: approvalStatus
                },
                success: function (response) {
                    try {
                        response = typeof response === 'string' ? JSON.parse(response) : response;

                        if (response.status === 200) {
                            toastMixin.fire({
                                icon: 'success',
                                title: response.message || 'Action completed successfully'
                            });

                            // Remove the notification and update the notification count
                            $(`button[value="${id}"]`).closest('a').fadeOut(300, function () {
                                $(this).remove();
                                fetchNotificationCount();
                            });
                        } else {
                            toastMixin.fire({
                                icon: 'error',
                                title: response.message || 'An error occurred'
                            });
                        }
                    } catch (e) {
                        console.error('Error parsing response:', e);
                        toastMixin.fire({
                            icon: 'error',
                            title: 'Failed to parse the response from the server.'
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    toastMixin.fire({
                        icon: 'error',
                        title: 'An error occurred: ' + error
                    });
                }
            });
        });

        // Load Notifications
        function loadNotifications() {
            $.ajax({
                url: 'query/load_notifications.php',
                method: 'GET',
                success: function (response) {
                    $('.notif-center').html(response);
                    fetchNotificationCount();
                },
                error: function (xhr, status, error) {
                    console.error('Error loading notifications:', error);
                }
            });
        }

        // Fetch Notification Count
        function fetchNotificationCount() {
            $.ajax({
                url: 'query/fetch_notification_count.php',
                method: 'GET',
                success: function (response) {
                    const count = parseInt(response, 10);
                    $('.notification').text(count);
                    $('.dropdown-title').text(`You have ${count} new notifications`);
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching notification count:', error);
                }
            });
        }
    });
</script>
