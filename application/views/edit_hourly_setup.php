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

                        <?php 
                          $id	 = $this->uri->segment(3);
                          $query = $this->db->query("SELECT * FROM  houly_setup WHERE  id ='$id'");

                          $row = $query->row('houly_setup'); 
                        ?>
                        <form method="post" action="<?php echo site_url('admin/update_hourly_setup'); ?>">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Vehicle</label>

                                        <select id="cartype" class="form-control select2 " style="width: 100%; " name="car_categories" >
                                            <option value=''>Select Vehicle</option>

                                            <option value='1' <?php if($row->car_categories==1) echo 'selected="selected"'; ?>>Bike</option>
                                            <option value='2' <?php if($row->car_categories==2) echo 'selected="selected"'; ?>>Car</option>

                                        </select>


                                    </div>

                                 
                              
                                    <input type="hidden" class="form-control pull-right regcom" id="" name='id' value="<?= $row->id ?>">



                                         <div class="form-group add_user1">
                                        <label>TAXES(%)</label>
                                        <input type="number" class="form-control regcom sample" placeholder="TAXES" name='taxes' id="num" value="<?= $row->taxes ?>">
                                    </div>

                                    <div class="form-group add_user1">
                                        <label>Admin Commission</label>
                                        <input type="number" class="form-control regcom sample" placeholder="Admin Commission" name='admin_commission' id="rate_per_km" value="<?= $row->admin_commission ?>" required>
                                    </div>

                                </div>


                                <div class="col-md-6">



                            <?php if(!empty($row->cartype))
                            { ?>
                                    <div class="form-group" >
                                        <label>Vehicle Model</label>


                                        <select class="text-input form-control" name="cartype" id="selectmodel"   >
                                            <option value=''>Select Model</option>
                                            <?php
                                            
                                     $result = $this->db->query('SELECT * FROM `car_model` WHERE car_type_id =2')->result_array();
                                     if(!empty( $result)){
                                         foreach($result as $val){
                                            ?>
                                     <option value="<?= $val['id'] ?>" <?php if($row->cartype==$val['id']) echo 'selected="selected"'; ?>><?= $val['car_model'] ?></option>

                                        <?php } }?>
                                        </select>
                                    </div>
                            <?php } ?>



                                    <div class="form-group">
                                        <label> Rate Per Minit</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control pull-right regcom" id="" name='rate_per_hour' value="<?= $row->rate_per_hour ?>">

                                        </div>

                                    </div>

                                    <div class="form-group add_user1">
                                        <label>Cancel Charges</label>
                                        <input type="number" class="form-control regcom sample" placeholder="Cancel Charges" name='cancellation_charges' id="cancellation_charges" value="<?= $row->cancellation_charges ?>" required min="0" step="10">
                                    </div>

                                    <div class="form-group add_user1">
                                        <label>Rate per KM</label>
                                        <input type="number" class="form-control regcom sample" placeholder="Rate per KM" name='rate_per_km' id="rate_per_km" value="<?= $row->rate_per_km ?>" required>
                                    </div>


                                    
                                    <!-- <div class="form-group add_user1">
                                        <label>RIDE TIME Amount (2/min)</label>
                                        <input type="number" class="form-control regcom sample" placeholder="RIDE TIME (2/min)" name='ride_min_amo' required>
                                    </div> -->
                               














                                </div>
                                <div class="col-lg-12 col-xl-12 col-md-12 col-sm-12">
                                        <button type="button" class="btn btn-success btn-xs btn-sm float-right add_ingrediants"><i class="fas fa-plus"></i> Add</button>
                                        <label for=""><strong>Rate Setup</strong></label>
                                        <table class="table table-stripped">
                                            <thead>
                                                <tr>
                                                    <th>Hour</th>
                                                    <th>Fixed Amount</th>
                                                    <th>Fixed Km</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                          <?php 
                                       
                                                
                                                  
                                          if(isset($row->hours_data) && !empty($row->hours_data)):?>
                                              <?php $ings = json_decode(str_replace('\\', '', $row->hours_data), true);foreach($ings as $hou): 
                                              
                                           
                                         
                                              ?>

                                        
                                                        <tr>    
                                                            <td>

                                                            <select id="cartype" class="form-control select2 " style="width: 100%;" name="hours[]" required>
                                                            <option value=''>Select Hours</option>

    
