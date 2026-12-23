<?php include "includes/admin_header.php"; ?>

<style>
    #aap {
        opacity: 1;
        transition: opacity 1000ms;
        background-color: #9ad890;
        color: white;
    }

    #aap.waa {
        opacity: 0;
    }

    .notification-type {
        border: 1px solid #ddd;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 5px;
    }

    #specificUserSection {
        border: 1px solid #e0e0e0;
        padding: 15px;
        border-radius: 5px;
        background-color: #f9f9f9;
    }

    .user-option {
        margin-bottom: 8px;
        padding: 8px;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        background: white;
    }

    .user-option:hover {
        background-color: #f0f8ff;
    }

    .selected-user {
        background-color: #e3f2fd !important;
        border-color: #2196f3 !important;
    }

    .user-badge {
        font-size: 12px;
        margin-left: 10px;
    }

    .dataTables_filter {
        top: 25px;
    }

    .bg-info {
        background-color: #0080ff !important;
        color: #fff;
    }

    #usersList {
        display: flex;
        justify-content: space-between;
    }

    .user-category {
        width: 49%;
        height: 300px;
        overflow-y: auto;
    }

    .bg-primary {
        background-color: #5c4ac7 !important;
        color: #fff;
    }

    .bg-success {
        background-color: #f33f22 !important;
        color: #fff;
    }
</style>

