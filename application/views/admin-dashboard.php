<?php include "includes/admin_header.php";  ?>
    <div class="page-wrapper">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor"> User Details </h3>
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
            <div class="row">
                <?php if ($this->session->flashdata('message_name')) { ?>
                    <div class="alert alert-success col-md-12" id="selector"><center> <?= $this->session->flashdata('message_name') ?> </center></div> 
                <?php } ?>

                <div class="panel-heading"> <!-- /.box-header -->
                    <?php
                    if(($this->session->flashdata('item'))) {
                        $message = $this->session->flashdata('item'); ?>
                        <div id="mess" class="<?php echo $message['class'];?>"><?php echo $message['message']; ?></div>
                    <?php } ?>
                </div>
                <div class="col-12 bottom_pagination">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive m-t-40">
                                <table id="example231" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <tr>
                                            <th>Id</th>
                                            <th>Username</th>
                                            <th>Mobile</th>
                                            <th>Email</th>
                                            <th>Gender</th>
                                            <th>Referral Code</th>
                                            <th>Wallet Point</th>
                                            <th>Image</th>
                                            <!-- <th>Status</th> -->
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <?php  $query1 = $this->db->query("SELECT * FROM  userdetails order by id Desc");
                                        
                                        ?>

                                    <tbody>
                                    <?php $i=1; foreach($query1->result_array('userdetails ') as $row1){ ?>
                                    <tr class="odd gradeX" >
                                    <td class="center"> <?php echo $i;?></td>
                                        <td class="center"> <?php echo $row1['username'];?></td>
                                        <td class="center"> <?php echo $row1['mobile'];?></td>
                                        <td class="center"> <?php echo $row1['email'];?></td>
                                        <td class="center"> <?php echo $row1['gender'];?></td>
                                        <td class="center"> <?php echo $row1['referral_code'];?></td>
                                        <td class="center"> <?php echo $row1['wallet_amount'];?></td>
                                        
                                        <?php
                                            $user_image="no-image-icon-6.png";
                                        if(!empty($row1['user_image']))
                                            $user_image=$row1['user_image'];
                                        ?>
                                        <td class="center" > <img data-enlargable src="<?php echo base_url('upload/customer_profiles')."/".$user_image;?>" width="100px" height="100px" >


                                                
                                        </td>
                                        <!-- status -->

                                        <!-- <td class="center">  
                                            <?php 
                                            // print_r('query1');die;  
                                            $table='query1';
                                            $field='is_active';
                                            $idField='id';
                                            $urls = base_url('admin/updateStatus2');

                                            if($row1['is_active']=='1'){
                                            $succ_msg="Activated";
                                            ?>
                                            <a class="btn btn-primary waves-effect" href="javascript:void(0);" onclick="sweetalert('<?= $row1['driver_id'] ?? '' ?>','<?=$row1['is_active'] ?? '' ?>','<?= $urls?>', '<?= $table ?>',' <?= $field ?>', '<?= $succ_msg ?>', '<?= $idField ?>');" title="Active">Active</a>
                                            <?php   }else{ 
                                                $succ_msg='Deactivated';
                                            ?>
                                            
                                            <a class="btn btn-danger waves-effect" href="javascript:void(0);" onclick="sweetalert('<?= $row1['driver_id'] ?? '' ?>','<?=$row1['is_active'] ?? '' ?>','<?= $urls?>', '<?= $table ?>',' <?= $field ?>', '<?= $succ_msg ?>', '<?= $idField ?>');" title="Deactive">Deactive</a>
                                            <?php   }
                                            ?>
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal" data-id="<?= $row1['driver_id'] ?? '' ?>" id="comment2" >Reject Profile</button>

                                        </td> -->

                                        <!-- status -->

                                        <td class="center">
                                            <a class="btn" title="View booking" href="<?php echo base_url();?>admin/view_user_id_booking?iduser=<?php echo $row1['id'];?>"><i class="fa-solid fa-users-viewfinder fa-lg"></i>
                                            <a class="btn"  title="Update" href="<?php echo base_url();?>admin/edit_user?id2=<?php echo $row1['id'];?>"><i class="fa-solid fa-square-pen fa-lg"></i></a>&nbsp;&nbsp;
                                                <a href="<?php echo base_url();?>admin/delete/<?php echo $row1['id'];?>" title="Delete"  onclick="return confirm('Are you sure delete?')" ><i class="fa-solid fa-trash-can fa-lg"></i>
                                                </a>
                                        </td>
                                    </tr>
                                    <?php 	$i++;} ?> 
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

		

<?php  include"includes/admin-footer.php";  ?>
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
<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />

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

</script> -->
