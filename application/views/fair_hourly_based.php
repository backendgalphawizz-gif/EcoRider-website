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
   <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAzWKOX71IubaSG0BhDPsPermCzIuZaOHs&libraries=places&callback=initAutocomplete&sensor=false" async defer></script>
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
         </div>
         <!-- /.box-header -->
         <div class="col-md-12">
            <div class="card">
               <div class="card-body">
                  <!-- -->
                  <form method="post" action="<?php echo site_url('admin/add_hour_setup'); ?>">
                     <div class="row">
                        <div class="col-md-6">
                           <div class="form-group">
                              <label>Vehicle</label>
                              <span style="color: red;">*</span>
                              <select id="cartype" class="form-control select2 " style="width: 100%;" name="car_categories" required>
                                 <option value=''>Select Vehicle</option>
                                 <!-- <option value='1'>Bike</option> -->
                                 <option value='2'>Car</option>
                              </select>
                           </div>
                          
                           
                           <div class="form-group add_user1">
                              <label>TAXES(%)</label>
                              <input type="number" class="form-control regcom sample" placeholder="TAXES" name='taxes' id="num" required>
                           </div>
                           <div class="form-group add_user1">
                              <label>Rate per KM</label>
                              <span style="color: red;">*</span>
                              <input type="number" class="form-control regcom sample" placeholder="Rate per KM" name='rate_per_km' id="rate_per_km" required>
                           </div>

                                      
                           <div class="form-group add_user1">
                              <label>Taxes</label>
                              <span style="color: red;">*</span>
                              <input type="text" class="form-control regcom sample" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/^0[^.]/, '0');" placeholder="Admin Commission " name='admin_commission' id="admin_commission" required value="<?= isset($edit) && $edit['admin_commission'] ? $edit['admin_commission'] : '' ?>">
                                             </div> 
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <label>Vehicle Model</label>
                              <span style="color: red;"></span>
                              <select class="text-input form-control" name="cartype" id="selectmodel" >
                                 <option value="">Select Model</option>
                                 <?php
                                    $result = $this->db->query('SELECT * FROM `car_model` WHERE car_type_id =2')->result_array();
                                    if (!empty($result)) {
                                        foreach ($result as $val) {
                                    ?>
                                 <option value="<?= $val['id'] ?>"><?= $val['car_model'] ?></option>
                                 <?php }
                                    } ?>
                              </select>
                           </div>
                           <div class="form-group">
                              <label> Rate Per Minute</label>
                              <span style="color: red;">*</span>
                              <div class="input-group">
                                 <input type="number" class="form-control pull-right regcom" id="" name='rate_per_hour' min="1" required>
                              </div>
                           </div>
                                    
                
                           <div class="form-group add_user1">
                              <label>Cancel Charges</label>
                              <span style="color: red;">*</span>
                              <input type="number" class="form-control regcom sample" placeholder="Cancel Charges" name='cancellation_charges' id="cancellation_charges" required >
                           </div>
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
                                          
                                                        <tr>
                                                            <td>
                                                            <select id="cartype" class="form-control select2 " style="width: 100%;" name="hours[]" required>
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
                                                            </select>
                                                            </td>
                                                        <td><input name="fixed_amount[]" class="form-control" placeholder="Amount" /></td>
                                                        <td><input name="fixed_km[]" class="form-control" placeholder="KM" /></td>
                                                     
                                                      
                                                    </td>
                                                        <td><button type="button" class="btn btn-danger btn-xs remove-me"><i class="fa fa-trash"></i></button></td>
                                                        </tr>  
                                           
                                            </tbody>
                                        </table>
                        </div>
                    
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
                        <th>Hourly Details</th>
                 
                        <th>RATE PER Hour</th>
                        <th>Taxes</th>
                        <th>Cancel Charges</th>
                        <th>Admin Commission</th>
                        <th>Rate per KM</th>
                        <th>Action</th>
                     </tr>
                  </thead>
                  <?php $userdetails = array();
                     $query1 = $this->db->query("SELECT *,houly_setup.id as cab_id ,houly_setup.taxes as tax_amount,car_model.car_model as car_name FROM houly_setup left join car_model on houly_setup.cartype=car_model.id");
                     $userdetails  = $query1->result_array('driver_details');
                     ?>
                  <tbody>
                     <?php $i = 1;
                        if (isset($userdetails) && $userdetails != null) {
                        
                            foreach ($userdetails as $car_dtls) {

                   
                            $ings = json_decode(str_replace('\\', '', $car_dtls['hours_data']), true);
                              
                        
                                              
                                           
                        
                        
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
                        <td class="center"> <?php foreach($ings as $hou){
                           
                           ?>
                           Hour/Minute :-<?php echo $hou['hours']?><br>
                           Fixed Amount:-<?php echo $hou['fixed_amount']?><br>
                           Fixed Km :-<?php echo $hou['fixed_km']?><br>
                         
                        <?php } ?>
                        </td>
                    
                        <td class="center"> <?php echo $car_dtls['rate_per_hour']; ?></td>
                        <td class="center"> <?php echo $car_dtls['tax_amount']; ?></td>
                        <td class="center"> <?php echo $car_dtls['cancellation_charges']; ?></td>
                        <td class="center"> <?php echo $car_dtls['admin_commission']; ?></td>
                        <td class="center"> <?php echo $car_dtls['rate_per_km']; ?></td>

                        <?php
                           if ($car_dtls['car_categories'] == '1') { ?>
                           
                           <td class="center"><a href="<?php echo base_url(); ?>admin/edit_hourly_setup/<?php echo $car_dtls['cab_id']; ?>">
                           <i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;
                         
                        </td>
                           <?php } else{?>
                        <td class="center"><a href="<?php echo base_url(); ?>admin/edit_hourly_setup/<?php echo $car_dtls['cab_id']; ?>">
                           <i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;
                           <a href="<?php echo base_url(); ?>admin/delete_hourly/<?php echo $car_dtls['cab_id']; ?>" title="Delete" class="delete" onclick="return confirm('Are you sure delete?')">
                           <i class="fa fa-trash-o "></i></a>
                        </td>
                        <?php } ?>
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
   $('.extra-fields-customer').click(function() {
   $('.customer_records').clone().appendTo('.customer_records_dynamic');
   $('.customer_records_dynamic .customer_records').addClass('single remove');
   $('.single .extra-fields-customer').remove();
   $('.single').append('<a href="#" class="remove-field btn-remove-customer">Remove Fields</a>');
   $('.customer_records_dynamic > .single').attr("class", "remove");
   
   $('.customer_records_dynamic input').each(function() {
   var count = 0;
   var fieldname = $(this).attr("name");
   $(this).attr('name', fieldname + count);
   count++;
   });
   
   });
   
   $(document).on('click', '.remove-field', function(e) {
   $(this).parent('.remove').remove();
   e.preventDefault();
   });
   $(document).on('input', "#num", function() {
   
       if ($(this).val().length > 2) {
           $(this).val($(this).val().slice(0, 2));
       }
   });
   
   $('#datetimepicker1').datetimepicker({
   datepicker:false,
   format:'H:i',
   step:5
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