<option value='15' <?= (isset($hou['hours']) && $hou['hours'] == '15') ? 'selected' : "" ?>>15 Minute </option>
<option value='30' <?= (isset($hou['hours']) && $hou['hours'] == '30') ? 'selected' : "" ?> >30 Minute </option>
<option value='45' <?= (isset($hou['hours']) && $hou['hours'] == '45') ? 'selected' : "" ?>>45 Minute</option>
<option value='60' <?= (isset($hou['hours']) && $hou['hours'] == '60') ? 'selected' : "" ?>>1 Hour</option>
<option value='75'<?= (isset($hou['hours']) && $hou['hours'] == '75') ? 'selected' : "" ?>>1:15 Minute</option>
<option value='90'<?= (isset($hou['hours']) && $hou['hours'] == '90') ? 'selected' : "" ?>>1:30 Minute</option>
<option value='105'<?= (isset($hou['hours']) && $hou['hours'] == '105') ? 'selected' : "" ?>>1:45 Minute</option>
<option value='120'<?= (isset($hou['hours']) && $hou['hours'] == '135') ? 'selected' : "" ?>>2 Hour</option>
<option value='135'<?= (isset($hou['hours']) && $hou['hours'] == '150') ? 'selected' : "" ?>>2:15 Minute</option>
<option value='150'<?= (isset($hou['hours']) && $hou['hours'] == '175') ? 'selected' : "" ?>>2:30 Minute</option>
<option value='175 <?= (isset($hou['hours']) && $hou['hours'] == '200') ? 'selected' : "" ?>'>02:45 Minute</option>
<option value='200'<?= (isset($hou['hours']) && $hou['hours'] == '215') ? 'selected' : "" ?>>3 Hour</option>
<option value='215'<?= (isset($hou['hours']) && $hou['hours'] == '230') ? 'selected' : "" ?>>3:15 Minute</option>
<option value='230 '<?= (isset($hou['hours']) && $hou['hours'] == '245') ? 'selected' : "" ?>>3:30 Minute</option>
<option value='245 '<?= (isset($hou['hours']) && $hou['hours'] == '260') ? 'selected' : "" ?>>3:45 Minute</option>
<option value='260'<?= (isset($hou['hours']) && $hou['hours'] == '275') ? 'selected' : "" ?>>4 Hour</option>
<option value='275'<?= (isset($hou['hours']) && $hou['hours'] == '290') ? 'selected' : "" ?>>4:15 Minute</option>
<option value='290'<?= (isset($hou['hours']) && $hou['hours'] == '305') ? 'selected' : "" ?>>4:30 Minute</option>
<option value='305'<?= (isset($hou['hours']) && $hou['hours'] == '320') ? 'selected' : "" ?>>4:45 Minute</option>
<option value='320'<?= (isset($hou['hours']) && $hou['hours'] == '335') ? 'selected' : "" ?>>5 Hour</option>
<option value='335'<?= (isset($hou['hours']) && $hou['hours'] == '350') ? 'selected' : "" ?>>5:15 Minute</option>
<option value='350'<?= (isset($hou['hours']) && $hou['hours'] == '365') ? 'selected' : "" ?>>5:30 Minute</option>
<option value='365'<?= (isset($hou['hours']) && $hou['hours'] == '380') ? 'selected' : "" ?>>5:45 Minute</option>
<option value='380'<?= (isset($hou['hours']) && $hou['hours'] == '380') ? 'selected' : "" ?>>6 Hour</option>


