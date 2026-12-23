<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url(); ?>assets/jquery-timepicker-min.js"></script>

<div class="page-wrapper">
	<!-- ============================================================== -->
	<!-- Bread crumb and right sidebar toggle -->
	<!-- ============================================================== -->
	<div class="row page-titles">
		<div class="col-md-5 align-self-center">
			<h3 class="text-themecolor">Edit Car Details</h3>
		</div>
		<div class="col-md-7 align-self-center">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?php echo base_url(); ?>admin/dashboard">Home</a></li>
				<li class="breadcrumb-item">Cars</li>
				<li class="breadcrumb-item active">Edit Car Details</li>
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
			<div class="panel-heading">
				<?php if (($this->session->flashdata('item'))) {
					$message = $this->session->flashdata('item');   ?>
					<div id="mess" class="<?php echo $message['class']; ?>"><?php echo $message['message']; ?></div>
				<?php  }  ?>
			</div>
			<!-- /.box-header -->




			<div class="col-md-12">
				<div class="card">
					<div class="card-body">
						<!-- -->

						
						<form role="form" id="SignupForm" method="post" action="<?php echo base_url('admin/edit_car_details'); ?>" enctype="multipart/form-data">
							<div class="row">

								<!-- Trip Type Dropdown -->
								<div class="col-md-6">
									<div class="form-group">
										<label>Trip Type</label>
										<select id="cartype" class="form-control select2" style="width: 100%;" name="is_minioutstation" required>
											<option value='' disabled selected>Select Trip Type</option>
											<?php
											$trip_types = $this->db->get_where('trip_types')->result();
											foreach ($trip_types as $type) { ?>
												<option value="<?php echo $type->id; ?>"
													<?php echo ($type->id == $edit_car_details->is_minioutstation) ? 'selected' : ''; ?>>
													<?php echo $type->type; ?>
												</option>
											<?php } ?>
										</select>
									</div>
								</div>

								<!-- Car Model Name -->
								<div class="col-md-6">
									<div class="form-group">
										<label>Car Model Name</label>
										<input name="car_model" type="text" class="form-control" required value="<?php echo htmlspecialchars($edit_car_details->car_model); ?>">
										<input name="id" type="hidden" value="<?php echo $edit_car_details->id; ?>">
									</div>
								</div>

								<!-- Transmission Type -->
								<div class="col-md-6">
									<div class="form-group">
										<label>Transmission Type</label>
										<select id="transmission_type" class="form-control select2" style="width: 100%;" name="transmission_type" required>
											<option value='' disabled selected>Select Transmission Type</option>
											<option value="manual" <?php echo (isset($edit_car_details->transmission_type) && $edit_car_details->transmission_type == 'Manual') ? 'selected' : ''; ?>>Manual</option>
											<option value="auto" <?php echo (isset($edit_car_details->transmission_type) && $edit_car_details->transmission_type == 'Automatic') ? 'selected' : ''; ?>>Automatic</option>
										</select>
									</div>
								</div>

								<div class="col-md-6 d-none">
									<div class="form-group">
										<label>Per Hours Charges</label>
										<input name="per_hour_charges" type="number" class="form-control" required value="<?php echo htmlspecialchars($edit_car_details->per_hour_charges); ?>">
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group">
										<label>Car Image</label>
										<input type="file" name="car_image" class="form-control">
										<?php if (!empty($edit_car_details->car_image)) { ?>
											<div class="mt-2">
												<img src="<?php echo base_url('upload/customer_profiles/' . $edit_car_details->car_image); ?>" alt="Car Image" style="max-width: 100px;">
											</div>
										<?php } ?>
									</div>
								</div>

								<!-- Submit Button -->
								<div class="col-md-6">
									<div class="form-group">
										<input type="submit" class="btn btn-primary" value="Save">
									</div>
								</div>

							</div>
						</form>



					</div>




				</div>
			</div>
		</div>

		<script src="<?php echo base_url(); ?>assets/js/validation.js"></script>
		<script>
			$("#SignupForm").validate({
				rules: {
					car_type: "required",
					status: "required",
				}
			});
		</script>
		<?php include "includes/admin-footer.php";  ?>