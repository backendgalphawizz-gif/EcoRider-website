<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Outstation Transfer Details</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">VBD</li>
                        <li class="breadcrumb-item active">Assigned Driver</li>
                    </ol>
                </div>
                <div>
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
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                               <div class="table-responsive m-t-40">
                                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
												<th>ID</th>
												<th>From</th>
												<th>To</th>
												<th>Date</th>
												<th>Status</th>
												<th>Action</th>
                                            </tr>
                                        </thead>
                                         <?php $userdetails =array();
											$query = $this->db->query(" SELECT * FROM `settings` order by id DESC ");
											$row = $query->row('settings');

											$str = $row->currency;
											$s = explode(',',$str);
											$paypal =$row->paypal_option;
											$s="";
											if($paypal=='PayPal'){
											$s = "and item_status='Completed'";
											}
											// $query1 = $this->db->query("SELECT * FROM  bookingdetails WHERE purpose='Outstation Transfer'  and (status='Processing' or status='Complete') and (item_status='Completed' or item_status='')  ORDER BY id DESC");

											$query1 = $this->db->query("SELECT * FROM  bookingdetails WHERE purpose='Outstation Transfer' and assigned_for >'0' ORDER BY id DESC");
											$userdetails = $query1->result_array('userdetails');
											?>
										<tbody>
										<?php  if(isset($userdetails) && $userdetails!=null){ ?>
										<?php  foreach($userdetails as $row1){  ?>
										<tr class="odd gradeX" >
                                            <td class="center"> <?php echo $row1['uneaque_id'];?></td>
                                            <td class="center"> <?php echo $row1['pickup_area'];?></td>
                                            <td class="center"> <?php echo $row1['drop_area'];?></td>
                                            <td class="center"> <?php echo $row1['pickup_date'];?></td>
                                            <td class="center"> <?php echo $row1['status'];?></td>
                                            <td class="center"><a href="#" class='status2'title="<?php echo $row1['id'];?>"><?php if($row1['status']!='Complete'){echo'<i class="fa fa-check-square-o"></i>';}?></a>&nbsp;&nbsp;<a href="#" title="<?php echo $row1['id'];?>" class="delete"><i class="fa fa-trash-o "></i></a></td>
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
<script>
$(function () {
$(document).on('click',"#example23 .status2",function(){
	var r = confirm("Are you sure want to change the Status");
	if (r == true) {
		var th=$(this);			
		var id = $(this).attr('title');								
		$.ajax({
			url:'<?php echo base_url();?>admin/bookingstatus',
			type:'post',
			data:{'id':id},
			success:function(cancel){
				console.log(cancel);
				if(cancel==1){
				  th.hide();
				  location.reload();
				}
				else{
				 alert("err");
				}
			}
		});  								
	}
});		
$(document).on('click',"#example23 .delete",function(){
var r = confirm("Are you sure want to delete the Booking details ");
if (r == true) {
		var th=$(this);			
		var id = $(this).attr('title');
		
		
		$.ajax({
			url:'<?php echo base_url();?>admin/bookingdelete',
			type:'post',
			data:{'id':id},
			success:function(cancel){
				console.log(cancel);
				if(cancel==1){
					th.hide();
					location.reload();
				}
				else{
				  alert("err");
				 }
			}
		});  								
	}				   
});	
});	
</script>
<?php  include"includes/admin-footer.php";  ?>
