<?php include "includes/admin_header.php";

?>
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
</style>
<div class="page-wrapper">

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Map</h3>
        </div>
        <!-- <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/pointdriver">Assigned Driver</a></li>
                <li class="breadcrumb-item active">Map</li>
            </ol>
        </div> -->

    </div>


    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label>Address<span class="star text-danger">*</span></label>
                                <textarea id="searchTextField2" class="form-control" name="address" rows="3"
                                    data-parsley-error-message="Please Enter Your Address" placeholder="Enter Address"
                                    required></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" class="form-control" id="lat" placeholder="Enter Your Religion" name="lat" value=''>
                <input type="hidden" class="form-control" id="lang" placeholder="Enter Your Religion" name="lang" value=''>
                <div class="col-md-12">

                    <div class="card">
                        <div class="card-body mapview">
                            <div id="map">
                                <div class="overlay"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>

    <?php include "includes/admin-footer.php";  ?>

    <style>
        .mapview div#map {
            overflow: visible;
            height: 500px;
            width: 100%;
        }
    </style>
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <!-- Main content -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4>View Order Map</h4>
                    </div>
                    <div class="col-sm-6">


                        <div class="col-sm-12">

                            <input type="hidden" id="id" value="<?= $id ?>">
                            <input type="hidden" id="latitude" value="22.8232479">
                            <input type="hidden" id="longitude" value="75.8900059">


                            <?php if (!empty($vendors)): ?>
                                <?php foreach ($vendors as $vendor):
                                    // print_r($vendor);
                                ?>
                                    <input type="hidden" class="userlatlng"
                                        value="<?= $vendor['user_name'] ?>|<?= $vendor['latitude'] ?>|<?= $vendor['longitude'] ?>|<?= $vendor['car_type'] ?>|<?= $vendor['user_image'] ?>|<?= $vendor['phone'] ?>">
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <input type="hidden" id="zoom" value="12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?= base_url('admin/home') ?>">Home</a></li>
                                <li class="breadcrumb-item active">Area</li>
                            </ol>
                        </div>
                    </div>
                </div>
        </section>
    </div>


    <!-- <script src="<?php echo base_url(); ?>assets/plugins/jquery/jquery.min.js"></script> -->

    <script src="https://maps.google.com/maps/api/js?libraries=places&key=AIzaSyBWG0ZCi63QT7H6rDeP7FUTxP12GHhwrZM"></script>
    <script type="text/javascript">
        google.maps.event.addDomListener(window, 'load', function() {

            autocomplete = "searchTextField2";

            lat = "latitude";

            lang = "longitude";



            var places = new google.maps.places.Autocomplete(document.getElementById(autocomplete));

            google.maps.event.addListener(places, 'place_changed', function() {

                var place = places.getPlace();

                var address = place.formatted_address;

                var latitude = place.geometry.location.lat();

                var longitude = place.geometry.location.lng();

                document.getElementById('lat').value = place.geometry.location.lat();

                document.getElementById('lang').value = place.geometry.location.lng();





                document.getElementById(autocomplete).value = address;

                document.getElementById('lat').value = place.geometry.location.lat();

                document.getElementById('lang').value = place.geometry.location.lng();

                var mesg = "Address: " + address;

                mesg += "\nLatitude: " + latitude;

                mesg += "\nLongitude: " + longitude;

                //myFirst(latitude,longitude);


                initMap();

            });



        });
    </script>
    <!-- 
