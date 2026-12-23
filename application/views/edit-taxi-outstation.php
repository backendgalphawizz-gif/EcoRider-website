<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor"> Edit Hourly Transfer</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">TD</li>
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
				   <div class="taxi"></div>
                </div><!-- /.box-header -->
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
								<!-- -->
							 <?php 	$id = $_GET['idtaxi'];
									$query = $this->db->query("SELECT `round`.*, `round`.`package` as package_name, `cabdetails`.`id` as cab_id,`cabdetails`.`timetype`,`cabdetails`.`transfertype`,`cabdetails`.`package`, `cabdetails`.`cartype`, `cabdetails`.`standardrate` FROM (`cabdetails`) LEFT JOIN `round_trip_package` as round ON `round`.`id` = `cabdetails`.`package` WHERE `cabdetails`.`transfertype` = 'Outstation Transfer' AND `cabdetails`.`id` = '$id' ORDER BY `cabdetails`.`id`");
									$row = $query->row('cabdetails'); ?>
								<form role="form"  method="post" id="signupForm">
								   <div class="row">
								   <div class="col-md-6">
									  <div class="form-group">
										 <label>Taxi</label>
										 <select class="form-control regcom  select2"  style="width: 100%;" id="cartype" name="cartype" required>
											<?php 	$query2 = $this->db->query("SELECT DISTINCT`car_type` FROM car_categories where status='Active'");
													foreach($query2->result_array('car_categories') as $row1){?>
											<option value="<?php echo $row1['car_type'];?>" <?php if($row->cartype == $row1['car_type']) echo 'selected'; ?> ><?php echo $row1['car_type'];?></option>
											<?php   }	?>
										 </select>
									  </div>
									</div>
									  <div class="col-md-6">
									  <input   value="<?php echo $row->timetype; ?>" type="hidden" id="timetype" name="timetype">
									  <div class="form-group">
										 <label> Package11</label>
										 <input class="form-control"  readonly placeholder="Package" name="standardrate"  id="standardrate" value="<?php echo $row->package_name; ?>" required>
										 <input  id="id" value="<?php echo $row->cab_id; ?>" type="hidden" name="id">
									  </div>
									</div>
									  <div class="col-md-6">
									  <div class="form-group">
										 <label>Rate</label>
										 <input type="number" min="0" class="form-control regcom" placeholder="Rate" name="standardrate"  id="fromstandardrate"value="<?php echo $row->standardrate; ?>" required>
										 <input  id="transfertype" name="transfertype" type="hidden" value="<?php echo $row->transfertype; ?>">
									  </div>
									</div>
							  <!-- /.form group -->	 
							    <div class="col-md-12"> 
									  <div class="form-group">
									      <input type="submit" class="btn btn-primary" value="Save Details"  name="Save" id="taxiadd">
									  </div>
									</div>
								   </div>
								   <!-- /.box-header -->
								   <!-- form start -->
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
$("#signupForm").validate({
	submitHandler: function (form) {
		var standardrate = $('#standardrate').val();
		fromstandardrate = $('#fromstandardrate').val();
		// only validate going forward. If current group is invalid, do not go further
		// .parsley().validate() returns validation result AND show errors
		if (!standardrate) {
			$("#standardrate").addClass('error-admin');
			$("#standardrate").focus();
			return false;
		}
		if (!fromstandardrate) {
			$("#fromstandardrate").addClass('error-admin');
			$("#fromstandardrate").focus();
			return false;
		}
		var value = $("#signupForm").serialize();
		$.ajax({
			url: '<?php echo base_url();?>admin/update_taxi',
			type: 'post',
			data: value,
			success: function (res) {
				$(".taxi").show();
				console.log(res);
				if (res == 1) {
					$(".taxi").html('<p class="success">Update Successfully</p>');
					setTimeout(function () {
						$(".taxi").hide();
					}, 1500);
					//window.location.href="<?php echo base_url();?>index.php/admin/pointview";
				} else if (res == 2) {
					$(".taxi").html('<p class="error">Car Type Exists</p>');
					setTimeout(function () {
						$(".taxi").hide();
					}, 1500);
				} else {

					$(".taxi").html('<p class="error">Errorr </p>');
					setTimeout(function () {
						$(".taxi").hide();
					}, 1500);
				}
			}
		});
		return false;
	}
});

$(document).ready(function () {
	$(".regcom").on("keydown", function (e) {
		return e.which !== 32;
	});

	$('.regcom').keyup(function () {
		var yourInput = $(this).val();
		re = /[`~!@#%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
		var isSplChar = re.test(yourInput);
		if (isSplChar) {
			var no_spl_char = yourInput.replace(/[`~!@#%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '');
			$(this).val(no_spl_char);
		}
	});
	$('#intialkm2').on('change', function () {
		var a = $(this).val();
		$('.intrate').html('Intial ' + a + ' Km Rate');
	});
	$('.regcom').on('change', function () {
		var a = $(this).val();
		if (a != '') {
			$(this).removeClass('error-admin');
		} else {
			$(this).addClass('error-admin');
		}
	});
	$('#standardrate').bind('keypress', function (e) {
		return (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) ? false : true;
	});
	$('#fromstandardrate').bind('keypress', function (e) {
		return (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) ? false : true;
	});
});
</script>
<?php  include"includes/admin-footer.php";  ?>
