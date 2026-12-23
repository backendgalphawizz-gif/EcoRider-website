<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Language Details <a href ="<?php echo base_url();?>admin/add_language"  class="btn btn-success">Add New</a> </h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">Lang</li>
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
												<th>Languages </th>                                           
												<th>Created Date</th>
												<th>Action</th>
                                            </tr>
                                        </thead>
                                        <?php $language_set =array();
										 $query1 = $this->db->query("SELECT * FROM language_set ORDER BY id DESC");
										 $language_set  = $query1->result_array('language_set');
										?>
										<tbody>
										<?php  if(isset($language_set) && $language_set!=null){ ?>
										<?php foreach($language_set  as $row1){	?>
											<tr class="odd gradeX" >
												<td class="center"> <?php echo $row1['languages'];?></td>
												<td class="center"> <?php echo $row1['created_date'];?></td>                                         
												<td class="center"><a href="<?php echo base_url();?>admin/edit_language?idp=<?php echo $row1['id'];?>"> <i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;<a href="#" title="<?php echo $row1['id'];?>" class="delete"><i class="fa fa-trash-o "></i></a></td>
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
			var r = confirm("Are you sure want to delete the Language ");
			if (r == true) {
				var th=$(this);			
				var id = $(this).attr('title');
				$.ajax({
					url:'<?php echo base_url();?>admin/languages_delete',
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