<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">
                <i class="fas fa-bell"></i> Push Notifications
            </h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item active">Push Notifications</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Flash Message -->
        <?php if (($this->session->flashdata('item'))) {
            $message = $this->session->flashdata('item'); ?>
            <div id="flash-alert" class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom:15px;">
                <?php echo htmlspecialchars($message['message']); ?>
                <button type="button" id="flash-close" class="close" style="float:right;font-size:1.4rem;font-weight:700;line-height:1;background:none;border:none;cursor:pointer;" aria-label="Close">&times;</button>
            </div>
        <?php } ?>


        <!-- Send Notification Form -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form role="form" id="NotificationForm" method="post" action="<?php echo base_url('admin/send_notification'); ?>">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Title</label>
                                        <input name="title" type="text" class="form-control" placeholder="Enter notification title" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Message</label>
                                        <textarea name="message" class="form-control" rows="3" placeholder="Enter notification message" required></textarea>
                                    </div>

                                    <!-- Notification Type Selection -->
                                    <div class="notification-type">
                                        <label class="form-label"><strong>Send To:</strong></label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="send_to" id="all_users" value="all" checked>
                                            <label class="form-check-label" for="all_users">
                                                <i class="fas fa-users"></i> All Users (Passengers + Drivers)
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="send_to" id="passengers_only" value="passengers">
                                            <label class="form-check-label" for="passengers_only">
                                                <i class="fas fa-user"></i> Passengers Only
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="send_to" id="drivers_only" value="drivers">
                                            <label class="form-check-label" for="drivers_only">
                                                <i class="fas fa-car"></i> Drivers Only
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="send_to" id="specific_user" value="specific">
                                            <label class="form-check-label" for="specific_user">
                                                <i class="fas fa-user-circle"></i> Specific Users (Multiple Selection)
                                            </label>
                                        </div>
                                    </div>

                                    <div id="specificUserSection" class="form-group" style="display: none;">
                                        <label><strong>Select Users (Click to select multiple):</strong></label>
                                        <div class="mb-2">
                                            <small class="text-muted">Selected: <span id="selectedCount">0</span> users</small>
                                            <button type="button" class="btn btn-sm btn-outline-secondary float-end" onclick="clearSelection()">
                                                <i class="fas fa-times"></i> Clear All
                                            </button>
                                        </div>

                                        <div class="form-group mb-3">
                                            <input type="text" id="userSearch" class="form-control" placeholder="Search users by name or phone...">
                                        </div>

                                        <div id="usersList" style=" overflow-y: auto; border: 1px solid #ddd; padding: 10px; background: white;">
                                            <div class="user-category">
                                                <h6 class="text-primary">
                                                    <i class="fas fa-user"></i> Passengers
                                                    <small class="text-muted">(<span id="passengerCount">0</span>)</small>
                                                </h6>
                                                <div id="passengersContainer">
                                                    <?php
                                                    $passengers = $this->db->query("
                                                        SELECT id, username as name, mobile as phone, 'passenger' as type 
                                                        FROM userdetails 
                                                        ORDER BY username
                                                    ")->result_array();

                                                    foreach ($passengers as $passenger): ?>
                                                        <div class="user-option" data-user-id="<?php echo $passenger['type'] . '_' . $passenger['id']; ?>" data-type="passenger" data-name="<?php echo $passenger['name']; ?>" data-phone="<?php echo $passenger['phone']; ?>">
                                                            <div class="form-check">
                                                                <input type="checkbox" class="form-check-input user-checkbox" name="specific_users[]" value="<?php echo $passenger['type'] . '_' . $passenger['id']; ?>" style="display: none;">
                                                                <label class="form-check-label w-100">
                                                                    <strong><?php echo $passenger['name']; ?></strong>
                                                                    <span class="text-muted">(<?php echo $passenger['phone']; ?>)</span>
                                                                    <span class="badge bg-info user-badge">Passenger</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>

                                            <div class="user-category">
                                                <h6 class="text-warning">
                                                    <i class="fas fa-car"></i> Drivers
                                                    <small class="text-muted">(<span id="driverCount">0</span>)</small>
                                                </h6>
                                                <div id="driversContainer">
                                                    <?php
                                                    $drivers = $this->db->query("
                                                        SELECT id, user_name as name, phone, 'driver' as type 
                                                        FROM driver_details 
                                                        ORDER BY user_name
                                                    ")->result_array();

                                                    foreach ($drivers as $driver): ?>
                                                        <div class="user-option" data-user-id="<?php echo $driver['type'] . '_' . $driver['id']; ?>" data-type="driver" data-name="<?php echo $driver['name']; ?>" data-phone="<?php echo $driver['phone']; ?>">
                                                            <div class="form-check">
                                                                <input type="checkbox" class="form-check-input user-checkbox" name="specific_users[]" value="<?php echo $driver['type'] . '_' . $driver['id']; ?>" style="display: none;">
                                                                <label class="form-check-label w-100">
                                                                    <strong><?php echo $driver['name']; ?></strong>
                                                                    <span class="text-muted">(<?php echo $driver['phone']; ?>)</span>
                                                                    <span class="badge bg-warning user-badge">Driver</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="selectedUsersPreview" class="mt-3" style="display: none;">
                                            <label><strong>Selected Users:</strong></label>
                                            <div id="selectedUsersList" class="d-flex flex-wrap gap-2 p-2 border rounded bg-light">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group mt-3">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-paper-plane"></i> Send Notification
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications List -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="notificationsTable" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Message</th>
                                        <th>Sent To</th>
                                        <th>Recipients</th>
                                        <th>Sent Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $notifications = $this->db->query("SELECT * FROM notification_message ORDER BY id DESC")->result();
                                    $i = 0;
                                    if ($notifications) {
                                        foreach ($notifications as $notification) {
                                            $i++; ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $notification->title; ?></td>
                                                <td><?php echo $notification->message; ?></td>
                                                <td>
                                                    <?php
                                                    $sent_to = isset($notification->send_to) ? $notification->send_to : 'all';
                                                    $badge_class = [
                                                        'all' => 'bg-primary',
                                                        'passengers' => 'bg-info',
                                                        'drivers' => 'bg-warning',
                                                        'specific' => 'bg-success'
                                                    ][$sent_to] ?? 'bg-secondary';
                                                    ?>
                                                    <span class="badge <?php echo $badge_class; ?>">
                                                        <?php
                                                        echo ucfirst($sent_to);
                                                        ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php
                                                    $driver_count = (!empty($notification->driver_id) && $notification->driver_id != '0') ? substr_count($notification->driver_id, ',') + 1 : 0;
                                                    $user_count = (!empty($notification->user_id) && $notification->user_id != '0') ? substr_count($notification->user_id, ',') + 1 : 0;

                                                    if ($driver_count > 0 && $user_count > 0) {
                                                        echo "<span class='badge bg-warning'>Drivers: $driver_count</span> ";
                                                        echo "<span class='badge bg-info'>Passengers: $user_count</span>";
                                                    } elseif ($driver_count > 0) {
                                                        echo "<span class='badge bg-warning'>$driver_count Drivers</span>";
                                                    } elseif ($user_count > 0) {
                                                        echo "<span class='badge bg-info'>$user_count Passengers</span>";
                                                    } else {
                                                        echo "<span class='badge bg-secondary'>No recipients</span>";
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    if (!empty($notification->added_notify_date)) {
                                                        echo date('M j, Y H:i', strtotime($notification->added_notify_date));
                                                    } else {
                                                        echo 'N/A';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-success">Sent</span>
                                                </td>
                                            </tr>
                                        <?php }
                                    } else { ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No notifications sent yet.</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        updateUserCounts();

        $('#notificationsTable').DataTable({
            dom: 'Bfrtip',
            "order": [
                [0, 'asc']
            ],
            buttons: [

            ],
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search records",
            }
        });

        $('input[name="send_to"]').change(function() {
            if ($(this).val() === 'specific') {
                $('#specificUserSection').show();
            } else {
                $('#specificUserSection').hide();
                clearSelection();
            }
        });

        $('.user-option').click(function(e) {
            e.stopPropagation();

            const checkbox = $(this).find('.user-checkbox');
            const isChecked = checkbox.prop('checked');

            if (isChecked) {
                checkbox.prop('checked', false);
                $(this).removeClass('selected-user');
            } else {
                checkbox.prop('checked', true);
                $(this).addClass('selected-user');
            }

            updateSelectionCount();
            updateSelectedUsersPreview();
        });

        $('#userSearch').on('keyup', function() {
            const searchTerm = $(this).val().toLowerCase();

            $('.user-option').each(function() {

                const userName = String($(this).data('name') || "").toLowerCase();
                const userPhone = String($(this).data('phone') || "").toLowerCase();

                if (userName.includes(searchTerm) || userPhone.includes(searchTerm)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });

            updateVisibleCounts();
        });




        $("#NotificationForm").validate({
            rules: {
                title: "required",
                message: "required",
                'specific_users[]': {
                    required: function() {
                        return $('input[name="send_to"]:checked').val() === 'specific';
                    }
                }
            },
            messages: {
                'specific_users[]': "Please select at least one user"
            },
            submitHandler: function(form) {
                const submitBtn = $(form).find('button[type="submit"]');
                const originalText = submitBtn.html();
                submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Sending...').prop('disabled', true);

                form.submit();
            }
        });

        // Flash message: auto-dismiss after 4 seconds, manual close via × button
        if ($('#flash-alert').length) {
            var flashTimer = setTimeout(function() {
                $('#flash-alert').fadeOut(600, function() { $(this).remove(); });
            }, 4000);
            $('#flash-close').on('click', function() {
                clearTimeout(flashTimer);
                $('#flash-alert').fadeOut(300, function() { $(this).remove(); });
            });
        }
    });

    function updateSelectionCount() {
        const selectedCount = $('.user-checkbox:checked').length;
        $('#selectedCount').text(selectedCount);

        if (selectedCount > 0) {
            $('#selectedUsersPreview').show();
        } else {
            $('#selectedUsersPreview').hide();
        }
    }

    function updateUserCounts() {
        const passengerCount = $('#passengersContainer .user-option:visible').length;
        const driverCount = $('#driversContainer .user-option:visible').length;

        $('#passengerCount').text(passengerCount);
        $('#driverCount').text(driverCount);
    }

    function updateVisibleCounts() {
        const visiblePassengers = $('#passengersContainer .user-option:visible').length;
        const visibleDrivers = $('#driversContainer .user-option:visible').length;

        $('#passengerCount').text(visiblePassengers);
        $('#driverCount').text(visibleDrivers);
    }

    function updateSelectedUsersPreview() {
        const selectedUsersList = $('#selectedUsersList');
        selectedUsersList.empty();

        $('.user-checkbox:checked').each(function() {
            const userOption = $(this).closest('.user-option');
            const userId = userOption.data('user-id');
            const userName = userOption.data('name');
            const userType = userOption.data('type');
            const userPhone = userOption.data('phone');

            const badgeClass = userType === 'passenger' ? 'bg-info' : 'bg-warning';
            const badgeText = userType === 'passenger' ? 'Passenger' : 'Driver';

            selectedUsersList.append(`
            <span class="badge ${badgeClass} p-2">
                ${userName} (${userPhone})
                <button type="button" class="btn-close btn-close-white ms-1" style="font-size: 10px;" onclick="deselectUser('${userId}')"></button>
            </span>
        `);
        });
    }

    function deselectUser(userId) {
        $(`.user-option[data-user-id="${userId}"]`).removeClass('selected-user').find('.user-checkbox').prop('checked', false);
        updateSelectionCount();
        updateSelectedUsersPreview();
    }

    function clearSelection() {
        $('.user-checkbox').prop('checked', false);
        $('.user-option').removeClass('selected-user');
        updateSelectionCount();
        updateSelectedUsersPreview();
        $('#userSearch').val('').trigger('keyup');
    }
</script>




<?php include "includes/admin-footer.php"; ?>