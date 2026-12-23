<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Taxi Details</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">TD</li>
                        <li class="breadcrumb-item active">Outstation Transfer</li>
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
												<th>No</th>
												<th>Taxi</th>
												<th>Package </th>
												<th>Rate (/day )</th>                                        
												<th>Action</th>
                                            </tr>
                                        </thead>
                                        <?php $userdetails =array();
										$query1 = $this->db->query("SELECT * FROM driver_details dd left JOIN driver_login dl on dd.id=dl.driver_details_id where dl.is_online=1 order by dl.driver_login_id DESC");
										$userdetails  = $query1->result_array('driver_details');
										?>
										<tbody>
										<?php  if(isset($taxi_data) && $taxi_data!=null){ ?>
										<?php   $i=0;  foreach($taxi_data as $row1){ 	$i++; ?>
											<tr class="odd gradeX" >
												<td class="center"> <?php echo $i;?></td>
												<td class="center"> <?php echo $row1->cartype;?></td>
												<td class="center"> <?php echo $row1->package_name;?></td>
												<td class="center"> <?php echo $row1->standardrate;?></td>
												<td class="center"> <a href="<?php echo base_url();?>admin/edit_outstation_taxi?idtaxi=<?php echo $row1->cab_id;?>" > <i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;<a href="#" title="<?php echo $row1->cab_id;?>" class="delete"><i class="fa fa-trash-o "></i></a></td>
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
var r = confirm("Are you sure want to delete the Taxi details ");
if (r == true) {
var th=$(this);			
var id = $(this).attr('title');
	$.ajax({
	url:'<?php echo base_url();?>admin/delete_taxi',
	type:'post',
	data:{'id':id},
		success:function(cancel){
			$(".editbook").show();
			console.log(cancel);
			if(cancel==1){
				$(".editbook").html('<p class="success">Delete Successfully</p>');
				setTimeout(function(){$(".editbook").hide(); }, 3000);
				th.hide();
				location.reload();
			}
			else{
				$(".editbook").html('<p class="error">Error!! </p>');
				setTimeout(function(){$(".editbook").hide(); }, 3000);
			}
		}
	});  								
}

});	

});	
</script>
<?php  include"includes/admin-footer.php";  ?>