<option value='395' <?= (isset($hou['hours']) && $hou['hours'] == '395') ? 'selected' : "" ?>>6:15 Minute </option>
<option value='410' <?= (isset($hou['hours']) && $hou['hours'] == '410') ? 'selected' : "" ?> >6:30 Minute </option>
<option value='425' <?= (isset($hou['hours']) && $hou['hours'] == '425') ? 'selected' : "" ?>>6:45 Minute</option>
<option value='440' <?= (isset($hou['hours']) && $hou['hours'] == '440') ? 'selected' : "" ?>>7 Hour</option>
<option value='455'<?= (isset($hou['hours']) && $hou['hours'] == '455') ? 'selected' : "" ?>>7:15 Minute</option>
<option value='470'<?= (isset($hou['hours']) && $hou['hours'] == '470') ? 'selected' : "" ?>>7:30 Minute</option>
<option value='485'<?= (isset($hou['hours']) && $hou['hours'] == '485') ? 'selected' : "" ?>>7:45 Minute</option>
<option value='500'<?= (isset($hou['hours']) && $hou['hours'] == '500') ? 'selected' : "" ?>>8 Hour</option>
<option value='515'<?= (isset($hou['hours']) && $hou['hours'] == '515') ? 'selected' : "" ?>>8:15 Minute</option>
<option value='530'<?= (isset($hou['hours']) && $hou['hours'] == '530') ? 'selected' : "" ?>>8:30 Minute</option>
<option value='545 <?= (isset($hou['hours']) && $hou['hours'] == '545') ? 'selected' : "" ?>'>8:45 Minute</option>
<option value='590'<?= (isset($hou['hours']) && $hou['hours'] == '590') ? 'selected' : "" ?>>9 Hour</option>
<option value='605'<?= (isset($hou['hours']) && $hou['hours'] == '605') ? 'selected' : "" ?>>9:15 Minute</option>
<option value='620 '<?= (isset($hou['hours']) && $hou['hours'] == '620') ? 'selected' : "" ?>>9:30 Minute</option>
<option value='635 '<?= (isset($hou['hours']) && $hou['hours'] == '635') ? 'selected' : "" ?>>9:45 Minute</option>
<option value='650'<?= (isset($hou['hours']) && $hou['hours'] == '650') ? 'selected' : "" ?>>10 Hour</option>
<option value='665'<?= (isset($hou['hours']) && $hou['hours'] == '665') ? 'selected' : "" ?>>10:15 Minute</option>
<option value='680'<?= (isset($hou['hours']) && $hou['hours'] == '680') ? 'selected' : "" ?>>10:30 Minute</option>
<option value='695'<?= (isset($hou['hours']) && $hou['hours'] == '695') ? 'selected' : "" ?>>10:45 Minute</option>
<option value='710'<?= (isset($hou['hours']) && $hou['hours'] == '710') ? 'selected' : "" ?>>11 Hour</option>
<option value='725'<?= (isset($hou['hours']) && $hou['hours'] == '725') ? 'selected' : "" ?>>11:15 Minute</option>
<option value='740'<?= (isset($hou['hours']) && $hou['hours'] == '740') ? 'selected' : "" ?>>11:30 Minute</option>
<option value='755'<?= (isset($hou['hours']) && $hou['hours'] == '755') ? 'selected' : "" ?>>11:45 Minute</option>
<option value='770'<?= (isset($hou['hours']) && $hou['hours'] == '770') ? 'selected' : "" ?>>12 Hour</option>



