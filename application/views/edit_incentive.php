<?php 

include "includes/admin_header.php";  ?>

      <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css" />
<style>
.btn-group label {
    color: #000000 !important;
    margin-bottom: 0px;
}
	label {
    display: block;}
    button.multiselect.dropdown-toggle.btn.btn-default {
    width: 550px !important;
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
					<form role="form" id="SignupForm" method="post" action="<?php echo base_url('admin/edit_incentive');?>" enctype="multipart/form-data">
						<div class="row">
						<div class="col-md-6">
					
							<div class="form-group">
								<label>Start Date</label>
								<input name="start_date" id="datepicker"  type="date" class="form-control " required value="<?= $inc['start_date']?>" onclick="test1(this);">
								<input name="id" type="hidden" class="form-control " required value="<?= $inc['id']?>">
							</div>
						</div>
						<div class="col-md-6">
                            <div class="form-group">
								<label>From Date</label>
								<input name="end_date" type="date" id="datepicker1" class="form-control " required value="<?= $inc['end_date']?>" onclick="test12(this);">
							</div>
						</div>
						<div class="col-md-6">

                            <div class="form-group">
								<label>Trips</label>
								<input name="trips" type="number" min="1" class="form-control " required value="<?= $inc['trips']?>">
							</div>
						</div>
						<div class="col-md-6">
                            <div class="form-group">
								<label>Amount</label>
								<input name="amount" type="number" min="1" class="form-control " required value="<?= $inc['amount']?>">
							</div>
						</div>


						<div class="col-md-6">
                        <div class="form-group ">
                            <label>Select Vehicle</label>
                            <select class="form-control"  style="width: 100%;" name="vehicle_type">
                                <option value='1' <?= (isset($inc['vehicle_type']) && $inc['vehicle_type'] =='1' )? 'selected' : "" ?>>Bike</option>
                                 <option value='2' <?= (isset($inc['vehicle_type']) && $inc['vehicle_type'] =='2' )? 'selected' : "" ?>>Car</option>
                            </select>
                        </div>
                    </div>

						<div class="col-md-6">
                            <div class="form-group">
								<label>Driver</label>
							
						

                            <?php 
                            // $query1 = $this->db->query("SELECT * FROM driver_details dd ");
                            // $driver_details  = $query1->result_array('driver_details');

                            $query1 = $this->db->query("SELECT *,driver_details.id as driver_id FROM  wallet_transaction join driver_details on driver_details.id=wallet_transaction.driver_id where wallet_transaction.incentive_bounus_status='1' group by wallet_transaction.driver_id ");
                            $driver_details  = $query1->result_array('driver_details');
           
                      $driver_id = explode(",",$inc['driver_id']);
                        
                            ?>
                            <select  name="driver_id[]" class=" des form-control"  id="multiselect" multiple>
                        

 <?php foreach ($driver_details as $diver){ ?>

    <option value="<?php echo $diver['id']?>" <?php if (in_array($diver['id'], $driver_id)) echo 'selected="selected"'; ?>><?php echo $diver['user_name']?>(<?php echo $diver['phone']?>)</option>
     <?php  } ?>
  </select> 

  </div>
</div>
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


<?php  include"includes/admin-footer.php";  ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.min.js"></script>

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
<script src="<?php echo base_url(); ?>assets/js/validation.js"></script>
<script type="text/javascript">
      $(document).ready(function() {  
         $("#cartype").on('change', function() {

    
        var level = $(this).val();
        if(level){
            $.ajax ({                
                type: 'GET',
                url: '<?php echo base_url(); ?>admin/getCategory/'+level,
                success: function(data){

                
                var obj = JSON.parse(data); 
                    if(obj.length>0){
                        $("#selectmodel option").remove();
                        $('#selectmodel').append("<option value='' >Select Model</option>");
                        for(var i=0; i<obj.length; i++){
                        $('#selectmodel').append("<option value='"+obj[i].id +"' >"+obj[i].    car_model+"</option>");
                        }
                    }else{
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

    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();

    var minDate = year + '-' + month + '-' + day;    
    $('#datepicker').attr('min', minDate);
}
window.test12 = function(e) {

    
    var dtToday = new Date();

    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();

    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();

    var minDate = year + '-' + month + '-' + day;    
    $('#datepicker1').attr('min', minDate);
}

  </script>
