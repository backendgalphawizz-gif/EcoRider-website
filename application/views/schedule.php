<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url(); ?>assets/jquery-timepicker-min.js"></script>
<style>
    .ui-timepicker-wrapper {
        height: 160px !important;
    }

    .timepicker {
        width: 450px;
    }
</style>
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Schedule Management</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
                <li class="breadcrumb-item">ABD</li>
                <li class="breadcrumb-item active">Taxi</li>
            </ol>
        </div>
    </div>
    <?php $query = $this->db->query(" SELECT * FROM `settings` order by id DESC ");
    $row = $query->row('settings');
    if ($row->places == 'google') { ?>

        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAzWKOX71IubaSG0BhDPsPermCzIuZaOHs&libraries=places&callback=initAutocomplete&sensor=false" async defer>
        </script>

        <script type="text/javascript">
            /******* get google places ********/
            function initialize(id) {
                //alert(id);
                var cntry = document.getElementById('countryin').value;
                var options = {
                    types: ['(cities)'],
                    componentRestrictions: {
                        country: cntry
                    }
                };
                var input = document.getElementById(id);
                var autocomplete = new google.maps.places.Autocomplete(input, options);
                //var autocomplete1 = new google.maps.places.Autocomplete(input, options);

                /******* get lat and longitude ********/

                google.maps.event.addListener(autocomplete, 'place_changed', function() {

                    var placeA = autocomplete.getPlace();
                    var latLong = autocomplete.getPlace().geometry.location;
                    var js = JSON.stringify(latLong);
                    var par = JSON.parse(js);
                    if (id == "autocomplete") {
                        document.getElementById('pickup_lat').value = par.lat;
                        document.getElementById('pickup_lng').value = par.lng;
                        getDistance();
                    } else if (id == "autocomp") {

                        document.getElementById('drop_lat').value = par.lat;
                        document.getElementById('drop_lng').value = par.lng;
                        getDistance();
                    } else {

                    }
                });

            }
            //  google.maps.event.addDomListener(window, 'load', initialize);

            /*****GET DISTANCE BASED ON LAT AND LONG*****/
            function getDistance() {

                var pickup_lat = document.getElementById('pickup_lat').value;
                var pickup_lng = document.getElementById('pickup_lng').value;
                var drop_lat = document.getElementById('drop_lat').value;
                var drop_lng = document.getElementById('drop_lng').value;

                if (pickup_lat != '' && pickup_lng != '' && drop_lat != '' && drop_lng != '') {
                    //alert(pickup_lat+pickup_lng+drop_lat+drop_lng);
                    $.ajax({
                        url: '<?php echo base_url(); ?>admin/getDistance',
                        method: 'post',
                        data: {
                            pickup_lat: pickup_lat,
                            pickup_lng: pickup_lng,
                            drop_lat: drop_lat,
                            drop_lng: drop_lng
                        },
                        success: function(res) {
                            console.log(res);
                            $('#dist').val(res);
                        }
                    });
                }

            }
        </script>

    <?php } else { ?>

        <script type="text/javascript">
            $(document).ready(function() {
                $(".auto-place").autocomplete({
                    source: '<?php echo base_url(); ?>admin/auto_places',
                    minLength: 1
                });
            });
        </script>
    <?php } ?>
    <input type='hidden' value='<?php echo $row->country; ?>' id='countryin'>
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
            <?php if ($this->session->flashdata('message_name')) { ?>
                <div class="alert alert-success col-md-12">
                    <center> <?= $this->session->flashdata('message_name') ?> </center>
                </div>
            <?php } ?>
            <?php if ($this->session->flashdata('message_name1')) { ?>
                <div class="alert alert-danger col-md-12">
                    <center> <?= $this->session->flashdata('message_name1') ?> </center>
                </div>
            <?php } ?>
            <div class="box-header with-border">
                <h3 class="box-title"></h3>
                <div class="adminuser1"></div>
            </div><!-- /.box-header -->
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <?php
                        $req = "required";
                        $styl = "display:block";
                        if (isset($edit['id']) && $edit['id'] == 1) {
                            $styl = "display:none";
                            $req = "";
                        }
                        ?>
                        <form method="post" action="<?php echo isset($edit['id']) ? site_url('admin/update_schedule/' . $edit['id']) : site_url('admin/update_schedule'); ?>">
                            <div class="row">
                                <?php  
                                    $req="required";
                                    $styl="display:block"; 
                                    if($row->id==1){ 
                                        $styl="display:none";
                                     $req="";
                                 } ?>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Vehicle</label>
                                        <span style="color: red;">*</span>
                                        <select id="cartype" class="form-control select2 " style="width: 100%;" name="car_categories" required>
                                            <option value=''>Select Vehicle</option>
                                            <option value='1' <?= isset($edit) && $edit['car_categories'] == '1' ? 'selected' : '' ?>>Bike</option>
                                            <option value='2'  <?= isset($edit) && $edit['car_categories'] == '2' ? 'selected' : '' ?>>Car</option>

                                        </select>


                                    </div>

                                    <div class="form-group">
                                        <label>BASE FARE </label>
                                        <span style="color: red;">*</span>
                                        <div class="input-group">
                                            <input type="number" class="form-control pull-right regcom" id="" placeholder="BASE FARE" name='base_fare' min="1" value="<?= isset($edit) && $edit['base_fare'] ? $edit['base_fare'] : '' ?>" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>MINIMUM FARE</label>
                                        <span style="color: red;">*</span>
                                        <div class="input-group">
                                            <input type="number" class="form-control pull-right regcom" id="" name='min_fare' min="1" value="<?= isset($edit) && $edit['min_fare'] ? $edit['min_fare'] : '' ?>" required>

                                        </div>
                                    </div>
                                    <div class="form-group add_user1" >
                                        <label>TAXES(%)</label>
                                        <span style="color: red;">*</span>
                                        <input type="number" class="form-control regcom sample" placeholder="TAXES" name='taxes' id="num" value="<?= isset($edit) && $edit['taxes'] ? $edit['taxes'] : '' ?>" min="0">
                                    </div>
                                    
                                    <div class="form-group add_user1">
                                        <label>Cancel Charges</label>
                                        <span style="color: red;">*</span>
                                        <input type="number" class="form-control regcom sample" placeholder="Cancel Charges" name='cancellation_charges' id="cancellation_charges" required min="0" step="10" value="<?= isset($edit) && $edit['cancellation_charges'] ? $edit['cancellation_charges'] : '' ?>">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group" >
                                        <label>Vehicle Model</label>
                                        <span style="color: red;">*</span>
                                        <select class="text-input form-control" name="cartype" id="selectmodel" <?= $req ?>>
                                            <option value="">Select Model</option>
                                            <?php
                                            $result = $this->db->query('SELECT * FROM `car_model` WHERE car_type_id =2')->result_array();
                                            if (!empty($result)) {
                                                foreach ($result as $val) {
                                            ?>
                                                    <option value="<?= $val['id'] ?>" <?= isset($edit) && $edit['cartype'] == $val['id'] ? 'selected' : '' ?>><?= $val['car_model'] ?></option>
                                            <?php
                                                }
                                            } ?>
                                        </select>
                                    </div>


                                    <div class="form-group add_user1">
                                        <label>RATE PER KM</label>
                                        <span style="color: red;">*</span>
                                        <input type="number" class="form-control regcom sample" placeholder="RATE PER KM" name='rate_per_km' required min="1" value="<?= isset($edit) && $edit['rate_per_km'] ? $edit['rate_per_km'] : '' ?>">
                                    </div>

                                    <div class="form-group add_user1">
                                        <label>RIDE TIME Amount (2/min)</label>
                                        <span style="color: red;">*</span>
                                        <input type="number" class="form-control regcom sample" placeholder="RIDE TIME (2/min)" name='ride_min_amo' required min="1" value="<?= isset($edit) && $edit['ride_min_amo'] ? $edit['ride_min_amo'] : '' ?>">
                                    </div>


                                    
                                    <div class="form-group add_user1">
                                        <label>Admin Commision(%)</label>
                                        <span style="color: red;">*</span>
                                        <input type="text" class="form-control regcom sample" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/^0[^.]/, '0');" placeholder="Admin Commission " name='admin_commission' id="admin_commission" required value="<?= isset($edit) && $edit['admin_commission'] ? $edit['admin_commission'] : '' ?>">
                                    </div>


                                </div>
                                <div class="col-6">
                                    <div class="form-group">

                                        <input type="submit" class="btn btn-primary" value="Submit" name="Save" id="useradd">
                                        <button type="reset" class="btn btn-primary">Reset</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- -->
            </div>
            <?php if (!isset($edit['id'])) : ?>
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive m-t-40">
                                <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Vehical Type </th>
                                            <th>Vehical Model </th>
                                            <th>Base Fare</th>
                                            <th>MINIMUM FARE</th>
                                            <th>RATE PER KM</th>
                                            <th>RIDE TIME Amount</th>
                                            <th>Taxes</th>
                                            <th>Cancel Charges</th>
                                            <th>Admin Commission</th>
                                            <th>Status</th>

                                        </tr>
                                    </thead>
                                    <?php $userdetails = array();
                                    $query1 = $this->db->query("SELECT *,schedules.id as cab_id ,car_model.car_model as car_name FROM schedules left join car_model on schedules.cartype=car_model.id");
                                    $userdetails  = $query1->result_array('driver_details');
                                    ?>
                                    <tbody>
                                        <?php $i = 1;
                                        if (isset($userdetails) && $userdetails != null) {

                                            foreach ($userdetails as $car_dtls) {

                                        ?>
                                                <tr class="odd gradeX">
                                                    <td class="center"> <?php echo $i; ?></td>

                                                    <?php

                                                    if ($car_dtls['car_categories'] == '1') { ?>

                                                        <td class="center">Bike</td>

                                                    <?php } else { ?>
                                                        <td class="center">Car</td>
                                                    <?php } ?>

                                                    <td class="center"> <?php echo $car_dtls['car_name']; ?></td>

                                                    <td class="center"> <?php echo $car_dtls['base_fare']; ?></td>

                                                    <td class="center"> <?php echo $car_dtls['min_fare']; ?></td>

                                                    <td class="center"> <?php echo $car_dtls['rate_per_km']; ?></td>
                                                    <td class="center"> <?php echo $car_dtls['ride_min_amo']; ?></td>
                                                    <td class="center"> <?php  echo $car_dtls['taxes']; 
                                                                                ?></td>
                                                    <td><?php echo $car_dtls['cancellation_charges']; ?></td>
                                                    <td><?php echo $car_dtls['admin_commission']; ?></td>

                                                    <td class="center">
                                                        <a href="<?php echo base_url('admin/schedule/' . $car_dtls['cab_id']); ?>">
                                                            <i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;
                                                        <?php if ($car_dtls['cab_id'] != 1) { ?>
                                                            <a href="<?php echo base_url('admin/delete_schedule/' . $car_dtls['cab_id']); ?>" title="<?php echo $car_dtls['cab_id']; ?>" class="delete" onclick="return confirm('Are you sure delete?')"><i class="fa fa-trash-o "></i></a>
                                                        <?php  } ?>
                                                    </td>
                                                </tr>
                                            <?php $i++;
                                            }
                                        } else { ?>
                                            <tr class="odd gradeX">
                                                <td class="center" colspan="6">No data available. </td>
                                            </tr>
                                        <?php      } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="<?php echo base_url(); ?>assets/js/validation.js"></script>

