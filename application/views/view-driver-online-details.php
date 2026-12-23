<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Driver Details </h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">DM</li>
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
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                               <div class="table-responsive m-t-40">
                                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
												<th>Username</th>
												<th>Phone</th>
												<th>Status</th>
												<th>Car No</th>
                                            </tr>
                                        </thead>
                                        <?php $userdetails =array();
										$query1 = $this->db->query("SELECT * FROM driver_details dd left JOIN driver_login dl on dd.id=dl.driver_details_id where dl.is_online=1 order by dl.driver_login_id DESC");
										$userdetails  = $query1->result_array('driver_details');
										?>
										<tbody>
										<?php  if(isset($userdetails) && $userdetails!=null){ ?>
										<?php foreach($userdetails  as $row1){	?>
											<tr class="odd gradeX" >
												<td class="center"> <?php echo $row1['user_name'];?></td>
												<td class="center"> <?php echo $row1['phone'];?></td>
												<td class="center"> <?php echo $row1['status'];?></td>
												 <td class="center"> <?php echo $row1['car_no'];?></td>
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
$(document).on('click',"#example23 .assess",function(){
	var r = confirm("Are you sure want to Approval");
	if (r == true) {
		var th=$(this);			
		var id = $(this).attr('title');								
		$.ajax({
			url:'<?php echo base_url();?>admin/approval_driver',
			type:'post',
			data:{'id':id},
			success:function(cancel){
				console.log(cancel);
				if(cancel==1){
				  th.hide();
				  location.reload();
				}
				else{
				   alert("Error: Status Not Updated.");
				}
			}
		});  								
	}
});				   
		
$(document).on('click',"#example23 .delete",function(){
var r = confirm("Are you sure want to delete the driver details ");
if (r == true) {
	var th=$(this);			
	var id = $(this).attr('title');
	$.ajax({
		url:'<?php echo base_url();?>admin/delete_driver',
		type:'post',
		data:{'id':id},
		success:function(cancel){
		console.log(cancel);
			if(cancel==1){
				th.hide();
				location.reload();
			}else{
				alert("Error: Record Not Deleted.");
			}
		}
	});  								
}
});	

});	
</script>
<?php  include"includes/admin-footer.php";  ?>
