<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Package Details</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">PM</li>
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
												<th>No</th>
												<th>Package</th>
												<th>Pick Point</th>
												<th>Action</th>
                                            </tr>
                                        </thead>
										<?php $i=0; ?>										
										<tbody>
										<?php  if(isset($package) && $package!=null){ ?>
										<?php foreach($package as $packg){ $i++;  	?>
											<tr class="odd gradeX" >
												<td class="center"> <?php echo $i;?></td>
												<td class="center"> <?php echo $packg->package;?></td>
												<td class="center"> <?php echo $packg->pick_point;?></td>
												<td class="center"><a href="<?php echo base_url();?>admin/edit_view_round_car/<?php echo $packg->id;?>">
												<i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;<a href="#" title="<?php echo $packg->id;?>" class="delete">
												<i class="fa fa-trash-o "></i></a></td>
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
			url:'<?php echo base_url();?>admin/round_package_delete',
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