<script type="text/javascript">
    $(document).on('change', '#signup-username', function() {

        if ($(this).val() == 'Rate_Per_Hour') {
            $('.add_user').show();
        } else {
            $('.add_user').hide();
        }

        if ($(this).val() == 'Fixed_Rate') {

            $('.add_user1').hide();
        } else {
            $('.add_user1').show();
        }
    })
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $("#cartype").on('change', function() {

            var level = $(this).val();

            if (level == 2) {
                $('#divShow').show();
            }

            if (level) {
                $.ajax({
                    type: 'GET',
                    url: '<?php echo base_url(); ?>admin/getCategory/' + level,
                    success: function(data) {

                        var obj = JSON.parse(data);
                        if (obj.length > 0) {
                            $("#selectmodel option").remove();
                            $('#selectmodel').append("<option value='' >Select Model</option>");
                            for (var i = 0; i < obj.length; i++) {
                                $('#selectmodel').append("<option value='" + obj[i].id + "' >" + obj[i].car_model + "</option>");
                            }
                        } else {
                            $("#selectmodel option").remove()
                            $('#selectmodel').append("<option value=''>Not available</option>");
                        }
                    }
                });
            }
        });

    });
</script>
<script>
    $(document).on('input', "#num", function() {
        if ($(this).val().length > 2) {
            $(this).val($(this).val().slice(0, 2));
        }
    });
</script>
<?php include "includes/admin-footer.php";  ?>