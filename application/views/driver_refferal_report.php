<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor"> Driver Refferal Details </h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">UM</li>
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
                <?php 

       $sql="Select * from refferal_setting where type ='Driver'";    
    $query = $this->db->query($sql);
    $reffer= $query->row();
    



                ?>

                <div class="row">
                	<?php if ($this->session->flashdata('error_false')) { ?>
        <div class="alert alert-success col-md-12"><center> <?= $this->session->flashdata('error_false') ?> </center></div>
    <?php } ?>
    <?php if ($this->session->flashdata('error_true')) { ?>
    <div class="alert alert-danger col-md-12"><center> <?= $this->session->flashdata('error_true') ?> </center></div>
<?php } ?>
                    <div class="col-12">
       
                        <div class="card">

                            <div class="card-body">
                            	             	<form method="post" action="<?= base_url('admin/update_refferal_setting'); ?>">
  <div class="row">
    <div class="col-sm-6">
  <div class="form-group">
    <label for="text" class="col-form-label">Refferal Amount</label> 
 
      <input id="text" name="refferal_amount" type="number" value="<?= $reffer->refferal_amount?>" class="form-control" required min="0" >
      <input id="hidden" name="type" type="hidden" class="form-control" Value="Driver">
    
  </div></div>
     <!--  <div class="col-sm-6" style="display: none;">
  <div class="form-group">
    <label for="text1" class="col-form-label">Reffer Amount</label> 
 
      <input id="text1" name="reffer_amount" type="number" class="form-control" value="0" required>
  
  </div> 
</div> -->
<div class="col-sm-6">
   <div class="form-group">
    <label for="text1" class="col-form-label">Minimum Booking Reffer & Earn</label> 

      <input id="text1" name="minimum_booking_reffer" type="number" value="<?= $reffer->minimum_booking_reffer?>"class="form-control" required min="0">
  
  </div> 
</div>

    <div class="col-sm-12">
  <div class="form-group">
      <button name="submit" type="submit" class="btn btn-primary">Submit</button>

  </div>
</div>
</div>
</form><!-- 
                               <div class="table-responsive m-t-40">
                                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                               <tr>
												<th>SR. No</th>
												<th>Name</th>
												<th>Mobile No</th>
												<th>Referral Name</th>
												<th>Referral Mobile</th>
												<th>Referral Code</th>
												
                                            </tr>
                                        </thead>
                                        <?php  $i=1; ?>
										<tbody>
										<?php foreach($friends_code as $row1){
                                           $code= $row1['friends_code'];
                                         $sql="Select * from driver_details where referral_code = $code";    
                                            $query = $this->db->query($sql);
                                           $data= $query->row();
										 ?>
										<tr class="odd gradeX" >
											<td class="center"> <?= $i;?></td>
											<td class="center"> <?php echo $row1['user_name'];?></td>
											<td class="center"> <?php echo $row1['phone'];?></td>
											<td class="center"> <?php echo  $data->user_name?></td>
											<td class="center"> <?php echo $data->phone;?></td>
											<td class="center"> <?php echo $code;?></td>
											<!-- <td class="center"><a href="<?php echo base_url();?>admin/edit_user?id2=<?php echo $row1['id'];?>"><i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;<a href="#" title="<?php echo $row1['id'];?>" class="delete"><i class="fa fa-trash-o "></i></a></td> -->
										</tr>
										<?php $i++;	} ?> 
                                        </tbody>
                                    </table>
                                </div> -->
                            </div>
                        </div>
					</div>
				</div>
			</div>
<script>
$(function () {
	
 $(document).on('click',"#example1 .delete",function(){
var r = confirm("Are you sure want to delete the user details ");
if (r == true) {
	var th=$(this);			
	var id = $(this).attr('title');
	$.ajax({
		url:'<?php echo base_url();?>admin/delete',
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