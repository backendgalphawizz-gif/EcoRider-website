<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Airport Transfer</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">TD</li>
                        <li class="breadcrumb-item active">Airport Transfer</li>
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
								   <?php $cabdetails =  array();
									$query = $this->db->query(" SELECT * FROM `settings` order by id DESC ");
									$row = $query->row('settings');
									$mesr = $row->measurements;
									$query1 = $this->db->query("SELECT * FROM  cabdetails WHERE transfertype='Airport Transfer' ORDER BY id DESC");
									$cabdetails = $query1->result_array('cabdetails');
									?>
                                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
												<th>Taxi</th>
												<th colspan="2">Intial <?php echo $mesr;?><br>
												(To / From)</th>
												<th colspan="2">Intial Rate<br>
												(To / From)</th>
												<th colspan="2">Standard Rate<br>
												(To / From)</th>
												<th>Time</th>
												<th>Action</th>
                                            </tr>
                                        </thead>

										<tbody>
										<?php  if(isset($cabdetails) && $cabdetails!=null){ ?>
										<?php foreach($cabdetails  as $row1){    ?>
											<tr class="odd gradeX" >
												<td class="center"> <?php echo $row1['cartype'];?></td>
												<td class="center"> <?php echo $row1['intialkm'];?></td>
												<td class="center"> <?php echo $row1['fromintialkm'];?></td>
												<td class="center"> <?php echo $row1['intailrate'];?></td>
												<td class="center"> <?php echo $row1['fromintailrate'];?></td>
												<td class="center"> <?php echo $row1['standardrate'];?></td>
												<td class="center"> <?php echo $row1['fromstandardrate'];?></td>
												<td class="center"> <?php if($row1['timetype']=='day'){ echo'Day(6:00AM-10:00PM)';}else{ echo'Night(10:00PM-6:00AM)';}?></td>
												<td class="center"><a href="<?php echo base_url();?>index.php/admin/edit_airport_taxi?idtaxi=<?php echo $row1['id'];?>" > <i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;<a href="#" title="<?php echo $row1['id'];?>" class="delete"><i class="fa fa-trash-o "></i></a></td>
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
					$(".editbook").html('<p class="error">Error!!! </p>');
					setTimeout(function(){$(".editbook").hide(); }, 3000);
				}
			}
		});  								
	}
				   
});				
});
</script>
<?php  include"includes/admin-footer.php";  ?>
