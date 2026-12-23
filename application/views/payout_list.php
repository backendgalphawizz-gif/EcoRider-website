<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Payout Payment</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">TD</li>
                        <li class="breadcrumb-item active">Payout Payment</li>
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
                       <div class="table-responsive m-t-40">

                                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
												<th>Id</th>
												<th>Driver Name</th>
												<th>Amount</th>
												<th>Action</th>
											
												
                                            </tr>
                                        </thead>
										<tbody>
												
										<?php  
										
										$amount=0;
										if(!empty($list)){
											
											?>
										<?php $i=1;foreach($list as $row1){	

                              

                                    
$amount += $row1->paid_amount;

										
											
			
											?>
											<tr class="odd gradeX" >
												<td class="center"> <?php echo $i;?></td>
												<td class="center"> <?php echo $row1->user_name;?></td>
												<td class="center"> <?php echo $row1->paid_amount1;?></td>
                                                <td class="center"><a href="<?php echo base_url();?>admin/view_earning_driver/<?php echo $row1->assigned_for;?>/<?php echo $new;?>">
											<i class="fa fa-eye"></i></a>
                                                   
											</td>
												
											</tr>
											
										  <?php $i++; } 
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