<option value='785' <?= (isset($hou['hours']) && $hou['hours'] == '785') ? 'selected' : "" ?>>12:15 Minute </option>
<option value='800' <?= (isset($hou['hours']) && $hou['hours'] == '800') ? 'selected' : "" ?> >12:30 Minute </option>
<option value='815' <?= (isset($hou['hours']) && $hou['hours'] == '815') ? 'selected' : "" ?>>12:45 Minute</option>
<option value='830' <?= (isset($hou['hours']) && $hou['hours'] == '830') ? 'selected' : "" ?>>13 Hour</option>
<option value='845'<?= (isset($hou['hours']) && $hou['hours'] == '845') ? 'selected' : "" ?>>13:15 Minute</option>
<option value='860'<?= (isset($hou['hours']) && $hou['hours'] == '860') ? 'selected' : "" ?>>13:30 Minute</option>
<option value='875'<?= (isset($hou['hours']) && $hou['hours'] == '875') ? 'selected' : "" ?>>13:45 Minute</option>
<option value='890'<?= (isset($hou['hours']) && $hou['hours'] == '890') ? 'selected' : "" ?>>14 Hour</option>
<option value='905'<?= (isset($hou['hours']) && $hou['hours'] == '905') ? 'selected' : "" ?>>14:15 Minute</option>
<option value='920'<?= (isset($hou['hours']) && $hou['hours'] == '920') ? 'selected' : "" ?>>14:30 Minute</option>
<option value='935 <?= (isset($hou['hours']) && $hou['hours'] == '935') ? 'selected' : "" ?>'>14:45 Minute</option>
<option value='950'<?= (isset($hou['hours']) && $hou['hours'] == '950') ? 'selected' : "" ?>>15 Hour</option>
<option value='965'<?= (isset($hou['hours']) && $hou['hours'] == '965') ? 'selected' : "" ?>>15:15 Minute</option>
<option value='980 '<?= (isset($hou['hours']) && $hou['hours'] == '980') ? 'selected' : "" ?>>15:30 Minute</option>
<option value='995 '<?= (isset($hou['hours']) && $hou['hours'] == '995') ? 'selected' : "" ?>>15:45 Minute</option>
<option value='1015'<?= (isset($hou['hours']) && $hou['hours'] == '1015') ? 'selected' : "" ?>>16 Hour</option>
<option value='1020'<?= (isset($hou['hours']) && $hou['hours'] == '1020') ? 'selected' : "" ?>>16:15 Minute</option>
<option value='1035'<?= (isset($hou['hours']) && $hou['hours'] == '1035') ? 'selected' : "" ?>>16:30 Minute</option>
<option value='1050'<?= (isset($hou['hours']) && $hou['hours'] == '1050') ? 'selected' : "" ?>>16:45 Minute</option>
<option value='1075'<?= (isset($hou['hours']) && $hou['hours'] == '1075') ? 'selected' : "" ?>>17 Hour</option>
<option value='1090'<?= (isset($hou['hours']) && $hou['hours'] == '1090') ? 'selected' : "" ?>>17:15 Minute</option>
<option value='1115'<?= (isset($hou['hours']) && $hou['hours'] == '1115') ? 'selected' : "" ?>>17:30 Minute</option>
<option value='1130'<?= (isset($hou['hours']) && $hou['hours'] == '1130') ? 'selected' : "" ?>>17:45 Minute</option>
<option value='1145'<?= (isset($hou['hours']) && $hou['hours'] == '1145') ? 'selected' : "" ?>>18 Hour</option>


  
<option value='1160' <?= (isset($hou['hours']) && $hou['hours'] == '1160') ? 'selected' : "" ?>>18:15 Minute </option>
<option value='1175' <?= (isset($hou['hours']) && $hou['hours'] == '1175') ? 'selected' : "" ?> >18:30 Minute </option>
<option value='1190' <?= (isset($hou['hours']) && $hou['hours'] == '1190') ? 'selected' : "" ?>>18:45 Minute</option>
<option value='1210' <?= (isset($hou['hours']) && $hou['hours'] == '1210') ? 'selected' : "" ?>>19 Hour</option>
<option value='1225'<?= (isset($hou['hours']) && $hou['hours'] == '1225') ? 'selected' : "" ?>>19:15 Minute</option>
<option value='1240'<?= (isset($hou['hours']) && $hou['hours'] == '1240') ? 'selected' : "" ?>>19:30 Minute</option>
<option value='1255'<?= (isset($hou['hours']) && $hou['hours'] == '1255') ? 'selected' : "" ?>>19:45 Minute</option>
<option value='1270'<?= (isset($hou['hours']) && $hou['hours'] == '1270') ? 'selected' : "" ?>>20 Hour</option>
<option value='1285'<?= (isset($hou['hours']) && $hou['hours'] == '1285') ? 'selected' : "" ?>>20:15 Minute</option>
<option value='1300'<?= (isset($hou['hours']) && $hou['hours'] == '1300') ? 'selected' : "" ?>>20:30 Minute</option>
<option value='1315 <?= (isset($hou['hours']) && $hou['hours'] == '1315') ? 'selected' : "" ?>'>20:45 Minute</option>
<option value='1330'<?= (isset($hou['hours']) && $hou['hours'] == '1330') ? 'selected' : "" ?>>21 Hour</option>
<option value='1345'<?= (isset($hou['hours']) && $hou['hours'] == '1345') ? 'selected' : "" ?>>21:15 Minute</option>
<option value='1360 '<?= (isset($hou['hours']) && $hou['hours'] == '1360') ? 'selected' : "" ?>>21:30 Minute</option>
<option value='1375 '<?= (isset($hou['hours']) && $hou['hours'] == '1375') ? 'selected' : "" ?>>21:45 Minute</option>
<option value='1390'<?= (isset($hou['hours']) && $hou['hours'] == '1390') ? 'selected' : "" ?>>22 Hour</option>
<option value='1405'<?= (isset($hou['hours']) && $hou['hours'] == '1405') ? 'selected' : "" ?>>22:15 Minute</option>
<option value='1420'<?= (isset($hou['hours']) && $hou['hours'] == '1420') ? 'selected' : "" ?>>22:30 Minute</option>
<option value='1435'<?= (isset($hou['hours']) && $hou['hours'] == '1435') ? 'selected' : "" ?>>22:45 Minute</option>
<option value='1450'<?= (isset($hou['hours']) && $hou['hours'] == '1450') ? 'selected' : "" ?>>23 Hour</option>
<option value='1475'<?= (isset($hou['hours']) && $hou['hours'] == '1475') ? 'selected' : "" ?>>23:15 Minute</option>
<option value='1490'<?= (isset($hou['hours']) && $hou['hours'] == '1490') ? 'selected' : "" ?>>23:30 Minute</option>
<option value='1505'<?= (isset($hou['hours']) && $hou['hours'] == '1505') ? 'selected' : "" ?>>23:45 Minute</option>
<option value='1520'<?= (isset($hou['hours']) && $hou['hours'] == '1520') ? 'selected' : "" ?>>24 Hour</option>






                                        </select>

                        
                                                            </td>

                                             
                                                        <td><input name="fixed_amount[]" class="form-control" placeholder="Amount" value="<?= $hou['fixed_amount'] ?>" /></td>
                                                        <td><input name="fixed_km[]" class="form-control" placeholder="KM" value="<?= $hou['fixed_km']?>"/></td>
                                                     
                                                      
                                                    </td>
                                                        <td><button type="button" class="btn btn-danger btn-xs remove-me"><i class="fa fa-trash"></i></button></td>
                                                        </tr> 
                                                        <?php endforeach; ?>
                                                <?php endif; ?> 
                                           
                                            </tbody>
                                        </table>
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

