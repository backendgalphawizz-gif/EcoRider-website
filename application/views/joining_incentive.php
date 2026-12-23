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
      <h3 class="text-themecolor"> Add Joining Incentive & List</h3>
   </div>
   <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
         <li class="breadcrumb-item">Cabs</li>
         <li class="breadcrumb-item active">Add Joining Incentive & List</li>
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
       

		 <div class="row">
                    <div class="col-12 bottom_pagination">
                        <div class="card">
                            <div class="card-body">
                               <div class="table-responsive m-t-40">
                                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
												<th> Id </th>
												<th>Days</th>
                                                <!-- <th>Incentive End Date</th> -->
                                                <th>Trips</th>
                                                <th>Amount</th>
                                                <th>Vehicle Type</th>
                                                <th>Status</th>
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
											<!-- <td class="center"> <?php echo $car_dtls->end_date;?></td> -->
                                            <td class="center"> <?php echo $car_dtls->trips;?></td>

                                            <td class="center"> <?php echo $car_dtls->amount;?></td>
                                          
                                            <?php if($car_dtls->vehicle_type==1){?>
                                                
                                                <td class="center"> 

                                                Bike
                                                
                                            </td>
                                                <?php } else {?>
                                                    <td class="center"> 

Car

</td>
                                                    <?php } ?>
                                            <!-- <?php echo $car_dtls->vehicle_type;?> -->
                                        
                                            <td class="center">  
													<?php   
                   $table='joining_bonus';
                    $field='is_active';
                    $idField='id';
                    $urls = base_url('admin/updateStatus1');

                    if($car_dtls->is_active=='1'){
                      $succ_msg="Deactivated";
                      ?>
                     <a class="btn btn-primary waves-effect" href="javascript:void(0);" onclick="sweetalert('<?= $car_dtls->id?>','<?= $car_dtls->is_active ?>','<?= $urls?>', '<?= $table ?>',' <?= $field ?>', '<?= $succ_msg ?>', '<?= $idField ?>');" title="Active">Active</a>
                  <?php   }else{ 
                         $succ_msg='Activated';
                  	?>
                      
                     <a class="btn btn-danger waves-effect" href="javascript:void(0);" onclick="sweetalert('<?= $car_dtls->id?>','<?= $car_dtls->is_active ?>','<?= $urls?>', '<?= $table ?>',' <?= $field ?>', '<?= $succ_msg ?>', '<?= $idField ?>');" title="Deactive">Deactive</a>
                 <?php   }
                    ?></td>

											 <td class="center"><a title ="Update" href="<?php echo base_url();?>admin/edits_inc_joi/<?php echo $car_dtls->id;?>">
											 	
											<i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;<!-- <a href="#" title="<?php echo $car_dtls->id;?>" class="delete"><i class="fa fa-trash-o "></i>
                                                    </a>  -->											</td> 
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
<link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-1.9.1.min.js"></script>

 <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
<script type="text/javascript">



function sweetalert(ids, status, urls, table, field, suc_msg,idField='') {
  var suc_msg = (suc_msg!='') ? suc_msg : '';    

    swal({
        title: "Do you want to change status?",
        type: "warning",
        showCancelButton: true,
        cancelButtonText: "Cancel",
        confirmButtonColor: "#DD6B55",
        confirmButtonText: "Yes change it",
        closeOnConfirm: false,
    }, function() {
        if(status =='1'){
          swal("Deactive!", "Joining Incentive status has been inactivated.", "success");
        }else{
           swal("Active!", "Joining Incentive status has been activated.", "success");
        }
    // swal(suc_msg, 'Status change success', 'Success');
    var formData = {
            'ids': ids,
            'status': status,
            'idField': idField,
            'table': table,
            'field': field,
        };
        $.ajax({
            type: 'POST',
            url: urls,
            dataType: 'json',
            async: false,
            data: formData,
            success: function(data) {
        if (data.isSuccess == true) {
                   window.location.href = window.location.href;
                } else {
                    // failed condition code here
                }
            },
        });
    });
}


</script>

<script>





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

 
<style>

	</style>