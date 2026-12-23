<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Eligible Joining BONUS</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">Eligible</li>
                        <li class="breadcrumb-item active">View All</li>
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
                    <div class="col-12 bottom_pagination">
                        <div class="card">
                            <div class="card-body">
                               <div class="table-responsive m-t-40">
                                    <table id="example232" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
												<th>Id</th>
                                                <th>Driver Name</th>
                                                <th>Type</th>
                                                <th>Amount Credit</th>
                                                <th>Date</th>
                                                <th>Status</th>
												
                                            </tr>
                                        </thead>
                                       <?php $userdetails =array();
										$query1 = $this->db->query("SELECT * FROM  wallet_transaction 
                                            join driver_details on driver_details.id=wallet_transaction.driver_id 
                                            left join  car_categories on driver_details.car_type=car_categories.id
                                            where wallet_transaction.incentive_bounus_status='1' ORDER BY wallet_transaction.date_added DESC");
										$places  = $query1->result_array('places');
                                
										?>
										<tbody>
										<?php  if(isset($places) && $places!=null){ ?>
										<?php foreach($places  as $row1){
                                           // print_r($row1);die;
                                            ?>
											<tr class="odd gradeX" >
                                            <td class="center"> <?php echo $row1['driver_id'];?></td>      
                                                <td class="center"> <?php echo $row1['user_name'];?>,<?php echo $row1['phone'];?></td>
												<td class="center"> <?php echo $row1['car_type'];?></td>
                                                <td class="center"> <?php echo $row1['balance'];?></td>      
                                                <td class="center" > <?php echo $row1['date_added'];?></td>      
                                                <td class="center"> Complete</td>                                           
												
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
			var r = confirm("Are you sure want to delete the Places ");
			if (r == true) {
				var th=$(this);			
				var id = $(this).attr('title');				
				$.ajax({
					url:'<?php echo base_url();?>admin/delete_places',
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
