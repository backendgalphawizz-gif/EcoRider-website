<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url();?>assets/jquery-timepicker-min.js"></script>
<div class="page-wrapper">
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
   <div class="col-md-5 align-self-center">
      <h3 class="text-themecolor"> Edit Places</h3>
   </div>
   <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
         <li class="breadcrumb-item">Places</li>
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
          <div class="promo-add"></div>
      </div>
      <!-- /.box-header -->
      <div class="col-md-12">
         <div class="card">
            <div class="card-body">
               <!-- -->
               <form role="form" method="post" id="taxi_reg" name="taxi_reg">
                  <div class="row">
				  <?php   $id = $_GET['idp'];
                           $query = $this->db->query("SELECT * FROM  places WHERE  id ='$id'");
                           $row = $query->row('places'); ?>
                     <div class="col-md-6">
							<div class="form-group">
                                 <label>Places</label>
                                 <input class="form-control regcom" id="signup-username" value="<?php echo $row->location; ?>" name="location" required>
                                 <input class="form-control regcom11" value="<?php echo $row->id; ?>" name="id" type="hidden" >
                              </div>
					  
					  <div class="form-group">
						<input type="submit" class="btn btn-primary" value="Save"  name="Save" id="taxiadd">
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
$("#taxi_reg").validate({
	submitHandler: function (form) {
		var username = $('#signup-username').val();
		// only validate going forward. If current group is invalid, do not go further
		// .parsley().validate() returns validation result AND show errors
		if (!username) {

			$("#signup-username").addClass('error-admin');
			$("#signup-username").focus();
			return false;
		}
		var value = $("#taxi_reg").serialize();
		$.ajax({
			url: '<?php echo base_url();?>admin/update_places',
			type: 'post',
			data: value,
			success: function (res) {
				$(".promo-add").show();
				console.log(res);
				if (res == 1) {
					$(".promo-add").html('<p class="success">Updated Successfully</p>');
					setTimeout(function () {
						$(".promo-add").hide();
					}, 1500);
					//window.location.href="<?php echo base_url();?>index.php/admin/pointview";
				} else if (res == 2) {
					$(".promo-add").html('<p class="error">Place Already existing </p>');
					setTimeout(function () {
						$(".promo-add").hide();
					}, 1500);
				} else {
					$(".promo-add").html('<p class="error">Errorr </p>');
					setTimeout(function () {
						$(".promo-add").hide();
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
		re = /[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi;
		var isSplChar = re.test(yourInput);
		if (isSplChar) {
			var no_spl_char = yourInput.replace(/[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '');
			$(this).val(no_spl_char);
		}
	});
});    
</script>
<?php  include"includes/admin-footer.php";  ?>