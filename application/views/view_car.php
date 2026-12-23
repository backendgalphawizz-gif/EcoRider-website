<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor"> Car Details</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">Cars</li>
                        <li class="breadcrumb-item active">View All</li>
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
												
												<th>Car Type</th>
												<th>Car Image</th>
												<th>Status</th>
												<th>Action</th>
                                            </tr>
                                        </thead>
                                        <?php $userdetails =array();
										$query1 = $this->db->query("SELECT * FROM driver_details dd left JOIN driver_login dl on dd.id=dl.driver_details_id where dl.is_online=1 order by dl.driver_login_id DESC");
										$userdetails  = $query1->result_array('driver_details');
										?>
										<tbody>
										<?php  $i=0;
										if(isset($car_details) && $car_details!=null){
										foreach($car_details as $car_dtls){ $i++; ?>
										<tr class="odd gradeX" >
											<td class="center"> <?php echo $car_dtls->car_type;?></td>
											<td class="center"> <img src="<?php echo $car_dtls->car_image;?>" width="100" height="100"  /></td>
											<td class="center"> <?php echo $car_dtls->status;?></td>
											<td class="center"><a href="<?php echo base_url();?>admin/edit_car/<?php echo $car_dtls->id;?>">
											<i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;<a href="#" title="<?php echo $car_dtls->id;?>" class="delete">
											<i class="fa fa-trash-o "></i></a>
											</td>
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
	var r = confirm("Are you sure want to delete the user details ");
	if (r == true) {
		var th=$(this);			
		var id = $(this).attr('title');
		$.ajax({
			url:'<?php echo base_url();?>admin/car_delete',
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
