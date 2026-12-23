<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Edit Airport Transfer</h3>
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
								<?php
                           $query1 = $this->db->query(" SELECT * FROM `settings` order by id DESC ");
                           $row11 = $query1->row('settings');
                           $mesr = $row11->measurements;
                           		$id = $_GET['idtaxi'];
                             
                           $query = $this->db->query("SELECT * FROM  cabdetails WHERE  id ='$id'");
                           $row = $query->row('cabdetails');
                           		?>
								<form role="form"  method="post" id="signupForm">
								   <div class="row">
								   <div class="col-md-6">
									  <div class="form-group">
										 <label>Car Type</label>
										 <select class="form-control  select2"  style="width: 100%;" id="cartype" name="cartype" required>
											<?php
											   $query2 = $this->db->query("SELECT DISTINCT`car_type` FROM car_categories where status='Active'");
																					 foreach($query2->result_array('car_categories') as $row1){
											   ?>
											<option value="<?php echo $row1['car_type'];?>" <?php if($row->cartype == $row1['car_type']) echo 'selected'; ?> ><?php echo $row1['car_type'];?></option>
											<?php
											   }?>
										 </select>
									  </div>
									  <div class="form-group">
										 <h4><u>To Airport Transfer</u></h4>
									  </div>
									  <div class="form-group">
										 <label> Intial <?php echo $mesr;?></label>
										 <input type="number" min="0" class="form-control regcom"  name="intialkm"  id="intialkm2" value="<?php echo $row->intialkm; ?>" required>
										 <input  id="id" name="id" type="hidden" value="<?php echo $row->id; ?>">
									  </div>
									  <div class="form-group">
										 <label class="intrate"> Intial <?php echo $mesr;?> Rate</label>
										 <input type="number" min="0" class="form-control regcom" value="<?php echo $row->	intailrate; ?>" name="intailrate" id="intailrate" required>
									  </div>
									  <div class="form-group">
										 <label> Standard Rate</label>
										 <input type="number" min="0"  class="form-control regcom" value="<?php echo $row->standardrate; ?>" name="standardrate"  id="standardrate" required>
										 <input  id="transfertype" name="transfertype" type="hidden" value="<?php echo $row->transfertype; ?>">
									  </div>
									  <!-- /.form group -->	  
									  <div class="form-group">
									      <input type="submit" class="btn btn-primary" value="Save Details"  name="Save" id="taxiadd">
									  </div>
								   </div>
								   <!-- /.box-header -->
								   <!-- form start -->
								   <div class="col-md-6">
										<div class="form-group">
										  <label>Time</label>
										  <select class="form-control regcom select2"  style="width: 100%;" id="timetype" name="timetype" required>
											 <option value="day" <?php if($row->timetype == 'day') echo 'selected'; ?>>Day(6:00AM-10:00PM)</option>
											 <option value="night" <?php if($row->timetype == 'night') echo 'selected'; ?>>Night(10:00PM-6:00AM)</option>
										  </select>
									   </div>
									   <div class="form-group">
										  <h4><u>From Airport Transfer</u></h4>
									   </div>
									   <div class="form-group">
										  <label> Intial <?php echo $mesr;?></label>
										  <input  type="number" min="0" class="form-control regcom"  value="<?php echo $row->fromintialkm; ?>" name="fromintialkm"  id="fromintialkm2" required>
									   </div>
									   <div class="form-group">
										  <label   class="intrate2"> Intial <?php echo $mesr;?> Rate</label>
										  <input type="number" min="0" class="form-control regcom" value="<?php echo $row->fromintailrate; ?>" name="fromintailrate" id="fromintailrate" required>
									   </div>
									   <div class="form-group">
										  <label> Standard Rate</label>
										  <input type="number" min="0" class="form-control regcom" value="<?php echo $row->fromstandardrate; ?>" name="fromstandardrate"  id="fromstandardrate" required>
										  <input  id="transfertype" name="transfertype" type="hidden" value="<?php echo $row->transfertype; ?>">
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
$("#signupForm").validate({
	submitHandler: function (form) {
		
		var intialkm2 = $('#intialkm2').val();
		intailrate = $('#intailrate').val();
		standardrate = $('#standardrate').val();
		fintialkm2 = $('#fromintialkm2').val();
		fintailrate = $('#fromintailrate').val();
		fstandardrate = $('#fromstandardrate').val();

		// only validate going forward. If current group is invalid, do not go further
		// .parsley().validate() returns validation result AND show errors
		if (!intialkm2) {
			$("#intialkm2").addClass('error-admin');
			$("#intialkm2").focus();
			return false;
		}
		if (!intailrate) {
			$("#intailrate").addClass('error-admin');
			$("#intailrate").focus();
			return false;
		}
		if (!standardrate) {
			$("#standardrate").addClass('error-admin');
			$("#standardrate").focus();
			return false;
		}
		if (!fintialkm2) {
			$("#fromintialkm2").addClass('error-admin');
			$("#fromintialkm2").focus();
			return false;
		}
		if (!fintailrate) {

			$("#fromintailrate").addClass('error-admin');
			$("#fromintailrate").focus();
			return false;
		}
		if (!fstandardrate) {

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
				if (res == 0) {
					$(".taxi").html('<p class="error">Error</p>');
					setTimeout(function () {
						$(".taxi").hide();
					}, 3000);
				} else if (res == 2) {
					$(".taxi").html('<p class="error">Car Type Exists</p>');
					setTimeout(function () {
						$(".taxi").hide();
					}, 1500);
				} else {
					$(".taxi").html('<p class="success">Taxi Details Saved Successfully</p>');
					setTimeout(function () {
						$(".taxi").hide();
					}, 1500);
					$('#taxi_reg')[0].reset();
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
		re = /[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
		var isSplChar = re.test(yourInput);
		if (isSplChar) {
			var no_spl_char = yourInput.replace(/[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '');
			$(this).val(no_spl_char);
		}
	});
	$('#intialkm2').on('change', function () {
		var km = "<?php echo $row11->measurements; ?>";
		var a = $(this).val();
		$('.intrate').html('Intial ' + a + km + ' Rate');
	});
	$('#fromintialkm2').on('change', function () {
		var km = "<?php echo $row11->measurements; ?>";
		var a = $(this).val();
		$('.intrate2').html('Intial ' + a + km + ' Rate');
	});
	$('.regcom').on('change', function () {
		var a = $(this).val();
		if (a != '') {
			$(this).removeClass('error-admin');
		} else {
			$(this).addClass('error-admin');
		}
	});

	$('#intialkm2').bind('keypress', function (e) {
		return (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) ? false : true;
	});
	$('#intailrate').bind('keypress', function (e) {
		return (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) ? false : true;
	});
	$('#standardrate').bind('keypress', function (e) {
		return (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) ? false : true;
	});
	$('#fromintialkm2').bind('keypress', function (e) {
		return (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) ? false : true;
	});
	$('#fromintailrate').bind('keypress', function (e) {
		return (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) ? false : true;
	});
	$('#fromstandardrate').bind('keypress', function (e) {
		return (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) ? false : true;
	});
}); 	
</script>
<?php  include"includes/admin-footer.php";  ?>
