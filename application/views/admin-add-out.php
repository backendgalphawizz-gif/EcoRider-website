<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url();?>assets/jquery-timepicker-min.js"></script>
<div class="page-wrapper">
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
   <div class="col-md-5 align-self-center">
      <h3 class="text-themecolor">Add Outstation Transfer</h3>
   </div>
   <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
         <li class="breadcrumb-item">ABD</li>
         <li class="breadcrumb-item active">Outstation Transfer</li>
      </ol>
   </div>
   <div class="">
      <button class="right-side-toggle waves-effect waves-light btn-inverse btn btn-circle btn-sm pull-right m-l-10"><i class="ti-settings text-white"></i></button>
   </div>
</div>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCUjrJRYQa8aOS2rq5bF251MVd0V31qub4&libraries=places&callback=initAutocomplete&sensor=false"async defer></script>
<?php
$query = $this->db->query(" SELECT * FROM `settings` order by id DESC ");
$row = $query->row('settings');
if($row->places =='google'){
?>
<script type="text/javascript">
   function initialize(id) {
   //alert(id);
   
   var cntry = document.getElementById('countryin').value;
   
   var options = {
   types: ['(cities)'],
   componentRestrictions: {country: cntry}
   };
   
   var input = document.getElementById(id);
   var autocomplete = new google.maps.places.Autocomplete(input, options);
   //var autocomplete1 = new google.maps.places.Autocomplete(input, options);
   
   }
	google.maps.event.addDomListener(window, 'load', initialize); 
</script>
 <?php  }else{   ?>
<script type="text/javascript">
   $(document).ready(function(){
	   $(".auto-place").autocomplete({
		   source:'<?php echo base_url();?>admin/auto_places',
		   minLength:1
	   });
   });
</script>
<?php  }   ?>
<input type='hidden' value='<?php echo $row->country;?>' id='countryin'>
           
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
         <div class="adminuser1"></div>
      </div>
      <!-- /.box-header -->
      <div class="col-md-12">
         <div class="card">
            <div class="card-body">
               <!-- -->
               <form role="form" method="post" id="user_reg">
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                                 <!--------------------------->
						 <input type="hidden" value="Outstation Transfer" name='purpose' >
						 <!---------------------------->
						 <label>User</label>
						 <select id="signup-username" class="form-control regcom select2"  style="width: 100%;" name="username">
							<option value=''>Select user</option>
							<?php
							   $query1 = $this->db->query("SELECT * FROM  userdetails");
										foreach($query1->result_array('userdetails') as $row1){
								?>
							<option value="<?php  echo $row1['username'];?>" ><?php  echo $row1['username']; ?></option>
							<?php
							   }
							   ?>
						 </select>
					  </div>
					  <div class="form-group">
						 <label>Type</label>
						 <select  class="form-control regcom select2"  style="width: 100%;" name='transfer'id='transfer'>
							<option value='oneway'>oneway trip</option>
							<option value='twoway'>twoway trip</option>
						 </select>
					  </div>
					  <div class="form-group" >
						 <label>To</label>
						 <input class="form-control regcom sample" placeholder="Destination" name='drop_area' id="autocomp" autocomplete="on" onClick="initialize(this.id);">
					  </div>
					  <div class="form-group">
						 <label>Pickup Date</label>
						 <div class="input-group">
							
							<input type="date" class="form-control pull-right regcom" id="datepickerp" min="<?php echo date("Y-m-d");?>" name='pickup_date'>
							<div class="input-group-append">
									<span class="input-group-text"><i class="icon-calender"></i></span>
								</div>
						</div>
						<label id="datepickerp-error" class="error" for="datepickerp"></label>
							
						 <!-- /.input group -->
					  </div>
					  <!-- /.form group -->
					  <div class="form-group" id='drop'>
						 <label>Return Date</label>
						 <div class="input-group">
							<input class="form-control regcom" id="datepickerp1"  type="date"  name='return_date' >
							<div class="input-group-append">
								<span class="input-group-text"><i class="icon-calender"></i></span>
							</div>
						</div>
						<label id="datepickerp1-error" class="error" for="datepickerp1"></label>
						
					  </div>
					  <div class="bootstrap-timepicker">
						 <div class="form-group">
							<label>Pickup Time</label>
							<div class="input-group">
							   <div class="time_div">
								  <input type="text" class="form-control timepicker regcom times" id="timepicker1" placeholder="Pickup Time" name="pickup_time">
							   </div>
							   <div class="input-group-append">
									<span class="input-group-text"><i class="icon-clock"></i></span>
								</div>
							</div>
							<label id="timepicker1-error" class="error" for="timepicker1"></label>
                              
							<!-- /.input group -->
						 </div>
						 <!-- /.form group -->
					  </div>
					  <div class="form-group">
						 <input type="submit" class="btn btn-primary" value="Submit"  name="Save" id="useradd">
						 <button type="reset" class="btn btn-primary">Reset </button>
					  </div>
                     </div>
                     <div class="col-md-6">
						 <div class="form-group ">
							<label>Select Car</label>
							<select id="car" class="form-control regcom select2"  style="width: 100%;" name="taxi_type">
							  <option value=''>Select Car</option>
							  <?php
								$query1 = $this->db->query("SELECT * FROM cabdetails LEFT JOIN car_categories ON cabdetails.cartype=car_categories.car_type WHERE transfertype='Outstation Transfer' group by cabdetails.cartype");
										 foreach($query1->result_array('cabdetails') as $row1){
									?>
							  <option value="<?php  echo $row1['cartype'];?>" ><?php  echo $row1['cartype']; ?></option>
							  <?php
								}
								?>
							</select>
						  </div>
						  <div class="form-group">
							<label>Area</label>
							<input class="form-control regcom sample" placeholder="Area" name="area" id="area1">
						  </div>
						  <div class="form-group">
							<label>Pickup Address</label>
							<input class="form-control regcom sample" placeholder="Address" name="pickup_address" id="aaddress">
						  </div>
						  <div class="form-group">
							<label>Assigned For</label>
							<select id="assigned" class="form-control regcom select2"  style="width: 100%;" name="assigned_for" >
							  <option value=''>Select Driver</option>
							  <?php  $query1 = $this->db->query("SELECT driver_details.* FROM driver_details where NOT EXISTS(select * from bookingdetails where driver_details.id=bookingdetails.assigned_for and bookingdetails.status='Processing') ");
								 foreach($query1->result_array('driver_details') as $row1){ ?>
							  <option value="<?php  echo $row1['id'];?>"><?php  echo $row1['name']; ?></option>
							  <?php } ?>
							</select>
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
<script src="<?php echo base_url();?>assets/js/validation.js"></script>
<script type="text/javascript">
$("#user_reg").validate({
	rules: {
		username: "required",
		pickup_area: "required",
		pickup_date: "required", 
		pickup_time: "required", 
		drop_area:"required", 
		taxi_type: "required", 
		area: "required", 
		landmark: "required", 
		pickup_address: "required", 
		assigned_for: "required",
	},submitHandler: function (form) {   
		var username = $('#signup-username').val();
		parea = $('#transfer').val();
		darea = $('#autocomp').val();
		pdate = $('#datepickerp').val();
		pdate1 = $('#datepickerp1').val();
		ptime = $('.times').val().match(/^([012]?\d):([0-6]?\d)\s*(a|p)m$/i);
		paddress = $('#aaddress').val();
		car = $('#car').val();
		driver = $('#assigned').val();
		if (!username) {

			$("#signup-username").addClass('error-admin');
			$("#signup-username").focus();
			return false;
		}
		if (username == "0") {

			alert("Please Select user");
			return false;
		}
		if (!parea) {

			$('#transfer').addClass('error-admin');
			$('#transfer').focus();
			return false;
		}
		if (!darea) {

			$("#autocomp").addClass('error-admin');
			$("#autocomp").focus();
			return false;
		}
		if (!pdate) {

			$("#datepickerp").addClass('error-admin');
			$("#datepickerp").focus();
			return false;
		}
		if (car == "0") {

			alert("Please Select car");
			return false;
		}


		if (!ptime) {

			$(".times").addClass('error-admin');
			$(".times").focus();
			return false;
		}

		if (!paddress) {
			$('#aaddress').addClass('error-admin');
			$("#aaddress").focus();
			return false;
		}
		if (driver == "0") {

			alert("Please Select driver");
			return false;
		}
		//var value =$("#user_reg").serialize() ;
		var drop_area = $("#autocomp").val();
		var transfer = $("#transfer").val();
		var username = $('#signup-username').val();
		var pickup_date = $("#datepickerp").val();
		var purpose = "Outstation Transfer";
		var taxi_type = $("#car").val();
		var area = $("#area1").val();
		var return_date = $("#datepickerp1").val();
		var pickup_address = $("#aaddress").val();
		var assigned_for = $("#assigned").val();
		var pickup_time = $(".times").val();
		$.ajax({
			url: '<?php echo base_url();?>admin/admin_book',
			method: 'post',
			data: {
				'username': username,
				'taxi_type': taxi_type,
				'purpose': purpose,
				'transfer': transfer,
				'assigned_for': assigned_for,
				'drop_area': drop_area,
				'pickup_date': pickup_date,
				'pickup_time': pickup_time,
				'area': area,
				'return_date': return_date,
				'taxi_type': taxi_type,
				'pickup_address': pickup_address
			},
			success: function (res) {
				$(".adminuser1").show();
				console.log(res);
				if (res == 1) {
					$(".adminuser1").html('<p class="error">Error!!!</p>');
					setTimeout(function () {
						$(".adminuser1").hide();
					}, 3000);
				} else {
					$(".adminuser1").html('<p class="success">Update Successfully...</p>');
					setTimeout(function () {
						$(".adminuser1").hide();
					}, 1500);
					$('#user_reg')[0].reset();
				}
			}
		});	
		return false;
	}
});
function Converttimeformat(time) {
	var hrs = Number(time.match(/^(\d+)/)[1]);
	var mnts = Number(time.match(/:(\d+)/)[1]);
	var format = time.substr(time.length - 2);;
	if (format == "pm" && hrs < 12) hrs = hrs + 12;
	if (format == "am" && hrs == 12) hrs = hrs - 12;
	var hours = hrs.toString();
	var minutes = mnts.toString();
	if (hrs < 10) hours = "0" + hours;
	if (mnts < 10) minutes = "0" + minutes;
	return hours;
}
$(document).ready(function () {
	$("#datepickerp").change(function () {
		var date = $(this).val();
		$.ajax({
			url: '<?php echo base_url();?>callmycab/timepickera',
			data: {
				'date': date
			},
			type: 'post',
			success: function (result) {
				$(".time_div").html(result);
			}
		});
	});
	
	var a = $('#transfer').val();
	$("#trans").val(a);
	if (a == 'oneway') {
		$("#drop").hide();
		$("#datepickerp1").attr("required",false);
	} else {
		$("#drop").show();
		$("#datepickerp1").attr("required",true);
	}
	$('#transfer').on('change', function () {
		var a = $(this).val();
		if (a == 'oneway') {
			$("#drop").hide();
			$("#datepickerp1").attr("required",false);
		} else {
			$("#drop").show();
			$("#datepickerp1").attr("required",true);
		}
	});
	$('.regcom').on('change', function () {
		var a = $(this).val();
		if (a != '') {
			$(this).removeClass('error-admin');
		} else {
			$(this).addClass('error-admin');
		}
	});
});
</script>
<?php  include"includes/admin-footer.php";  ?>