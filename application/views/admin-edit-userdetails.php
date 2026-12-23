<style type="text/css">
	.d-flex .controls {
		margin-right: 10px;
	}

	.logoimg {
		height: 154px;
		width: 150px;
	}

	.logoimg img {
		position: relative;
		bottom: 0;
		left: 0;
		right: 0;
		top: 0;
		max-width: 100%;
		max-height: 100%;
		width: auto;
		height: auto;
	}

	.img-responsive {
		width: 51% !important;
		height: 122px !important;
		display: inline-block;
	}
</style>
<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
	<!-- ============================================================== -->
	<!-- Bread crumb and right sidebar toggle -->
	<!-- ============================================================== -->
	<div class="row page-titles">
		<div class="col-md-5 align-self-center">
			<h3 class="text-themecolor">Edit User Details</h3>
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
			<?php if ($this->session->flashdata('message_name1')) { ?>
				<div class="alert alert-danger col-md-12" id="selector">
					<center> <?= $this->session->flashdata('message_name1') ?> </center>
				</div>
			<?php } ?>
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

						$query = $this->db->query("SELECT * FROM  userdetails WHERE  id ='$id'");
						$row = $query->row('userdetails');





						?>
						<form role="form" method="post" action="<?php echo base_url('admin/updateuser'); ?>" enctype='multipart/form-data'>
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<label for="exampleInputEmail1">Full Name <span style="color: red;">*</span></label>

										<input id="id" name="id" class="form-control" type="hidden" value="<?php echo $row->id; ?>">
										<input id="signup-username" name="username" value="<?php echo $row->username; ?>" class="form-control regcom sample" data-parsley-pattern="^[a-zA-Z]+$" data-parsley-minlength="6" data-parsley-maxlength="15" required="" placeholder="Username">
									</div>
								</div>

								<div class="col-md-6">

									<div class="form-group">
										<label>Date of Birth</label>
										<div class="input-group">
											<input type="date" class="form-control " placeholder="mm/dd/yyyy" name="dob" id="optionD" value="<?php echo $row->dob; ?>">
											<div class="input-group-append">
												<!-- <span class="input-group-text"><i class="icon-calender"></i></span> -->
											</div>
										</div>
									</div>
								</div>
								
								<div class="col-md-6">
									<div class="form-group">
										<label for="exampleInputEmail1">Email ID</label>
										<input type="email" name="email" value="<?php echo $row->email; ?>" class="form-control regcom " id="signup-email" placeholder="Email" >
									</div>
								</div>								
								
								<div class="col-md-6">
									<div class="form-group">
										<h5>Gender<span class="text-danger">*</span></h5>
										<div class="d-flex">
											<fieldset class="controls">
												<label class="custom-control custom-radio">
													<input type="radio" value="Male" name="gender" id="styled_radio1" class="custom-control-input" <?php if ($row->gender == 'Male') {
																																						echo "checked";
																																					} ?>><span class="custom-control-label">Male</span> </label>
											</fieldset>
											<fieldset>
												<label class="custom-control custom-radio">
													<input type="radio" value="Female" name="gender" id="styled_radio2" class="custom-control-input" <?php if ($row->gender == 'Female') {
																																							echo "checked";
																																						} ?>><span class="custom-control-label">Female</span> </label>
											</fieldset>
											<fieldset>
												<label class="custom-control custom-radio">
													<input type="radio" value="Other" name="gender" id="styled_radio2" class="custom-control-input" <?php if ($row->gender == 'Other') {
																																						echo "checked";
																																					} ?>><span class="custom-control-label">Other</span> </label>
											</fieldset>
										</div>
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group">
										<label>Mobile Number<span style="color: red;">*</span></label>
										<div class="input-group">
											<div class="input-group-append">
												<span class="input-group-text"><i class="icon-phone"></i></span>
											</div>
											<input type="number" value="<?php echo $row->mobile; ?>" min="0" maxlength="10" minlength="10" class="form-control " placeholder="Mobile" name="mobile" id="signup-mobile" required="" oninput="this.value = this.value.replace(/[^0-9.]/g, ''); this.value = this.value.replace(/(\..*)\./g, '$1');" onKeyDown="if(this.value.length==10 && event.keyCode!=8) return false;">
										</div>
										<label id="signup-mobile-error" class="error" for="signup-mobile"></label>
									</div>
								</div>


								<div class="col-md-6">
									<div class="form-group">
										<label>City</label>
										<span style="color: red;">*</span>
										<select class="form-control select2" style="width: 100%;" name="city_id" required>
											<option value="">Select City</option>
											<?php if (isset($cities) && !empty($cities)): ?>
												<?php foreach ($cities as $city): ?>
													<option value="<?php echo $city['id']; ?>" 
														<?php if(isset($row->city_id) && $row->city_id == $city['id']) echo 'selected'; ?>>
														<?php echo htmlspecialchars($city['name']); ?>
													</option>
												<?php endforeach; ?>
											<?php else: ?>
												<option value="">No Cities Available</option>
											<?php endif; ?>
										</select>
									</div>
								</div>
								

								<!-- <div class="col-md-6">

									<div class="form-group">
										<label>Aadhar Number</label>
										<div class="input-group">
											<input type="text" class="form-control " placeholder="license_number" name="license_number" value="<?php echo $row->license_number; ?>">
											<div class="input-group-append">

											</div>
										</div>
									</div> 
								</div>-->

								<div class="col-md-6">
									<div class="form-group">
										<label>User Status</label>
										<!-- <span style="color: red;">*</span> -->
										<select id="" class="form-control select2" style="width: 100%;" name="is_active" required>
											<option value="0">Select Status</option>
											<option value="1" <?php echo (($row->is_active == 1) ? "selected" : "") ?>>Active</option>
											<option value="0" <?php echo (($row->is_active == 0) ? "selected" : "") ?>>Inactive</option>
										</select>


									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group">
										<label for="user_image">Profile Image <span class='text-danger text-sm'>*</span></label>
										<input type="file" class="form-control" name="user_image">
										<?php if (!empty($row->user_image)) { ?>
											<div class="pancard_img mt-2">
												<img data-enlargable src="<?php echo base_url(); ?>upload/customer_profiles/<?php echo $row->user_image; ?>" width="100px" height="100px">
											</div>
										<?php } ?>
									</div>
								</div>
								
								<!-- <div class="col-md-6 ">
									<div class="form-group">
										<label for="license_front_image">Aadhar License Front Image <span class='text-danger text-sm'>*</span></label>
										<input type="file" class="form-control" name="license_front_image">
										<?php if (!empty($row->license_front_image)) { ?>
											<div class="pancard_img mt-2">
												<img data-enlargable src="<?php echo base_url(); ?>upload/customer_profiles/<?php echo $row->license_front_image; ?>" width="100px" height="100px">
											</div>
										<?php } ?>
									</div>
								</div> -->

								<!-- <div class="col-md-6">
									<div class="form-group">
										<label for="license_back_image">Aadhar License Back Image <span class='text-danger text-sm'>*</span></label>
										<input type="file" class="form-control" name="license_back_image">
										<?php if (!empty($row->license_back_image)) { ?>
											<div class="pancard_img mt-2">
												<img data-enlargable src="<?php echo base_url(); ?>upload/customer_profiles/<?php echo $row->license_back_image; ?>" width="100px" height="100px">
											</div>
										<?php } ?>
									</div>
								</div> -->
								
								<div class="col-md-6">
									<div class="form-group">
										<button type="submit" class="btn btn-primary" value="Submit" name="Save" id="useradd2"> Save </button>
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
	<script src="<?php echo base_url(); ?>assets/js/validation.js"></script>
	<script type="text/javascript">
		$("#signupForm").validate({
			rules: {
				firstname: "required",
				lastname: "required",
				username: {
					required: true,
					minlength: 2
				},
				password: {
					required: true,
					minlength: 5
				},
				// email: {
				// 	required: true,
				// 	email: true
				// },
				mobile: {
					required: true,
					minlength: 10
				}
			},
			submitHandler: function(form) {

				var mobile = $('#signup-mobile').val();
				var pattern = /^\d{10}$/;
				if (!pattern.test(mobile)) {
					$("#signup-mobile").addClass('error-admin');
					$("#signup-mobile").focus();
					return false;
				}
				var disabled = $("#signupForm").find(':input:disabled').removeAttr('disabled');

				var value = $("#signupForm").serialize();

				disabled.attr('disabled', 'disabled');

				//console.log(value);  
				//return false;
				$.ajax({
					url: '<?php echo base_url(); ?>index.php/admin/updateuser',
					type: 'post',
					data: value,
					success: function(contact) {
						$(".edituser").show();
						console.log(contact);
						if (contact == 3) {
							$(".edituser").html('<p class="error">User Already Exist!!!</p>');
							setTimeout(function() {
								$(".edituser").hide();
							}, 3000);
						} else if (contact == 0) {
							$(".edituser").html('<p class="error">Sorry Error Occured!!!</p>');
							setTimeout(function() {
								$(".edituser").hide();
							}, 3000);
						} else if (contact == 4) {
							$(".edituser").html('<p class="error">Email Already Exist!!!</p>');
							setTimeout(function() {
								$(".edituser").hide();
							}, 3000);
						} else if (contact == 1) {

							$(".edituser").html('<p class="success">User details updated successfully</p>');
							setTimeout(function() {
								$(".edituser").hide();
							}, 1500);
							$('#user_reg')[0].reset();
							location.reload();
						} else {
							$(".edituser").html('<p class="error">Sorry Error Occured!!!</p>');
							setTimeout(function() {
								$(".edituser").hide();
							}, 3000);
						}
					}
				});
				return false;
			}
		});

		$(document).ready(function() {
			/*$(".regcom").on("keydown", function (e) {
				return e.which !== 32;
			});
			$('.sample').keyup(function () {
				var yourInput = $(this).val();
				re = /[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
				var isSplChar = re.test(yourInput);
				if (isSplChar) {
					var no_spl_char = yourInput.replace(/[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '');
					$(this).val(no_spl_char);
				}
			});
			$('body').keydown(function (e) {
				var key = e.which;
				switch (e.which) {
					case 123:
						alert("Sorry.You can't inspect this.For security reasons");
						e.preventDefault();
						break;
				}
			});
			$('body').mousedown(function (event) {
				switch (event.which) {
					case 3:
						alert("Sorry.You can't inspect this.For security reasons");
						break;
					default:
				}
			});
			$('.regcom').on('change', function () {
				var a = $(this).val();
				if (a != '') {
					$(this).removeClass('error-admin');
				} else {
					$(this).addClass('error-admin');
				}
			});*/
		});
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