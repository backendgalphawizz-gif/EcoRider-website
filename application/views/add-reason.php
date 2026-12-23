<?php 

include "includes/admin_header.php";  ?>

    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css" />
    
<script src="<?php echo base_url();?>assets/jquery-timepicker-min.js"></script>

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
      <h3 class="text-themecolor"> Cancel Ride Reason & List</h3>
   </div>
   <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
         <li class="breadcrumb-item">Cabs</li>
         <li class="breadcrumb-item active">Cancel Ride Reason & List</li>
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
					<form role="form" id="SignupForm" method="post" action="<?php echo base_url('admin/add_join_incentive');?>" enctype="multipart/form-data">
						<div class="col-md-8">
					
							<div class="form-group">
								<label>Start Date</label>
								<input name="reason" type="text" class="form-control" required>
								<input name="type" type="hidden" value="Driver" class="form-control" required >
								<input name="type" type="hidden" value="Driver" class="form-control" required >
							</div>


                            


                          
							<div class="form-group">
								<input type="submit" class="btn btn-primary" value="Save">
							</div>
						</div>
					</form>
					
				</div>
               
            </div>
         </div>

		 <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                               <div class="table-responsive m-t-40">
                                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
												<th> Id </th>
												<th>Incentive Start Date</th>
                                                <th>Incentive End Date</th>
                                                <th>Trips</th>
                                                <th>Amount</th>
                                               <th>Action</th>  
									
												
                                            </tr>
                                        </thead>
                                        <?php $userdetails =array();
										/*$query1 = $this->db->query("SELECT * FROM driver_details dd left JOIN driver_login dl on dd.id=dl.driver_details_id order by dl.driver_login_id DESC");
										$car_details  = $query1->result_array('driver_details');*/

										$query1 = $this->db->query("SELECT * FROM joining_bonus order by id DESC");
										$car_details  = $query1->result();

                                     
										?>
										<tbody>
										<?php  $i=0;
										if(isset($car_details) && $car_details!=null){
										foreach($car_details as $car_dtls){ 
										
                                        

										
											$i++; ?>
										<tr class="odd gradeX" >
											<td class="center"> <?php echo $i;?></td>
											<td class="center"> <?php echo $car_dtls->start_date;?></td>
											<td class="center"> <?php echo $car_dtls->end_date;?></td>
                                            <td class="center"> <?php echo $car_dtls->trips;?></td>

                                            <td class="center"> <?php echo $car_dtls->amount;?></td>

											 <td class="center"><a href="<?php echo base_url();?>admin/edits_inc_joi/<?php echo $car_dtls->id;?>">
											<i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;<a href="#" title="<?php echo $car_dtls->id;?>" class="delete"><i class="fa fa-trash-o "></i>
                                                    </a> 											</td> 
										</tr>
										 <?php } 
										}else{ ?>
										<tr class="odd gradeX"> 
											<td class="center" colspan="6">No data available. </td>
										</tr>		
										<?php  	} ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
					</div>
				</div>
      </div>
   </div>
</div>
 
<script src="<?php echo base_url();?>assets/js/validation.js"></script>



<script>
$("#SignupForm").validate({
	rules: {
		car_type: "required",
		name: "required",
	}
});





$(document).on('click',"#example23 .delete",function(){
var r = confirm("Are you sure want to delete the Incentive details ");
if (r == true) {
var th=$(this);			
var id = $(this).attr('title');
	$.ajax({
	url:'<?php echo base_url();?>admin/delete_inc_joi',
	type:'post',
	data:{'id':id},
	success:function(cancel){
		console.log(cancel);
		if(cancel==1){
			th.hide();
			location.reload();
		}
		else{
			alert("Error: Record Not Deleted.");
		}
		}
	});  								
}
});	
	
 
</script>


  <!-- <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script> -->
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
<style>

	</style>