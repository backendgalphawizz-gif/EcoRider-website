<?php include "includes/admin_header.php";  ?>
<script src="<?php echo base_url();?>assets/jquery-timepicker-min.js"></script>
<div class="page-wrapper">
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
   <div class="col-md-5 align-self-center">
      <h3 class="text-themecolor"> Edit Terms and Conditions</h3>
   </div>
   <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
         <li class="breadcrumb-item">Terms and Conditions</li>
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
      <?php if($this->session->flashdata('message_true')){ ?>

<div class="alert success" id="hideDiv">
  <span class="closebtn">&times;</span>  
  <strong>Success!</strong> <?= $this->session->flashdata('message_true') ?>.
</div>
<?php }else if($this->session->flashdata('message_false')){ ?>

<div class="alert" id="hideDiv">
  <span class="closebtn">&times;</span>  
  <strong>Danger!</strong> <?= $this->session->flashdata('message_false') ?>.
</div>


<?php } ?>
      <!-- /.box-header -->
      <div class="col-md-12">
         <div class="card">
            <div class="card-body">
               <!-- -->
               <!-- <form  method="post" action="<?php echo site_url('admin/edit_terms_and_conditions');?>">
                  
                  <div class="">
				  <?php  
				  $page_slug = 'terms-nd-conditions';
				  $response = $this->db->where('key', $page_slug)->get('business_settings')->row();

				
						   
						   ?>
                     <div class="col-md-12">
							<div class="form-group">
                                 <label>Terms and Conditions</label>
								 <textarea class="form-control" rows="3" name="description" id='description'><?php echo $response->value??""; ?></textarea>
                                 <input class="form-control regcom11" value="<?php echo $response->key??0; ?>" name="key" type="hidden" >
                              </div>
					  
					  <div class="form-group">
						<input type="submit" class="btn btn-primary" value="Save" id="taxiadd">
					 </div>
                     </div>
                  </div>
               </form> -->
               <!-- -->

			   <form method="post" action="<?php echo site_url('admin/edit_terms_and_conditions');?>">

<?php  
$customer_terms = $this->db->where('key','terms-nd-conditions')->get('business_settings')->row();
$driver_terms = $this->db->where('key','driver-terms-nd-conditions')->get('business_settings')->row();
?>

<div class="col-md-12">

    <!-- Customer Terms -->
    <div class="form-group">
        <label><b>Customer Terms and Conditions</b></label>
        <textarea class="form-control" rows="6" name="customer_terms" id="customer_terms">
            <?php echo $customer_terms->value ?? ""; ?>
        </textarea>
    </div>

    <!-- Driver Terms -->
    <div class="form-group">
        <label><b>Driver Terms and Conditions</b></label>
        <textarea class="form-control" rows="6" name="driver_terms" id="driver_terms">
            <?php echo $driver_terms->value ?? ""; ?>
        </textarea>
    </div>

    <div class="form-group">
        <input type="submit" class="btn btn-primary" value="Save">
    </div>

</div>

</form>
            </div>
         </div>
      </div>
   </div>
</div>
<script src="<?php echo base_url();?>assets/js/validation.js"></script>
<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
	<script>
   // CKEDITOR.replace('description');
   CKEDITOR.replace('customer_terms');
CKEDITOR.replace('driver_terms');
</script>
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

$(function() {
setTimeout(function() { $("#hideDiv").fadeOut(1500); }, 3000)

})
</script>
<?php  include"includes/admin-footer.php";  ?>
<style type="text/css">


.alert.success {background-color: #04AA6D;}
.alert.info {background-color: #2196F3;}
.alert.warning {background-color: #ff9800;}

.alert {
  padding: 20px;
  background-color: #f44336;
  color: white;
  opacity: 1;
  transition: opacity 0.6s;
  margin-bottom: 15px;
}

</style>