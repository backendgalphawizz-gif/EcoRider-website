<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor"> Hourly Rental Transfer Details</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">VBD</li>
                        <li class="breadcrumb-item active">Assign Driver</li>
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
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                               <div class="table-responsive m-t-40">
                                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <?php	$userdetails =array();
								$query = $this->db->query(" SELECT * FROM `settings` order by id DESC ");
								$row = $query->row('settings');
						
								$str = $row->currency;
								$s = explode(',',$str);
								$paypal =$row->paypal_option;
								$s="";
								if($paypal=='PayPal'){
								$s = "and item_status='Completed'";
								}
								 // $query1 = $this->db->query("SELECT * FROM  bookingdetails WHERE purpose='Hourly Rental' and status='Booking' and (item_status='Completed' or item_status='')  ORDER BY id DESC");
								$query1 = $this->db->query("SELECT * FROM  bookingdetails WHERE purpose='Hourly Rental' and status='Booking' and assigned_for='0' and item_status='Completed' ORDER BY id DESC");
								$userdetails  = $query1->result_array('userdetails')
								?>
                                
                                    <thead>
                                        <tr>
											<th>ID</th>
											<th>From</th>
											<th>Date</th>
											<th>Status</th>
											<th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                     <?php  if(isset($userdetails) && $userdetails!=null){ ?>
									 <?php   foreach($userdetails as $row1){  ?>
										<tr class="odd gradeX" >
                                            <td class="center"> <?php echo $row1['uneaque_id'];?></td>
                                            <td class="center"> <?php echo $row1['pickup_area'];?></td>
                                            <td class="center"> <?php echo $row1['pickup_date'];?></td>
                                            <td class="center"> <?php echo $row1['status'];?></td>
                                            <td class="center"><a href="<?php echo base_url();?>admin/edit_hourly?id5=<?php echo $row1['id'];?>"><i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;<a href="#" title="<?php echo $row1['id'];?>" class="delete"><i class="fa fa-trash-o "></i></a></td>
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
				alert("Error: Record Not Deleted.");
			}
		}
	});  								
}
});	
});	
</script>
<?php  include"includes/admin-footer.php";  ?>
