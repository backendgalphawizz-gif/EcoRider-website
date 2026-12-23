<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url(); ?>assets/jquery-timepicker-min.js"></script>
<div class="page-wrapper">
	<!-- ============================================================== -->
	<!-- Bread crumb and right sidebar toggle -->
	<!-- ============================================================== -->
	<div class="row page-titles">
		<div class="col-md-5 align-self-center">
			<h3 class="text-themecolor">Add Driver Details</h3>
		</div>
		<div class="col-md-7 align-self-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
				<li class="breadcrumb-item">DM</li>
				<li class="breadcrumb-item active">Add New</li>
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
	<div class="container-fluid customFormContainer">
		<!-- ============================================================== -->
		<!-- Start Page Content -->
		<!-- ============================================================== -->
		<div class="row">
			<div class="box-header with-border">
				<h3 class="box-title"></h3>
				<div class="taxi"></div>
			</div>
			<!-- /.box-header -->
			<div class="col-md-12">
				<div class="card">
					<div class="card-body">
						<?php if ($this->session->flashdata('message_name')) { ?>
							<div class="alert alert-danger" id="selector">
								<strong>Danger!</strong><?= $this->session->flashdata('message_name');
														?>
							</div>
						<?php } ?>
						<!-- -->
						<form role="form" method="post" id="taxi_reg" name="taxi_reg" action="<?php echo base_url(); ?>admin/insert_driver" enctype="multipart/form-data">
							<div class="row">


								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Enter Phone Number</label>
										<span style="color: red;">*</span>

										<div class="input-group">
											<div class="input-group-append">
												<span class="input-group-text"><i class="ti-mobile"></i></span>
											</div>
											<input type="text" class="form-control regcom samples" name="phone" maxlength="10" pattern="\d{10}" onkeypress='return event.charCode >= 48 && event.charCode <= 57' title="Please enter exactly 10 digits" required />
										</div>
										<label id="phone-error" class="error" for="phone"></label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Full Name</label>
										<span style="color: red;">*</span>
										<input id="user_name" name="user_name" type="text" class="form-control regcom samples" required>
										<input id="user_name" name="reject" type="hidden" class="form-control regcom samples" value='0'>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Email Address</label>
										<span style="color: red;"></span>
										<input type="email" class="form-control regcom" name="email" id="email">
										<input type="hidden" class="form-control regcom" name="profile_status" value="1" id="profile_status" required>
									</div>
								</div>




							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Gender</label> <span style="color: red;">*</span><br>
										<input type="radio" name="gender" value="male">Male
										<input type="radio" name="gender" value="female">Female
										<input type="radio" name="gender" value="other">Other
									</div>
								</div>

								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Date Of Birth</label>
										<span style="color: red;">*</span>

										<input type="date" class="form-control regcom" name="dob" id="datepicker" data-date="" data-date-format="DD/MM/YYYY" value="" required onclick="test1(this);">
									</div>
								</div>
								<div class="col-md-4 d-none">
									<div class="form-group mb-0">
										<label>Driver Wallet</label>
										<span style="color: red;">*</span>
										<input id="wallet_amount" name="wallet_amount" type="text" class="form-control regcom samples">
										<input id="wallet_amount" name="reject" type="hidden" class="form-control regcom samples" value='0'>
									</div>
								</div>

								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Address</label>
										<span style="color: red;">*</span>
										<input type="text" class="form-control regcom" name="address" data-date="" maxlength="140" required>
									</div>
								</div>
								<!-- <div class="col-md-4">
									<div class="form-group mb-0">
										<label>Region</label>
										<span style="color: red;">*</span>
										<input type="text" class="form-control regcom" name="region" data-date="" maxlength="40" required>
									</div>
								</div> -->
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>State</label>
										<span style="color: red;">*</span>
										<input type="text" class="form-control regcom" name="state" data-date="" maxlength="40" required>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>City</label>
										<span style="color: red;">*</span>
										<input type="text" class="form-control regcom" name="city" data-date="" maxlength="40" required>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Pincode</label>
										<span style="color: red;">*</span>
										<input type="text" class="form-control regcom" name="pin_code" data-date="" maxlength="40" required>
									</div>
								</div>

								<div class="col-md-4">
                                    <div class="form-group">
                                        <label>Emergency Contact 1</label>
                                        <input type="text" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" class="form-control regcom" value="" name="emergency_contact1" data-date="" maxlength="40">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Emergency Contact 2</label>
                                        <input type="text" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" class="form-control regcom" value="" name="emergency_contact2" data-date="" maxlength="40" >
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Emergency Contact Email 1</label>
                                        <input type="email"  class="form-control regcom" value="" name="emergency_contact1_email" data-date="" maxlength="40" >
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Emergency Contact Email 2</label>
                                        <input type="email" class="form-control regcom" value="" name="emergency_contact2_email" data-date="" maxlength="40" >
                                    </div>
                                </div>


								<!-- <div class="col-md-4 d-none">
								<div class="form-group mb-0"  >
								<label>Vehicle info</label>
								<span style="color: red;">*</span>
								<select id="cartype" class="form-control select2"  style="width: 100%;" name="car_type" required onchange="test(this);">
								<option value="">Select Type</option>
								<option value="1">Bike</option>
									<option value="2">Car</option>
								</select>

								
							</div> -->
							</div>




							<div class="row d-none">
								<!-- <div class="col-md-4">
							<div class="form-group mb-0" id="vehicle_info">
								<label>Vehicle Model</label>
								<span style="color: red;">*</span>
								<select class="text-input form-control" name="car_model" id="selectmodel" >
										<option disabled="">Select Subcategory</option>     
									</select>
							</div>
							</div> -->

										<!-- <div class="col-md-4 d-none">
								<div class="form-group mb-0">
									<label>Vehicle No</label>
									<span style="color: red;">*</span>
									<input class="form-control regcom"  name="car_no"  id="carno" required> 
								</div>
							</div> -->

							</div>


							<div class="row">
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>License Number</label>
										<span style="color: red;">*</span>
										<input type="number" class="form-control regcom" name="license_no" data-date="" minlength="16" maxlength="16" required min="1">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>License Expire</label>
										<span style="color: red;">*</span>
										<input type="date" class="form-control regcom" name="driving_expire" id="datepicker"
											min="<?= date('Y-m-d') ?>" required onclick="test1(this);">
									</div>
								</div>


								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Driving Experience</label>
										<span style="color: red;">*</span>
										<input type="number" class="form-control regcom" name="driving_exp" value="" required>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Driver Consume Alcohol</label> <span style="color: red;">*</span><br>
										<input type="radio" name="driver_console_alcohal" value="yes">Yes
										<input type="radio" name="driver_console_alcohal" value="no">No

									</div>
								</div>
							</div>


							<div class="row">


								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Account Number</label>
										<span style="color: red;">*</span>
										<input type="number" class="form-control regcom" name="account_number" id="carno" data-date="" minlength="12" maxlength="16" required min="1">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Bank Name</label>
										<span style="color: red;">*</span>
										<input type="text" class="form-control regcom" name="bank_name" id="carno" data-date="" required>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Bank IFSC Code </label>
										<span style="color: red;">*</span>
										<input type="text" class="form-control regcom" name="ifsc_code" id="ifsc_code" value="" required>
									</div>
								</div>
								<?php /*?>
								<div class="col-md-4">
								
									<div class="form-group mb-0">
											<label>Upload Bank Cheque photo</label>
											<span style="color: red;">*</span>
											<input type="file" id="pan_card" class="form-control regcom"  name="bank_chaque"  id="carno" required> 
									</div>
								</div>
								<?php */ ?>

							</div>


							<!-- 	<div class="row">
										<div class="col-md-4">
											<div class="form-group mb-0">
												<label>Vehicle No</label>
												<input type="file" id="driving_license" class="form-control regcom"  name="user_image"  id="carno" required> 
											</div>
										</div> -->
							<div class="row">

								<div class="col-md-4">

									<div class="form-group mb-0">
										<label>Upload Profile Image</label>
										<span style="color: red;">*</span>
										<input type="file" id="user_image" class="form-control regcom" name="user_image" id="carno" required>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Upload Driving License(Front) </label>
										<span style="color: red;">*</span>
										<input type="file" id="driving_license" class="form-control regcom" name="driving_license" id="carno" required>
									</div>
								</div>
								<div class="col-md-4 d-none">
									<div class="form-group mb-0">
										<label>Upload Driving License (Back) </label>
										<span style="color: red;">*</span>
										<input type="file" id="driving_licence_photo_back" class="form-control regcom" name="driving_licence_photo_back" id="carno">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">

									<div class="form-group mb-0">
										<label>Aadhar Card Frant Image</label>
										<span style="color: red;">*</span>
										<input type="file" id="aadhar_card_f" class="form-control regcom" name="aadhar_card_f" id="carno" required>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Aadhar Card Back Image</label>
										<span style="color: red;">*</span>
										<input type="file" id="aadhar_card_b" class="form-control regcom" name="aadhar_card_b" id="carno" required>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-0">
										<label>Upload Police Verification Document</label>
										<span style="color: red;">*</span>
										<input type="file" id="police_verification_document" class="form-control regcom" name="police_verification_document" id="carno" required>
									</div>
								</div>
							</div>

							<?php /*?>
						<div class="row">
							<div class="col-md-4">
						
							<div class="form-group mb-0">
									<label>Upload Citizenship/Passport</label>
									<span style="color: red;">*</span>
									<input type="file" id="pan_card" class="form-control regcom"  name="pan_card"  id="carno" required> 
								</div>
							</div>
							<div class="col-md-4" >
							<div class="form-group mb-0">
									<label>Upload Blue Book</label>
									<span style="color: red;">*</span>
									<input type="file" id="aadhar_card" class="form-control regcom"  name="aadhar_card"  id="carno" required> 
								</div>
								</div>
						</div>
						<?php */ ?>
							<div class="row">


							</div>
							<?php /*?><div class="row">
                     <div class="col-md-4">
				
					<div class="form-group mb-0">
							<label>Upload Vehical Photo</label>
							<span style="color: red;">*</span>
							<input type="file" id="vehicle_image" class="form-control regcom"  name="vehicle_image"  id="carno" required> 
						</div>
                    </div>
					
					   <!-- <div class="form-group mb-0 ">
						  <label>Is Verified</label>
						  <select id="is_verified" class="form-control select2"  style="width: 100%;" name="is_verified" required>
								<option value="1">Yes</option>
								<option value="0">No</option>
						  </select>
					   </div> -->
					    <div class="col-md-4">
				
					<div class="form-group mb-0">
							<label>Upload Insurance</label>
							<span style="color: red;">*</span>
							<input type="file" id="vehicle_insureance" class="form-control regcom"  name="vehicle_insureance"  id="carno" required> 
						</div>
                    </div>
 
				</div>
<?php */ ?>


							<div class="row">


								<div class="col-md-4">

									<div class="form-group mb-0 ">
										<label>Is Active</label>
										<span style="color: red;">*</span>
										<select id="is_active" class="form-control select2" style="width: 100%;" name="is_active" required>
											<option value="1">Yes</option>
											<option value="0">No</option>
										</select>
									</div>
								</div>


							</div>
							<div class="form-group mb-0">
								<input type="submit" class="btn btn-primary" value="Save" name="Save" id="taxiadd">
								<button type="reset" class="btn btn-primary">Reset </button>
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
</div>
<script src="<?php echo base_url(); ?>assets/js/validation.js"></script>
<script type="text/javascript">
	/*$("#taxi_reg").validate({
	rules: {
		name: "required",
		user_name: "required",
		password: "required",
		address: "required",
		phone:{
			required:true,
			minlength:10,
		},
		email: "required",
		model_no: "required",
		car_type: "required",
		
	},submitHandler: function (form) {
		var file_data  = $("#taxi_reg").serialize();
		 var file_data1 = $('#driving_license').prop('files')[0];  
		 var file_data2 = $('#pan_card').prop('files')[0];  
		 var file_data3 = $('#aadhar_card').prop('files')[0];  
		 var file_data4 = $('#vehicle_image').prop('files')[0];
		     form_data.append('driving_license', file_data1);
		     form_data.append('pan_card', file_data2);
		     form_data.append('aadhar_card', file_data3);
		     form_data.append('vehicle_image', file_data4);
   
		$.ajax({
			url: '<?php echo base_url(); ?>admin/insert_driver',
			type: 'post',
			enctype: 'multipart/form-data',
			 contentType: false,
           processData: false,

			data: file_data ,

			success: function (res) {
				$(".taxi").show();
				console.log(res);
				if (res == 0) {
					$(".taxi").html('<p class="error">Error</p>');
					setTimeout(function () {
						$(".taxi").hide();
					}, 3000);
				} else if (res == 2) {
					$(".taxi").html('<p class="error">Driver Exists</p>');
					setTimeout(function () {
						$(".taxi").hide();
					}, 3000);
				} else if (res == 3) {
					$(".taxi").html('<p class="error">Username Exists</p>');
					setTimeout(function () {
						$(".taxi").hide();
					}, 3000);
				} else {

					$(".taxi").html('<p class="success">Driver Details Saved Successfully</p>');
					setTimeout(function () {
						$(".taxi").hide();
					}, 1500);
					$('#taxi_reg')[0].reset();
				}
			}
		});
		return false;
	
	}
});*/
</script>


<script type="text/javascript">
	$(document).ready(function() {
		$("#cartype").on('change', function() {


			var level = $(this).val();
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

	window.test = function(e) {

		if (e.value === '1') {
			var element1 = document.getElementById("vehicle_info");
			element1.classList.add("d-none");
		} else if (e.value === '2') {
			var element1 = document.getElementById("vehicle_info");
			element1.classList.remove("d-none");
		}
	}


	window.test1 = function(e) {


		var dtToday = new Date();

		var month = dtToday.getMonth() + 1;
		var day = dtToday.getDate();
		var year = dtToday.getFullYear();

		if (month < 10)
			month = '0' + month.toString();
		if (day < 10)
			day = '0' + day.toString();

		var maxDate = year + '-' + month + '-' + day;
		$('#datepicker').attr('max', maxDate);
	}
</script>

<?php include "includes/admin-footer.php";  ?>