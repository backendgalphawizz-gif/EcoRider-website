<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url();?>assets/jquery-timepicker-min.js"></script>
<div class="page-wrapper">
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
   <div class="col-md-5 align-self-center">
      <h3 class="text-themecolor">Edit Outstation Transfer</h3>
   </div>
   <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
         <li class="breadcrumb-item">VBD</li>
         <li class="breadcrumb-item active">Edit</li>
      </ol>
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
          <div class="editbook"></div>
      </div>
      <!-- /.box-header -->
      <div class="col-md-12">
         <div class="card">
            <div class="card-body">
               <!-- -->
			   <?php
				    $id = $_GET['id6'];
        		    $query = $this->db->query("SELECT * FROM  bookingdetails WHERE  id ='$id'");
		            $row = $query->row('bookingdetails');
				?>
               <form role="form" method="post" id="promocode_reg">
                  <div class="row">
                     <div class="col-md-6">
                          <div class="form-group">
                             <label>Pickup Area</label>
                             <input class="form-control regcom"  name="pickup_area" value="<?php echo $row->pickup_area; ?>" readonly>
                          </div>
                          <div class="form-group">
                             <label>Drop Area</label>
                             <input class="form-control regcom" name="drop_area"  value="<?php echo $row->drop_area; ?>" readonly>
                          </div>
                          <div class="bootstrap-timepicker">
                             <div class="form-group">
                                <label>Pickup Time</label>
                                <div class="input-group">
                                   <input type="text" class="form-control timepicker regcom" name="pickup_time"   value="<?php echo $row->pickup_time; ?>" readonly>
                                   <div class="input-group-addon">
                                      <i class="fa fa-clock-o"></i>
                                   </div>
                                </div>
                                <!-- /.input group -->
                             </div>
                             <!-- /.form group -->
                          </div>
                          <div class="form-group">
                             <label>Car Type </label>
                             <input class="form-control " name="taxi_type" value="<?php echo $row->taxi_type; ?>" readonly>
                          </div>
                          <div class="form-group">
                             <label>Area</label>
                             <input class="form-control " name="area" value="<?php echo $row->area; ?>" readonly>
                          </div>
                          <div class="form-group">
                             <label>Landmark</label>
                             <input class="form-control " name="landmark" value="<?php echo $row->landmark; ?>" readonly>
                          </div>
                          <div class="form-group">
                             <input type="submit" class="btn btn-primary" value="Save Details "  name="Save" id="outstationedit">
                          </div>
                    </div>      
                     <div class="col-md-6">
						 <div class="form-group">
							<label>Pickup Address</label>
							<input class="form-control" name="pickup_address" value="<?php echo $row->pickup_address; ?>" readonly>
						 </div>
						 <div class="form-group">
							<label>Promo Code</label>
							<input class="form-control " name="promo_code" value="<?php echo $row->promo_code; ?>" readonly>
						 </div>
						 <div class="form-group">
							<label>Payment Status</label>
							<input class="form-control " name="item_status" value="<?php echo $row->item_status; ?>" readonly>
						 </div>
						 <div class="form-group">
							<label>Amount</label>
							<input class="form-control regcom"  name="amount" value="<?php echo $row->amount; ?>" id="amount" required>
							<input class="form-control"  name="id" type="hidden" value="<?php echo $row->id; ?>">
							<input class="form-control"  name="status" type="hidden" value="Processing">
							<input class="form-control"  name="username" type="hidden" value="<?php echo $row->username; ?>">
						 </div>
						 <div class="form-group">
							<label>Assigned For</label>
							<select id="assigned" class="form-control regcom select2"  style="width: 100%;" name="assigned_for">
							   <option value='0'>Select Driver</option>
							   <?php
								  if( $row->assigned_for){
									$ids =$row->assigned_for;
									$querys = $this->db->query("SELECT * from driver_details WHERE id='$ids'");
									 $rowss = $querys->row('driver_details');
									 ?>
							   <option value="<?php  echo $rowss->id;?>" <?php if($row->assigned_for == $rowss->id) echo 'selected'; ?>><?php  echo $rowss->name; ?></option>
							   <?php
								  }else{
								  $query1 = $this->db->query("SELECT driver_details.* FROM driver_details where NOT EXISTS(select * from bookingdetails where driver_details.id=bookingdetails.assigned_for and bookingdetails.status='Processing') and user_status!='Inactive' and  driver_details.car_type='$row->taxi_type'");
								   foreach($query1->result_array('driver_details') as $row1){
									?>
							   <option value="<?php  echo $row1['id'];?>" <?php if($row->assigned_for == $row1['id']) echo 'selected'; ?>><?php  echo $row1['name']; ?></option>
							   <?php
								  }
								  }
								  ?>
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
$("#promocode_reg").validate({
	submitHandler: function (form) {
        var assinged = $("#assigned").val();
		if (assinged == '0') {
			alert("Please Select Driver");
			return false;

		}

		var value = $("#promocode_reg").serialize();

		$.ajax({
			url: '<?php echo base_url();?>admin/update_point',
			type: 'post',
			data: value,
			success: function (res) {
				$(".editbook").show();
				console.log(res);
				if (res == 1) {
					$(".editbook").html('<p class="success">Update Successfully</p>');
					setTimeout(function () {
						$(".editbook").hide();
					}, 3000);
					//window.location.href="<?php //echo base_url();?>index.php/admin/pointview";
				} else {


					$(".editbook").html('<p class="error">Error </p>');
					setTimeout(function () {
						$(".editbook").hide();
					}, 3000);
				}
			}
		});
		return false;
	}
});

</script>
<?php  include"includes/admin-footer.php";  ?>