<?php include "includes/admin_header.php"; ?>

<style>
    .title {
        line-height: 25px;
        font-size: 20px;
    }

    .table td {
        padding: 5px !important;
    }

    .b_dtl {
        margin-top: 20px;
    }

    .sos-marker {
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }

        100% {
            transform: scale(1);
        }
    }

    .alert-critical {
        border-left: 4px solid #dc3545;
        background-color: #fff5f5;
    }

    .alert-warning {
        border-left: 4px solid #ffc107;
        background-color: #fffbf0;
    }
</style>

<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">SOS Alerts</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/sos">SOS Alerts</a></li>
                <li class="breadcrumb-item active">SOS</li>
            </ol>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid d-none">
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-white bg-danger">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 id="activeAlertsCount">0</h4>
                                    <p class="mb-0">Active Alerts</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 id="driverAlertsCount">0</h4>
                                    <p class="mb-0">Driver SOS</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-car fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 id="passengerAlertsCount">0</h4>
                                    <p class="mb-0">Passenger SOS</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-user fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 id="totalAlertsCount">0</h4>
                                    <p class="mb-0">Total Today</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-bell fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-map-marker-alt"></i> Live SOS Alerts Map
                                <small class="float-end" id="lastUpdated">Last updated: Just now</small>
                            </h5>
                        </div>
                        <div class="card-body mapview">
                            <div id="map">
                                <div class="overlay"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-warning">
                            <h5 class="mb-0">
                                <i class="fas fa-list"></i> Active Alerts
                                <button class="btn btn-sm btn-light float-end" onclick="refreshAlerts()">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div id="activeAlertsList" style="max-height: 500px; overflow-y: auto;">
                                <div class="text-center py-4">
                                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                                    <p>Loading alerts...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Manage Emergency Numbers</h4>

                            <!-- Form -->
                            <form id="emergencyNumbersForm" class="row mb-4">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Select City</label>
                                        <select name="city_id" id="city_id" class="form-control" required>
                                            <option value="">-- Select City --</option>
                                            <?php foreach ($cities as $city): ?>
                                                <option value="<?= $city['id']; ?>"><?= $city['name']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Police Number</label>
                                        <input type="text" class="form-control" name="police_number" required>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Ambulance Number</label>
                                        <input type="text" class="form-control" name="ambulance_number" required>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Fire Department Number</label>
                                        <input type="text" class="form-control" name="fire_number" required>
                                    </div>
                                </div>

                                <div class="col-md-12 d-flex justify-content-end">
                                    <button type="submit" class="btn btn-success">Save / Update</button>
                                </div>
                            </form>

                            <!-- List -->
                            <h5 class="mt-4">Existing Emergency Numbers</h5>

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>City</th>
                                        <th>Police</th>
                                        <th>Ambulance</th>
                                        <th>Fire</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($numbers_list as $num): ?>
                                        <tr id="row-<?= $num['city_id']; ?>">
                                            <td><?= $num['name'] ?? 'N/A'; ?></td>
                                            <td><?= $num['police_number']; ?></td>
                                            <td><?= $num['ambulance_number']; ?></td>
                                            <td><?= $num['fire_number']; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-info edit-btn" data-city="<?= $num['city_id']; ?>">Edit</button>
                                                <button class="btn btn-sm btn-danger delete-btn" data-city="<?= $num['city_id']; ?>">Delete</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>




                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>





</div>

<?php include "includes/admin-footer.php"; ?>

