<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">User Details </h3>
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
												<th>Sr.no</th>
                                                <th>Username</th>
												<th>Phone</th>
												<th>Email Address</th>
												<th>gender</th>
												<th>Date of Birth</th>
												<th>Model No</th>
                                                <th>Refferal No</th>
												<th>vehicle Type</th>
												<th>vehicle No</th>
                                                <th>vehicle No</th>
												<th>Driving Lic.</th>
												 <th>Aadhar Card</th>
												   <th>Pancard</th>
                                              
                                               
                                                <th>Vehicle Image</th>
												<th>Action</th>
                                            </tr>
                                        </thead>
                                        <?php $user_details =array();
                                        if(!isset($_GET['is_verified'])) {
                                            $_GET['is_verified'] = 0;
                                        }
                                        if(!isset($_GET['is_active'])) {
                                            $_GET['is_active'] = 1;
                                        }
                                        /*$qry = "SELECT * FROM  driver_details where is_active= '".$_GET['is_active']."' ";
                                        if($_GET['is_active'] == 1) {
                                            $qry .= " and is_verified= '".$_GET['is_verified']."'";
                                        }
                                        $qry .= "ORDER BY id DESC";*/
										 //$query1 = $this->db->query("SELECT * FROM  driver_details where is_verified = '".$_GET['is_verified']."' and is_active= '".$_GET['is_active']."' ORDER BY id DESC");

                                         $query1 = $this->db->query("SELECT * FROM `user_details` WHERE 1");
										$user_details  = $query1->result_array('user_details')
										?>
										<tbody>
										<?php  if(isset($user_details) && $user_details!=null){ ?>
										<?php $i=1;foreach($user_details  as $row1){	?>
											<tr class="odd gradeX" >
												<td class="center"> <?= $row1['id'];?></td>
                                                <td class="center"> <?php echo $row1['user_name'];?></td>
                                                
												<td class="center"> <?php echo $row1['phone'];?></td>
									            <td class="center"> <?php echo $row1['email'];?></td>
									                <td class="center"> <?php echo $row1['gender'];?></td>
									                    <td class="center"> <?php echo $row1['date_of_birth'];?></td>
                                                <td class="center"> <?php echo $row1['referral_code'];?></td>
												<td class="center"> <?php echo $row1['model_no'];?></td>
												<td class="center"> <?php echo $row1['car_type'];?></td>
                                                <td class="center"> <?php echo $row1['car_no'];?></td>
                                                
                                                <td class="center"><img data-enlargable src="<?php echo base_url('api/uploads/customer_profiles')."/".$row1['driving_licence_photo'];?>" alt="Girl in a jacket" width="80" height="80"></td>

                                                <td class="center"><img data-enlargable src="<?php echo base_url('api/uploads/customer_profiles')."/".$row1['pan_card'];?>" alt="Girl in a jacket" width="80" height="80"></td>
                                                 <td class="center"><img data-enlargable src="<?php echo base_url('api/uploads/customer_profiles')."/".$row1['aadhar_card'];?>" alt="Girl in a jacket" width="80" height="80"></td>
                                                <td class="center"><img data-enlargable src="<?php echo base_url('api/uploads/customer_profiles')."/".$row1['vehical_imege'];?>" alt="Girl in a jacket" width="80" height="80"></td>
												<!-- <td class="center"> <?php echo ($row1['is_active']) ? 'Yes' : 'No'; ?></td> -->
												<td class="center">  
													<?php   
                   $table='user_details';
                    $field='is_active';
                    $idField='id';
                    $urls = base_url('admin/updateStatus');

                    if($row1['is_active']=='1'){
                      $succ_msg="Deactivated";
                      ?>
                     <a class="btn btn-primary waves-effect" href="javascript:void(0);" onclick="sweetalert('<?= $row1['id']?>','<?=$row1['is_active']?>','<?= $urls?>', '<?= $table ?>',' <?= $field ?>', '<?= $succ_msg ?>', '<?= $idField ?>');" title="Active">Active</a>
                  <?php   }else{ 
                         $succ_msg='Activated';
                  	?>
                      
                     <a class="btn btn-danger waves-effect" href="javascript:void(0);" onclick="sweetalert('<?= $row1['id']?>','<?=$row1['is_active']?>','<?= $urls?>', '<?= $table ?>',' <?= $field ?>', '<?= $succ_msg ?>', '<?= $idField ?>');" title="Deactive">Deactive</a>
                 <?php   }
                    ?></td>
												<td class="center">
												    <a class="btn" href="<?php echo base_url();?>admin/documents?iddriver=<?php echo $row1['id'];?>"><i class="fa fa-file"></i></a>
												    <a href="<?php echo base_url();?>admin/edit_driver?iddriver=<?php echo $row1['id'];?>" > <i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;<a href="#" title="<?php echo $row1['id'];?>" class="delete"><i class="fa fa-trash-o "></i></a> <?php if($row1['user_status']=='Inactive'){?><a class="assess" title="<?php echo $row1['id'];?>" href="#">
												    <i class="fa fa-check-square-o"></i> </a><?php } ?>
												</td>
											</tr>
										  <?php $i++; } 
										}else{ ?>
										<tr class="odd gradeX"> 
											<td class="center" colspan="13"><center>No data available. </center></td>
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
<link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />

<script src="https://code.jquery.com/jquery-1.9.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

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
		}
		else{
			alert("Error: Record Not Deleted.");
		}
		}
	});  								
}
});	

});	


function sweetalert(ids, status, urls, table, field, suc_msg,idField='') {
  var suc_msg = (suc_msg!='') ? suc_msg : '';    

    swal({
        title: "Do you want to change status?",
        type: "warning",
         input: 'text',
        showCancelButton: true,
        cancelButtonText: "Cancel",
        confirmButtonColor: "#DD6B55",
        confirmButtonText: "Yes change it",
        closeOnConfirm: false,
    }, function() {
        if(status =='1'){
          swal("Deactive!", "User status has been inactivated.", "success");
        }else{
           swal("Active!", "User status has been activated.", "success");
        }
    // swal(suc_msg, 'Status change success', 'Success');
    var formData = {
            'ids': ids,
            'status': status,
            'idField': idField,
            'table': table,
            'field': field,
        };
        $.ajax({
            type: 'POST',
            url: urls,
            dataType: 'json',
            async: false,
            data: formData,
            success: function(data) {
        if (data.isSuccess == true) {
                   window.location.href = window.location.href;
                } else {
                    // failed condition code here
                }
            },
        });
    });
}
</script>
<?php  include"includes/admin-footer.php";  ?>