<script src="<?php echo base_url(); ?>assets/plugins/jquery/jquery.min.js"></script> -->


    <script>
        // console.log(new google.maps)

        // myMap();
        var iconBase = '';

        function initMap() {
            if ($('#zoom').length > 0) {



                var latitude = $('#lat').val();
                var longitude = $('#lang').val();
                var zoom = '5';
                var distance = '10';
                var features = [];
                var user_name = "Sandeep Gathiya";
                var marker = [];
                var markercontent = [];
                var infocontent = [];
                var InforObj = [];
                var base_url = "";
                var id = $('#id').val();
                if (latitude == '') {
                    latitude = document.getElementById('latitude').value;
                }
                if (longitude == '') {
                    longitude = document.getElementById('longitude').value;
                }
                zoom = parseInt(document.getElementById('zoom').value);

                map = new google.maps.Map(document.getElementById('map'), {
                    center: new google.maps.LatLng(latitude, longitude),
                    zoom: zoom
                });

                const myLatLng = {
                    lat: 22.740280,
                    lng: 75.855953
                };

                /* User Marker */
                marker = new google.maps.Marker({
                    position: myLatLng,
                    icon: '<?= base_url('uploads/user-marker.png') ?>',
                    title: 'Sandeep Gathiya',
                    fillColor: '#000000',
                    label: {
                        text: 'User',
                        color: 'blue',
                        fontSize: '8px',
                        fontWeight: ''
                    },
                    labelAnchor: new google.maps.Point(22, 0),
                    map: map
                });

                $('.userlatlng').each(function(ind, elm) {


                    var seller = $(elm).val().split('|');

                    var seller_name = seller[0]

                    var seller_lat = parseFloat(seller[1])
                    var seller_lng = parseFloat(seller[2])

                    var vehicle = parseFloat(seller[3])
                    var user_image = seller[4]
                    var phone = seller[5]
                    const myLatLng2 = {
                        lat: seller_lat,
                        lng: seller_lng
                    };


                    if (vehicle == '1') {

                        const marker = new google.maps.Marker({
                            position: myLatLng2,
                            icon: {
                                url: '<?= base_url('upload/Group 13262.png') ?>',
                                scaledSize: new google.maps.Size(60, 65)
                            },

                            fillColor: '#000000',
                            label: {

                                color: 'green',
                                fontSize: '8px',
                                fontWeight: ''
                            },
                            labelAnchor: new google.maps.Point(22, 0),
                            map: map
                        });

                        marker.addListener('click', function() {
                            closeOtherInfo();
                            infowindow.open(marker.get('map'), marker);
                            InforObj[0] = infowindow;
                        });

                        marker.addListener('mouseover', function() {
                            closeOtherInfo();
                            infowindow.open(marker.get('map'), marker);
                            InforObj[0] = infowindow;
                        });

                        function closeOtherInfo() {
                            if (InforObj.length > 0) {

                                /* detach the info-window from the marker ... undocumented in the API docs */
                                InforObj[0].set("marker", null);

                                /* and close it */
                                InforObj[0].close();

                                /* blank the array */
                                InforObj.length = 0;
                            }
                        }

                        var contentString = '<div class="container">';
                        contentString +=
                            `<p><b>Driver  name</b>: ${seller_name.charAt(0).toUpperCase()}${seller_name.slice(1)}<p><b>Driver Mobile No</b>:${phone}</p>`;
                        contentString += `<p><img style="
                            height: 120px;
                            width: 120px;
                            border-radius: 50% !important;
                        " src="<?= base_url('/upload/customer_profiles/') ?>/${user_image}" /></p>`;
                        //   contentString += `<p><small><a href="<?= base_url('admin/request/edit_orders?edit_id=') ?>${id}">View Request</a></small></p>`;
                        contentString += '</div>';

                        const infowindow = new google.maps.InfoWindow({
                            content: contentString,
                            maxWidth: 300,
                            maxHeight: 400
                        });





                    } else {


                        const marker = new google.maps.Marker({
                            position: myLatLng2,
                            icon: '<?= base_url('upload/Group 13261.png') ?>',

                            fillColor: '#000000',
                            label: {

                                color: 'green',
                                fontSize: '8px',
                                fontWeight: ''
                            },
                            labelAnchor: new google.maps.Point(22, 0),
                            map: map
                        });

                        marker.addListener('click', function() {
                            closeOtherInfo();
                            infowindow.open(marker.get('map'), marker);
                            InforObj[0] = infowindow;
                        });

                        marker.addListener('mouseover', function() {
                            closeOtherInfo();
                            infowindow.open(marker.get('map'), marker);
                            InforObj[0] = infowindow;
                        });

                        function closeOtherInfo() {
                            if (InforObj.length > 0) {

                                /* detach the info-window from the marker ... undocumented in the API docs */
                                InforObj[0].set("marker", null);

                                /* and close it */
                                InforObj[0].close();

                                /* blank the array */
                                InforObj.length = 0;
                            }
                        }


                        var contentString = '<div class="container">';
                        contentString +=
                            `<p><b>Driver  name</b>: ${seller_name.charAt(0).toUpperCase()}${seller_name.slice(1)}<p><b>Driver Mobile No</b>:${phone}</p>`;
                        contentString += `<p><img style="
                        height: 120px;
                        width: 120px;
                        border-radius: 50% !important;
                    " src="<?= base_url('/upload/customer_profiles/') ?>/${user_image}" /></p>`;
                        //   contentString += `<p><small><a href="<?= base_url('admin/request/edit_orders?edit_id=') ?>${id}">View Request</a></small></p>`;
                        contentString += '</div>';

                        const infowindow = new google.maps.InfoWindow({
                            content: contentString,
                            maxWidth: 300,
                            maxHeight: 400
                        });


                    }



                })

                infoWindow = new google.maps.InfoWindow;
            }

        }

        initMap()
    </script>


    <style>
        .gm-style-iw-d {
            height: 200px;
            text-align: center;
        }
    </style>