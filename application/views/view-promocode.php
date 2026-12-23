<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor"> Promo Code Details</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">PM</li>
                        <li class="breadcrumb-item active">View All</li>
                    </ol>
                </div>
                
            </div>

			<?php 
			
			date_default_timezone_set("Asia/Calcutta");

                
			$current_date=date("Y-m-d");

			$current_time=date("H:i:s");
		  //  print_r($current_time);die;
	 
			$sql_clos = $this->db->query("SELECT *, CASE WHEN ('".$current_date."' BETWEEN rest.startdate AND rest.enddate ) THEN 'Open' ELSE 'CLOSED' END as final_status FROM promocode as rest");
			$clo =    $sql_clos->result_array();
		
		
			foreach ($clo as $row_up) {

				
				if ($row_up['enddate'] >= date("Y-m-d")) {
				  
			 
					if ($row_up['final_status'] == "CLOSED") {

						$sta = array("status" => 0);
						$whr = array("id" => $row_up['id']);
						$this->db->where($whr);
						$this->db->update("promocode", $sta);
						
						
					}
					if ($row_up['final_status'] == "Open") {

						$sta = array("status" => 1);
						$whr = array("id" => $row_up['id']);
						$this->db->where($whr);
						$this->db->update("promocode", $sta);
						//print_r($this->db->last_query());die;

					}
				}
				else{

                    $sta=array("status"=>0);
                    $whr=array("id"=>$row_up['id']);
                    $this->db->where($whr);
                    $this->db->update("promocode",$sta);


                    }
			}
		  
			?>
			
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
                	<div class="editbook"></div>
                    <div class="col-12 bottom_pagination">
                        <div class="card">
                            <div class="card-body">
							<?php  if(isset($error)){ echo $error; }
      echo $this->session->flashdata('message'); 
      echo $this->session->flashdata('success_req'); 
       echo $this->session->flashdata('error');
  ?>
                               <div class="table-responsive m-t-40">
                                    <table id="example23" class="display nowrap tablePadding table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
												<th>Promo Code</th>
												<th>Message</th>
												<th>Type</th>
												<th>Amount</th>
												<th>Vehicle Type</th>
												<th>Min Booking Amount</th>
												<th>Max Booking Amount</th>
												<th>No of Uses</th>
												<th>Start Date</th>
												<th>End Date</th>
												<th>Status</th>
												<th>Action</th>
                                            </tr>
                                        </thead>
                                        <?php $promocode = array();
										 $query1 = $this->db->query("SELECT * FROM  promocode ORDER BY id DESC");
										 $promocode =  $query1->result_array('promocode ');
										 ?>
										<tbody>
										<?php  if(isset($promocode) && $promocode!=null){ ?>
										<?php foreach($promocode as $row1){	?>
											<?php 	if($row1['status'] == 1){ $status = "Active"; }else{  $status = "Inactive"; }   ?>
											<tr class="odd gradeX" >
												<td class="center"> <?php echo $row1['promocode'];?></td>
												<td class="center"> <?php echo $row1['message'];?></td>
												<td class="center"> <?php echo $row1['type'];?></td>
												<td class="center"> <?php echo $row1['amount'];?></td>

												<td class="center">

												<?php 
												if($row1['vehicle_type']=='1')
												{
												?>
												Bike
												<?php } else{?>
													Car
													<?php } ?>

												</td>

												<td class="center"> <?php echo $row1['min_order_amount'];?></td>

												<?php 
												if(!empty($row1['max_order_amount']))
												{
												?>
												<td class="center"> <?php echo $row1['max_order_amount'];?></td>
												<?php } else{?>

												<td class="center">-</td>
													<?php } ?>
													<td class="center"> <?php echo $row1['no_users'];?></td>

												<td class="center"> <?php echo date("d-m-Y ", strtotime($row1['startdate']));?></td>
												<td class="center"> <?php echo date("d-m-Y ", strtotime($row1['enddate']));?></td>
												<td class="center"> <?php echo $status;?></td>
												<td class="center"><a href="<?php echo base_url();?>admin/edit_promocode?idp=<?php echo $row1['id'];?>"> <i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;<a href="#" title="<?php echo $row1['id'];?>" class="delete"><i class="fa fa-trash-o "></i></a></td>

												
												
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
	var r = confirm("Are you sure want to delete the Promo Code ");
	if (r == true) {
		var th=$(this);			
		var id = $(this).attr('title');
		
		$.ajax({
			url:'<?php echo base_url();?>admin/promo_delete',
			type:'post',
			data:{'id':id},
			success:function(cancel){
				$(".editbook").show();
				console.log(cancel);
				if(cancel==1){
					$(".editbook").html('<p class="success">Delete Successfully</p>');
					setTimeout(function(){$(".editbook").hide(); }, 1500);
					th.hide();
				  location.reload();
				}
				else{
					$(".editbook").html('<p class="error">Error </p>');
						setTimeout(function(){$(".editbook").hide(); }, 1500);
					}
			}
		});  								
	}		   
});				
});
</script>
<?php  include"includes/admin-footer.php";  ?>