<style>
    .mapview div#map {
        overflow: visible;
        height: 500px;
        width: 100%;
    }

    .alert-item {
        border-bottom: 1px solid #eee;
        padding: 10px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .alert-item:hover {
        background-color: #f8f9fa;
    }

    .alert-item.active {
        background-color: #e3f2fd;
    }

    .sos-badge {
        font-size: 10px;
        padding: 3px 6px;
    }
</style>

<script src="https://maps.google.com/maps/api/js?libraries=places&key=AIzaSyBWG0ZCi63QT7H6rDeP7FUTxP12GHhwrZM"></script>

<script>
    let map;
    let markers = [];
    let infoWindows = [];
    let activeAlertId = null;

    function initMap() {
        const defaultCenter = {
            lat: 22.8232479,
            lng: 75.8900059
        };

        map = new google.maps.Map(document.getElementById('map'), {
            center: defaultCenter,
            zoom: 12,
            styles: [{
                "featureType": "poi",
                "stylers": [{
                    "visibility": "off"
                }]
            }]
        });

        loadActiveAlerts();

        setInterval(loadActiveAlerts, 30000);
    }

    function loadActiveAlerts() {
        $.ajax({
            url: '<?php echo base_url("admin/get_active_alerts_map"); ?>',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    updateAlertsList(response.data.alerts);
                    updateMapMarkers(response.data.alerts);
                    updateStats(response.data.stats);
                    $('#lastUpdated').text('Last updated: ' + new Date().toLocaleTimeString());
                }
            },
            error: function() {
                console.error('Failed to load alerts');
            }
        });
    }

    // Update the alerts list sidebar
    function updateAlertsList(alerts) {
        const container = $('#activeAlertsList');

        if (alerts.length === 0) {
            container.html(`
                <div class="text-center py-4">
                    <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                    <h6>No Active Alerts</h6>
                    <p class="text-muted small">All clear! No active SOS alerts.</p>
                </div>
            `);
            return;
        }

        let html = '';
        alerts.forEach(alert => {
            const timeAgo = getTimeAgo(alert.triggered_at);
            const badgeClass = alert.user_type === 'driver' ? 'bg-warning' : 'bg-primary';
            const icon = alert.user_type === 'driver' ? 'fa-car' : 'fa-user';

            html += `
                <div class="alert-item ${alert.id === activeAlertId ? 'active' : ''}" 
                     onclick="focusOnMarker(${alert.id})" 
                     data-alert-id="${alert.id}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center mb-1">
                                <span class="badge ${badgeClass} sos-badge me-2">
                                    <i class="fas ${icon}"></i> ${alert.user_type}
                                </span>
                                <strong class="text-truncate">${alert.user_name}</strong>
                            </div>
                            <small class="text-muted d-block">
                                <i class="fas fa-phone"></i> ${alert.user_phone || 'N/A'}
                            </small>
                            <small class="text-muted d-block">
                                <i class="fas fa-clock"></i> ${timeAgo}
                            </small>
                            ${alert.trip_id ? `
                            <small class="text-muted d-block">
                                <i class="fas fa-route"></i> Trip #${alert.trip_id}
                            </small>
                            ` : ''}
                        </div>
                        <div class="text-end d-none">
                            <button class="btn btn-sm btn-outline-danger" onclick="viewAlertDetails(${alert.id}, event)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });

        container.html(html);
    }

    // Update markers on the map
    function updateMapMarkers(alerts) {
        // Clear existing markers
        markers.forEach(marker => marker.setMap(null));
        infoWindows.forEach(infoWindow => infoWindow.close());
        markers = [];
        infoWindows = [];

        // Add new markers
        alerts.forEach(alert => {
            if (!alert.latitude || !alert.longitude) return;

            const position = {
                lat: parseFloat(alert.latitude),
                lng: parseFloat(alert.longitude)
            };

            // Different icons for passenger vs driver
            const icon = alert.user_type === 'driver' ?
                '<?= base_url("assets/img/passenger-sos-marker.jpg") ?>' :
                '<?= base_url("assets/img/passenger-sos-marker.jpg") ?>';

            const marker = new google.maps.Marker({
                position: position,
                map: map,
                title: `${alert.user_type} SOS: ${alert.user_name}`,
                icon: {
                    url: icon,
                    scaledSize: new google.maps.Size(40, 40),
                    anchor: new google.maps.Point(20, 40)
                },
                animation: google.maps.Animation.BOUNCE
            });

            // Info window content
            const contentString = `
                <div class="sos-info-window" style="min-width: 250px;">
                    <div class="alert ${alert.user_type === 'driver' ? 'alert-warning' : 'alert-danger'} mb-2">
                        <h6 class="mb-1">
                            <i class="fas ${alert.user_type === 'driver' ? 'fa-car' : 'fa-user'}"></i>
                            ${alert.user_type.toUpperCase()} SOS ALERT
                        </h6>
                    </div>
                    <p><strong>Name:</strong> ${alert.user_name}</p>
                    <p><strong>Phone:</strong> ${alert.user_phone || 'N/A'}</p>
                    <p><strong>Time:</strong> ${new Date(alert.triggered_at).toLocaleString()}</p>
                    ${alert.location_address ? `<p><strong>Location:</strong> ${alert.location_address}</p>` : ''}
                    ${alert.trip_id ? `<p><strong>Trip ID:</strong> #${alert.trip_id}</p>` : ''}
                    <div class="d-grid gap-1 mt-2">
                        <a href="tel:${alert.user_phone}" class="btn btn-sm btn-primary">
                            <i class="fas fa-phone"></i> Call User
                        </a>
                        <a href="https://maps.google.com/?q=${alert.latitude},${alert.longitude}" 
                           target="_blank" class="btn btn-sm btn-success">
                            <i class="fas fa-map-marker-alt"></i> Open in Maps
                        </a>
                        <button onclick="viewAlertDetails(${alert.id})" class="btn btn-sm btn-info">
                            <i class="fas fa-info-circle"></i> View Details
                        </button>
                    </div>
                </div>
            `;

            const infoWindow = new google.maps.InfoWindow({
                content: contentString,
                maxWidth: 300
            });

            marker.addListener('click', () => {
                infoWindows.forEach(iw => iw.close());
                infoWindow.open(map, marker);
                setActiveAlert(alert.id);
            });

            markers.push(marker);
            infoWindows.push(infoWindow);
        });

        if (alerts.length > 0) {
            const bounds = new google.maps.LatLngBounds();
            alerts.forEach(alert => {
                if (alert.latitude && alert.longitude) {
                    bounds.extend(new google.maps.LatLng(
                        parseFloat(alert.latitude),
                        parseFloat(alert.longitude)
                    ));
                }
            });
            map.fitBounds(bounds);
        }
    }

    function updateStats(stats) {
        $('#activeAlertsCount').text(stats.active_count || 0);
        $('#driverAlertsCount').text(stats.driver_count || 0);
        $('#passengerAlertsCount').text(stats.passenger_count || 0);
        $('#totalAlertsCount').text(stats.today_count || 0);
    }

    function getTimeAgo(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffMs = now - date;
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMs / 3600000);

        if (diffMins < 1) return 'Just now';
        if (diffMins < 60) return `${diffMins}m ago`;
        if (diffHours < 24) return `${diffHours}h ago`;
        return `${Math.floor(diffHours / 24)}d ago`;
    }

    function setActiveAlert(alertId) {
        activeAlertId = alertId;
        $('.alert-item').removeClass('active');
        $(`.alert-item[data-alert-id="${alertId}"]`).addClass('active');
    }

    function focusOnMarker(alertId) {
        const alert = markers.find((marker, index) => {
            return marker.alertId === alertId;
        });

        if (alert) {
            map.setCenter(alert.getPosition());
            map.setZoom(15);
            setActiveAlert(alertId);
        }
    }

    // View alert details
    function viewAlertDetails(alertId, event = null) {
        if (event) event.stopPropagation();

        window.open(
            '<?php echo base_url("admin/details"); ?>/' + alertId,
            '_blank'
        );
    }

    // Refresh alerts manually
    function refreshAlerts() {
        loadActiveAlerts();
    }

    // Initialize map when page loads
    $(document).ready(function() {
        initMap();
    });
</script>


<script>
    $(document).ready(function() {

        $('#emergencyNumbersForm').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: '<?php echo site_url("admin/update_emergency_numbers"); ?>',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    alert(response.message);
                    if (response.status === 'success') location.reload();
                },
                error: function() {
                    alert('Error updating emergency numbers.');
                }
            });
        });

        $('.edit-btn').on('click', function() {
            let city_id = $(this).data('city');

            $.ajax({
                url: '<?php echo base_url("admin/get_emergency_number_by_city"); ?>/' + city_id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data) {
                        $('#city_id').val(data.city_id);
                        $('[name="police_number"]').val(data.police_number);
                        $('[name="ambulance_number"]').val(data.ambulance_number);
                        $('[name="fire_number"]').val(data.fire_number);
                        $('html, body').animate({
                            scrollTop: 0
                        }, 'fast');
                    }
                }
            });
        });

        $('.delete-btn').on('click', function() {
            let city_id = $(this).data('city');
            if (confirm('Are you sure you want to delete emergency numbers for this city?')) {
                $.ajax({
                    url: '<?php echo base_url("admin/delete_emergency_number"); ?>/' + city_id,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        alert(response.message);
                        if (response.status === 'success') {
                            $('#row-' + city_id).fadeOut(500, function() {
                                $(this).remove();
                            });
                        }
                    },
                    error: function() {
                        alert('Error deleting emergency numbers.');
                    }
                });
            }
        });

    });
</script>