<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Edit Surge Details</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item">UM</li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </div>
        <div class="">
            <button class="right-side-toggle waves-effect waves-light btn-inverse btn btn-circle btn-sm pull-right m-l-10"><i class="ti-settings text-white"></i></button>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Container fluid  -->
    <!-- ============================================================== -->
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <div class="row">
            <div class="box-header with-border">
                <h3 class="box-title"></h3>
                <div class="edituser"></div>
            </div><!-- /.box-header -->
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <!-- -->
                        <?php
                        $id = $_GET['id2'];

                        $query = $this->db->query("SELECT * FROM  surge_charge WHERE  id ='$id'");
                        $row = $query->row('search');
                        ?>
                        <form action="<?php echo base_url(); ?>admin/updatesearch" role="form" method="post" id="signupForm">
                            <div class="row">
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Location</label>
                                        <input type="text" class="form-control" id="searchTextField" autocomplete="on" value="<?php echo $row->location; ?>" placeholder="Enter Location" name="location">

                                        <input name="lat" type="hidden" class="form-control" id="cityLat" required value="<?php echo $row->lat; ?>">
                                        <input name="lang" type="hidden" class="form-control" required id="cityLng" value="<?php echo $row->lang; ?>">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Date</label>
                                        <input type="date" id="minDate" class="form-control " name="date" value="<?php echo $row->date; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Start time</label>
                                        <input id="signup-username" type="time" name="start_time" value="<?php echo $row->start_time; ?>" class="form-control regcom sample" required="" placeholder="Start time">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">End time</label>
                                        <input type="time" name="end_time" value="<?php echo $row->end_time; ?>" class="form-control regcom " id="signup-email" placeholder="End time" required="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Percent(%)</label>
                                        <input id="id" name="id" class="form-control" type="hidden" value="<?php echo $row->id; ?>">
                                        <input id="signup-username" name="amount" value="<?php echo $row->amount; ?>" class="form-control regcom sample" required="" placeholder="Amount">
                                    </div>
                                </div>
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Radius (KM)</label>
                                        <input name="radius" type="number" class="form-control " required value="<?php echo $row->radius; ?>">
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="form-group ">
                                        <label>Select Vehicle</label>
                                        <select class="form-control" style="width: 100%;" name="vehicle_type">
                                            <option value='1' <?= (isset($row->vehicle_type) && $row->vehicle_type == '1') ? 'selected' : "" ?>>Bike</option>
                                            <option value='2' <?= (isset($row->vehicle_type) && $row->vehicle_type == '2') ? 'selected' : "" ?>>Car</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input name="notify_all" type="checkbox" class="form-control " value="1" <?= (isset($row->notify_all) && $row->notify_all == '1') ? 'checked' : "" ?> >
                                        <label>Notify All Drivers</label>
                                    </div>
                                </div>

                                <!-- /.form group -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary" value="Submit" name="Save"> Save </button>
                                    </div>
                                </div>
                            </div>

                    </div>
                </div>
            </div>
        </div>
        </form>
        <!-- -->
    </div>
</div>
</div>
</div>
</div>

<script src="https://maps.google.com/maps/api/js?libraries=places&amp;key=AIzaSyCHFEe9xv9B5LZRW4JME4T68fyQgIm2hII"></script>
<script src="<?php echo base_url(); ?>assets/js/validation.js"></script>
<script>
    function initialize() {
        var input = document.getElementById('searchTextField');
        var autocomplete = new google.maps.places.Autocomplete(input);
        google.maps.event.addListener(autocomplete, 'place_changed', function() {
            var place = autocomplete.getPlace();
            $("#cityLat").val(place.geometry.location.lat());
            $("#cityLng").val(place.geometry.location.lng());
        });
    }
    google.maps.event.addDomListener(window, 'load', initialize);
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var today = new Date().toISOString().split('T')[0];
        $("#minDate").attr('min', today);
    });
</script>