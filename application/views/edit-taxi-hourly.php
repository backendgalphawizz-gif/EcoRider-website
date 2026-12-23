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
            <h3 class="text-themecolor">Hourly Based</h3>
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
                        <!-- -->
                        <form method="post" action="<?php echo site_url('admin/add_hour_setup'); ?>">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Vehicle</label>

                                        <select id="cartype" class="form-control select2 " style="width: 100%;" name="car_categories" required>
                                            <option value=''>Select Vehicle</option>

                                            <option value='1'>Bike</option>
                                            <option value='2'>Car</option>

                                        </select>


                                    </div>

                                    <div class="form-group">
                                        <label>Hourly</label>

                                        <select id="cartype" class="form-control select2 " style="width: 100%;" name="hours" required>
                                            <option value=''>Select Hours</option>

                                            <option value='1'>1 Hour</option>
                                            <option value='2'>2 Hour</option>
                                            <option value='3'>3 Hour</option>
                                            <option value='4'>4 Hour</option>
                                            <option value='5'>5 Hour</option>
                                            <option value='6'>6 Hour</option>
                                            <option value='7'>7 Hour</option>
                                            <option value='8'>8 Hour</option>
                                            <option value='9'>9 Hour</option>
                                            <option value='10'>10 Hour</option>
                                            <option value='11'>11 Hour</option>
                                            <option value='12'>12 Hour</option>
                                            <option value='13'>13 Hour</option>
                                            <option value='14'>14 Hour</option>
                                            <option value='15'>15 Hour</option>
                                            <option value='16'>16 Hour</option>
                                            <option value='17'>17 Hour</option>
                                            <option value='18'>18 Hour</option>
                                            <option value='19'>19 Hour</option>
                                            <option value='20'>20 Hour</option>
                                            <option value='21'>21 Hour</option>
                                            <option value='22'>22 Hour</option>
                                            <option value='23'>23 Hour</option>
                                            <option value='24'>24 Hour</option>

                                        </select>


                                    </div>



                                    



                                    <!-- <div class="form-group ">
                                        <label>BASE FARE </label>
                                        <div class="input-group">
                                            <input type="number" class="form-control pull-right regcom" id="" placeholder="BASE FARE" name='base_fare'>

                                        </div>

                                    </div>
 -->

                                    <div class="form-group">
                                        <label>Fixed Rate</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control pull-right regcom" id="" name='fixed_rate'>

                                        </div>

                                    </div>



                                         <!-- <div class="form-group add_user1">
                                        <label>TAXES(%)</label>
                                        <input type="number" class="form-control regcom sample" placeholder="TAXES" name='taxes' id="num" required>
                                    </div> -->

                                </div>


                                <div class="col-md-6">




                                    <div class="form-group"  >
                                        <label>Vehicle Model</label>


                                        <select class="text-input form-control" name="cartype" id="selectmodel"  required>
                                            <option value="">Select Model</option>
                                            <?php
                                            
                                     $result = $this->db->query('SELECT * FROM `car_model` WHERE car_type_id =2')->result_array();
                                     if(!empty( $result)){
                                         foreach($result as $val){
                                            ?>
                                     <option value="<?= $val['id'] ?>"><?= $val['car_model'] ?></option>

                                        <?php } }?>
                                        </select>
                                    </div>




                                    <div class="form-group">
                                        <label> Rate Per Hour</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control pull-right regcom" id="" name='rate_per_hour'>

                                        </div>

                                    </div>


                                    <!-- <div class="form-group add_user1">
                                        <label>RIDE TIME Amount (2/min)</label>
                                        <input type="number" class="form-control regcom sample" placeholder="RIDE TIME (2/min)" name='ride_min_amo' required>
                                    </div> -->
                               














                                </div>
                                <div class="col-6">
                                <div class="form-group">

                                    <input type="submit" class="btn btn-primary" value="Submit" name="Save" id="useradd">
                                    <button type="reset" class="btn btn-primary">Reset</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
                <!-- -->
            </div>
        </div>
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

                 if(level==2){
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
    $(document).on('input', "#num", function () {
        
     if ($(this).val().length > 2) {
         $(this).val($(this).val().slice(0, 2));
     }
});
</script>
<?php include "includes/admin-footer.php";  ?>