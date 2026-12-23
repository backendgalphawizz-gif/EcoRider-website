<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Booking Type</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">TD</li>
                        <li class="breadcrumb-item active">Booking Type</li>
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
									<?php $cabdetails = array();
								
									$query1 = $this->db->query("SELECT * FROM  booking_type");
									$cabdetails = $query1->result_array('booking_type'); ?>
                                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
												<th>Id</th>
												<th>Name</th>
												<th>Status</th>
											
                                            </tr>
                                        </thead>
										<tbody>
										<?php  if(isset($cabdetails) && $cabdetails!=null){ ?>
										<?php foreach($cabdetails as $row1){	?>
											<tr class="odd gradeX" >
												<td class="center"> <?php echo $row1['id'];?></td>
												<td class="center"> <?php echo $row1['name'];?></td>
												
																			
<td class="center">  
													<?php   
                   $table='booking_type';
                    $field='status';
                    $idField='id';
                    $urls = base_url('admin/updateStatus1');

                    if($row1['status']=='1'){
                      $succ_msg="Deactivated";
                      ?>
                     <a class="btn btn-primary waves-effect" href="javascript:void(0);" onclick="sweetalert('<?= $row1['id']?>','<?=$row1['status']?>','<?= $urls?>', '<?= $table ?>',' <?= $field ?>', '<?= $succ_msg ?>', '<?= $idField ?>');" title="Active">Active</a>
                  <?php   }else{ 
                         $succ_msg='Activated';
                  	?>
                      
                     <a class="btn btn-danger waves-effect" href="javascript:void(0);" onclick="sweetalert('<?= $row1['id']?>','<?=$row1['status']?>','<?= $urls?>', '<?= $table ?>',' <?= $field ?>', '<?= $succ_msg ?>', '<?= $idField ?>');" title="Deactive">Deactive</a>
                 <?php   }
                    ?></td>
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

<link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />

<script src="https://code.jquery.com/jquery-1.9.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

<script>
	function sweetalert(ids, status, urls, table, field, suc_msg,idField='') {
  var suc_msg = (suc_msg!='') ? suc_msg : '';    

    swal({
        title: "Do you want to change status?",
        type: "warning",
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
