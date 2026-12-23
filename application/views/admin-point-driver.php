<?php include "includes/admin_header.php";  ?>

 <?php 
$userdetails = array();
$query = $this->db->query(" SELECT * FROM `settings` order by id DESC ");
$row = $query->row('settings');

$str = $row->currency;
$s = explode(',',$str);
$paypal =$row->paypal_option;
$s="";

 // $query1 = $this->db->query("SELECT * FROM  bookingdetails WHERE purpose='Point to Point Transfer'  and (status='Processing' or status='Complete') OR (item_status='Completed' or item_status='')  ORDER BY id DESC");
$qry = "SELECT b.*,u.id as user_id,u.mobile as userphone,
            (select user_name from driver_details d where d.id=b.assigned_for) as driver_name 
    FROM  bookingdetails b
        LEFT JOIN userdetails u ON u.id = b.user_id
   
    WHERE booking_type='schedule'";

$qry .= " ORDER BY b.id DESC";
$query1 = $this->db->query($qry);
$userdetails = $query1->result_array('userdetails');

?>	
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Schedule Booking List </h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">VBD</li>
                        <li class="breadcrumb-item active">Assigned Driver</li>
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
                <div class="row admin_pointnew">
                	<div class="panel-heading"> <!-- /.box-header -->
        <?php
          if(($this->session->flashdata('item'))) {
            $message = $this->session->flashdata('item'); ?>
            <div id="mess" class="<?php echo $message['class'];?>"><?php echo $message['message']; ?></div>
        <?php } ?>
      </div>
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                               <div class="table-responsive m-t-40">
                                    <table id="point_booking" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                               
												<!-- <th>SR.No</th> -->
												<th>Trip Id</th>
												<th>Customer</th>
												<!-- <th>Mobile No.</th> -->
												<th>From</th>
												<th>To</th>
												<th>Date</th>
												<th>Booking Type</th>
												<th>Surge Amount</th>
												<th>Status</th>
												<th>Cab Type</th>
												
												<th>Reason</th>
												<th>Booking Date/Time</th>
												<th>Driver</th>
												<th>Action</th>
                                            </tr>
                                        </thead>									
                                        <tbody>
									<?php  if(isset($userdetails) && $userdetails!=null){ ?>
									<?php	$i=1; foreach($userdetails as $row1){ ?>
										<tr class="odd gradeX" >
											<!-- <td class="center"> <?php echo $i;?></td> -->
											<td class="center"> <?php echo $row1	['uneaque_id'];?></td>
											<td class="center"> <?php echo $row1['username'];?></td>
											<!-- <td class="center"> <?php echo $row1['userphone'];?></td> -->
											<td class="center "><div class="break-row" title="<?php echo $row1['pickup_address'];?>"> <?php echo substr($row1['pickup_address'],0,15);?></div></td>
											<td class="center "> <div class="break-row" title="<?php echo $row1['drop_address'];?>"><?php echo substr($row1['drop_address'],0,15);?></div></td>
											<td class="center"> <?php echo $row1['pickup_date'];?></td>
											<td class="center"> <?php echo $row1['booking_type'];?></td>
											<td class="center"> <?php echo $row1['surge_amount'];?></td>
											<td class="center"> <?php if($row1['accept_reject']==3){
												echo "Completed";
											}else if($row1['accept_reject']==0){
											 echo "Pending";
											}else if($row1['accept_reject']==4){
											 echo "User Cancel Ride";
											}else if($row1['accept_reject']==5){
											 echo "Driver Cancel Ride";
											}?></td>
											<td class="center"> <?php echo $row1['taxi_type'];?></td>
											<td class="center"> <?php echo $row1['reason']; ?></td>
											<td class="center"> <?php echo date("d-m-Y ", strtotime($row1['created_date']));?> <?php echo $row1['booking_time'];?></td>



											
											<td class="center"> <?php echo $row1['driver_name'];?></td>
											<td class="center">
											<!-- <?php if($row1['status']!='Complete'){ ?>
											<a href="#" class='status2' title="Status">
												<i class="fa fa-check-square-o"></i>
											</a>
											<?php }else{ echo '<i class="fa fa-check" title="Completed"></i>';}?> -->
											<!-- <a title="Delete" href="javascript:void(0);" title="<?php echo $row1['id'];?>" class="delete"><i class="fa fa-trash-o "></i></a> -->
											 <!-- <a href="<?php echo base_url();?>admin/bookingdelete/<?php echo $row1['id'];?>" title="Delete"   onclick="return confirm('Are you sure delete?')"><i class="fa fa-trash-o "></i>
                                                    </a> -->
											<!-- <a title="Invoice" href="<?php echo base_url('admin/invoice')."?id=".$row1['id']; ?>" target="_blank" class='' title="<?php echo $row1['id'];?>">
											<i class="fa-solid fa-file-invoice fa-lg"></i>
											</a> -->

											<?php 
                                            
                                            if ($row1['accept_reject'] == '4' || $row1['accept_reject'] == '5')
                                            {
                                            ?>
                                                
                                                <a title="view details" href="#" target="_blank" class='' title="<?php echo $row1['id']; ?>">
                                                      <i class="fa-solid fa-users-viewfinder fa-lg"></i>
                                                    </a>
                                                <?php } else{?>
                                                    <a title="view details" href="<?php echo base_url('admin/invoice') . "?id=" . $row1['id']; ?>" target="_blank" class='' title="<?php echo $row1['id']; ?>">
                                                      <i class="fa-solid fa-users-viewfinder fa-lg"></i>
                                                    </a>
                                                    <?php } ?>
											</td>
                                        </tr>
                                       <?php $i++; } 
										 }else{ ?>
										<tr class="odd gradeX"> 
											<td class="text-center" colspan="12">No data available. </td>
										</tr>		
										<?php   } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
					</div>
				</div>
			</div>

			
</script>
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