<script>

	$(document).on('click', '.add_ingrediants', function() {
		let html = "";
		html += '<tr>';
		html += `<td>    <select id="cartype" class="form-control select2 " style="width: 100%;" name="hours[]" required>
                                                                <option value=''>Select Hours</option>
                                                                <option value='15' >15 Minute </option>
                                                                <option value='30'>30 Minute </option>
                                                                <option value='45'>45 Minute</option>
                                                                <option value='60'>1 Hour</option>
                                                                <option value='75'>1:15 Minute</option>
                                                                <option value='90'>1:30 Minute</option>
                                                                <option value='105'>1:45 Minute</option>
                                                                <option value='120'>2 Hour</option>
                                                                <option value='135'>2:15 Minute</option>
                                                                <option value='150'>2:30 Minute</option>
                                                                <option value='175 '>02:45 Minute</option>
                                                                <option value='200'>3 Hour</option>
                                                                <option value='215'>3:15 Minute</option>
                                                                <option value='230 '>3:30 Minute</option>
                                                                <option value='245 '>3:45 Minute</option>
                                                                <option value='260'>4 Hour</option>
                                                                <option value='275'>4:15 Minute</option>
                                                                <option value='290'>4:30 Minute</option>
                                                                <option value='305'>4:45 Minute</option>
                                                                <option value='320'>5 Hour</option>
                                                                <option value='335'>5:15 Minute</option>
                                                                <option value='350'>5:30 Minute</option>
                                                                <option value='365'>5:45 Minute</option>
                                                                <option value='380'>6 Hour</option>
                                                                <option value='395'>6:15 Minute</option>
                                                                <option value='410'>6:30 Minute</option>
                                                                <option value='425'>6:45 Minute</option>
                                                                <option value='440'>7 Hour</option>
                                                                <option value='455'>7:15 Minute</option>
                                                                <option value='470'>7:30 Minute</option>
                                                                <option value='485'>7:45 Minute</option>
                                                                <option value='500'>8 Hour</option>
                                                                <option value='515'>8:15 Minute</option>
                                                                <option value='530'>8:30 Minute</option>
                                                                <option value='545 '>8:45 Minute</option>
                                                                <option value='560'>9 Hour</option>
                                                                <option value='575'>9:15 Minute</option>
                                                                <option value='590'>9:30 Minute</option>
                                                                <option value='605'>9:45 Minute</option>
                                                                <option value='620'>10 Hour</option>
                                                                <option value='635'>10:15 Minute</option>
                                                                <option value='650'>10:30 Minute</option>
                                                                <option value='665'>10:45 Minute</option>
                                                                <option value='780'>11 Hour</option>
                                                                <option value='795'>11:15 Minute</option>
                                                                <option value='810'>11:30 Minute</option>
                                                                <option value='825'>11:45 Minute</option>
                                                                <option value='840'>12 Hour</option>
                                                                <option value='855'>12:15 Minute</option>
                                                                <option value='870'>12:30 Minute</option>
                                                                <option value='885'>12:45 Minute</option>
                                                                <option value='900'>13 Hour</option>
                                                                <option value='915'>13:15 Minute</option>
                                                                <option value='930 '>13:30 Minute</option>
                                                                <option value='945 '>13:45 Minute</option>
                                                                <option value='1000'>14 Hour</option>
                                                                <option value='1015 '>14:15 Minute</option>
                                                                <option value='1030 '>14:30 Minute</option>
                                                                <option value='1045 '>14:45 Minute</option>
                                                                <option value='1060'>15 Hour</option>
                                                                <option value='1075 '>15:15 Minute</option>
                                                                <option value='1090 '>15:30 Minute</option>
                                                                <option value='1105'>15:45 Minute</option>
                                                                <option value='1120'>16 Hour</option>
                                                                <option value='1135'>16:15 Minute</option>
                                                                <option value='1150'>16:30 Minute</option>
                                                                <option value='1165'>16:45 Minute</option>
                                                                <option value='1180'>17 Hour</option>
                                                                <option value='1195'>17:15 Minute</option>
                                                                <option value='1210'>17:30 Minute</option>
                                                                <option value='1225'>17:45 Minute</option>
                                                                <option value='1230'>18 Hour</option>
                                                                <option value='1215 '>18:15 Minute</option>
                                                                <option value='1230 '>18:30 Minute</option>
                                                                <option value='1245 '>18:45 Minute</option>
                                                                <option value='1260'>19 Hour</option>
                                                                <option value='1275 '>19:15 Minute</option>
                                                                <option value='1290 '>19:30 Minute</option>
                                                                <option value='1305 '>19:45 Minute</option>
                                                                <option value='1420'>20 Hour</option>
                                                                <option value='1435 '>20:15 Minute</option>
                                                                <option value='1450 '>20:30 Minute</option>
                                                                <option value='1465 '>20:45 Minute</option>
                                                                <option value='1480'>21 Hour</option>
                                                                <option value='1495 '>21:15 Minute</option>
                                                                <option value='1510'>21:30 Minute</option>
                                                                <option value='1525'>21:45 Minute</option>
                                                                <option value='1540'>22 Hour</option>
                                                                <option value='1555'>22:15 Minute</option>
                                                                <option value='1570'>22:30 Minute</option>
                                                                <option value='1595'>22:45 Minute</option>
                                                                <option value='1610'>23 Hour</option>
                                                                <option value='1625'>23:15 Minute</option>
                                                                <option value='1640'>23:30 Minute</option>
                                                                <option value='1655'>23:45 Minute</option>
                                                                <option value='1670'>24 Hour</option>
                                                            </select></td>`;
		html += '<td><input name="fixed_amount[]" class="form-control" placeholder="Amount"/></td>';
		html += `<td><input name="fixed_km[]" class="form-control" placeholder="KM"/></td>`;
		html += '<td><button type="button" class="btn btn-danger btn-xs remove-me"><i class="fa fa-trash"></i></button></td>';
		html += '</tr>';
		$('table').find('tbody').append(html);
	})

	$(document).on('click','.remove-me', function(){
		$(this).parent().parent().remove();
	})

	$("#reportInvoice").dataTable({
		processing: true,
		serverSide: true,
		ajax: '<?= base_url('admin/Invoice/get_sales_list') ?>',
		columns: [
			{ data: 'id' },
            { data: 'name' },
            { data: 'mobile' },
            { data: 'address' },
            { data: 'final_total' },
			{data: 'date_added'},
            { data: 'operate' },
		],
		dom: 'Bfrtip',
        buttons: [
            'csv', 'excel', 'pdf'
        ]
	});
	$('table').tableExport({type:'pdf',
		jspdf: {
			orientation: 'p',
			margins: {
				left:20,
				top:10
			},
			autotable: false
		}
	});
</script>
<?php include "includes/admin-footer.php";  ?>