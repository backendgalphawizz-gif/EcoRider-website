<?php 
	include "includes/admin_header.php";  ?>

      <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
<!--     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css" /> -->
<style>
.btn-group label {
    color: #000000 !important;
    margin-bottom: 0px;
}
	
</style>
<div class="page-wrapper">
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
   <div class="col-md-5 align-self-center">
      <h3 class="text-themecolor"> Edit Incentive</h3>
   </div>
   <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
         <li class="breadcrumb-item">Cabs</li>
         <li class="breadcrumb-item active">Edit Incentive</li>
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
                                    <!-- /.box-header -->
		<?php
			if(($this->session->flashdata('item'))) {
			  $message = $this->session->flashdata('item');
			  ?>
		<div id="mess" class="<?php echo $message['class'];?>"><?php echo $message['message']; ?></div>
		<?php
			}else{
			}
			 
			?>                         
	</div>
      <!-- /.box-header -->
      <div class="col-md-12">
         <div class="card">
            <div class="card-body">
               <!-- -->
               <div class="">
					<form role="form" id="SignupForm" method="post" action="<?php echo base_url('admin/edit_incentive_joi_user');?>" enctype="multipart/form-data">
						<div class="row">
						<div class="col-md-6">
					
							<div class="form-group">
								<label>Min Booking</label>
								<input name="min_booking" type="text" class="form-control " required value="<?= $inc['min_booking']?>">
								<input name="id" type="hidden" class="form-control " required value="<?= $inc['id']?>">
							</div>

						</div>
                            <!-- <div class="form-group">
								<label>From Date</label>
								<input name="end_date" type="date" class="form-control " required value="<?= $inc['end_date']?>">
							</div> -->

<div class="col-md-6">
                            <div class="form-group">
								<label>Trips</label>
								<input name="trips" type="number" class="form-control " required value="<?= $inc['trips']?>" readonly>
							</div>
</div>
<div class="col-md-6">

                            <div class="form-group">
								<label>Amount</label>
								<input name="amount" type="number" class="form-control " required value="<?= $inc['amount']?>">
							</div>

                          </div>


						  <!-- <div class="col-md-6">
                        <div class="form-group ">
                            <label>Select Vehicle</label>
                            <select class="form-control"  style="width: 100%;" name="vehicle_type" readonly>
                                <option value='Bike'<?= (isset($inc['vehicle_type']) && $inc['vehicle_type'] =='Bike' )? 'selected' : "" ?>>Bike</option>
                                 <option value='Car' <?= (isset($inc['vehicle_type']) && $inc['vehicle_type'] == 'Car')? 'selected' : "" ?>>Car</option>
                            </select>
                        </div>
                    </div> -->


                          <div class="col-md-12">
							<div class="form-group">
								<input type="submit" class="btn btn-primary" value="Save">
							</div>
						</div>
						</div>
					</form>
					
				</div>
               <!-- -->
            </div>
         </div>

      </div>
   </div>
</div>

<script src="<?php echo base_url();?>assets/js/validation.js"></script>
<script>
$("#SignupForm").validate({
	rules: {
		start_date: "required",
		end_date: "required",
		trips: "required",
		amount: "required",
		driver_id: "required",
	}
});
</script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.min.js"></script>

<?php  include"includes/admin-footer.php";  ?>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script> -->



<script type="text/javascript">


$(document).ready(function() {
  $('#multiselect').multiselect({
    buttonWidth : '160px',
    includeSelectAllOption : true,
		nonSelectedText: 'Select an Option'
  });
});

function getSelectedValues() {
  var selectedVal = $("#multiselect").val();
	for(var i=0; i<selectedVal.length; i++){
		function innerFunc(i) {
			setTimeout(function() {
				location.href = selectedVal[i];
			}, i*2000);
		}
		innerFunc(i);
	}
}

</script>
