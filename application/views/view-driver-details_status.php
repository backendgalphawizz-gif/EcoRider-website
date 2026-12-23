<?php include "includes/admin_header.php";  ?>

<style type="text/css">

.modal.fade.Reject_popup.show label {
    display: block;
}
.modal.fade.Reject_popup.show textarea {
    width: 100%;
    border: 1px solid #ccc;
    height: 100px;
    border-radius: 10px;
    padding: 10px;
}

</style>


<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Driver Details </h3>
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
                                                <th>Name</th>
												<th>Phone Number</th>
												<th>Email Address</th>
                                                <th>Gender</th>
                                                <th>Date Of Birth</th>
                                                <th>Refferal Code</th>
                                                <!-- <th>Account Number</th>
                                                <th>Bank Name</th>
                                                <th>Bank IFSC Code</th>

                                                <th>vehicle Type</th>
												<th>Model No</th>
                                                <th>vehicle No</th>
                                      

                                                <th>vehicle Image</th>
												<th>Citizenship/Passport</th>

                                                <th>Bank Cheque photo</th>
                                                <th>Insurance </th>




                                                <th>Profile Image</th> -->
                                         
                                                
                                              <th>Action</th>
												
                                            </tr>
                                        </thead>
                                        <?php $driver_details =array();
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

                                         $query1 = $this->db->query("SELECT *,driver_details.id as driver_id FROM  driver_details 
                                                left join  car_categories on driver_details.car_type=car_categories.id
                                                left join  car_model on driver_details.car_model=car_model.id where driver_details.reject='1'


                                            ORDER BY driver_details.id DESC");

										$driver_details  = $query1->result_array('driver_details')
										?>
										<tbody>
										<?php  if(isset($driver_details) && $driver_details!=null){ ?>
										<?php $i=1;foreach($driver_details  as $row1){


                                         
                                            ?>
											<tr class="odd gradeX" >
												<td class="center"><!--  <?= $row1['id'];?> -->  <?= $i;?></td>
                                                <td class="center"> <?php echo $row1['user_name'];?></td>
												<td class="center"> <?php echo $row1['phone'];?></td>
									            <td class="center"> <?php echo $row1['email'];?></td>
                                                <td class="center"> <?php echo $row1['gender'];?></td>
                                               <td class="center">
    <?php 
        echo !empty($row1['dob']) 
            ? date("d/m/Y", strtotime($row1['dob'])) 
            : "-"; 
    ?>
</td>

                                                <td class="center"> <?php echo $row1['referral_code'];?></td>
                                                <!-- <td class="center"> <?php echo $row1['account_number'];?></td>
                                                <td class="center"> <?php echo $row1['bank_name'];?></td>
                                                <td class="center"> <?php echo $row1['ifsc_code'];?></td>
                                                <td class="center"> <?php echo $row1['car_type'];?></td>
												<td class="center"> <?php echo $row1['car_model'];?></td>
												<td class="center"> <?php echo $row1['car_no'];?></td>
                                        
                                                <td class="center"><img src="<?php echo base_url('upload/customer_profiles')."/".$row1['vehical_imege'];?>" alt="Girl in a jacket" width="80" height="80"></td>

                                                <td class="center"><img src="<?php echo base_url('upload/customer_profiles')."/".$row1['driving_licence_photo'];?>" alt="Girl in a jacket" width="80" height="80"></td>



                                                <td class="center"><img src="<?php echo base_url('upload/customer_profiles')."/".$row1['bank_chaque'];?>" alt="Girl in a jacket" width="80" height="80"></td>
                                                <td class="center"><img src="<?php echo base_url('upload/customer_profiles')."/".$row1['insurance'];?>" alt="Girl in a jacket" width="80" height="80"></td>






												
                                                <td class="center"><img src="<?php echo base_url('upload/customer_profiles')."/".$row1['user_image'];?>" alt="Girl in a jacket" width="80" height="80"></td>
                                               
											 -->
                                             	<td class="center">
                                                  <a class="btn" title="View Details" href="<?php echo base_url();?>admin/view_message?iddriver=<?php echo $row1['driver_id'];?>"><i class="fa fa-eye"></i>
												    <a class="btn" title="View Details" href="<?php echo base_url();?>admin/documents?iddriver=<?php echo $row1['driver_id'];?>"><i class="fa fa-file"></i></a>
                                                    <a title="Update" href="<?php echo base_url();?>admin/edit_driver?iddriver=<?php echo $row1['driver_id'];?>" > <i class="fa fa-pencil-square-o"></i></a>&nbsp;&nbsp;
                                                 
                                                    <a href="<?php echo base_url();?>admin/delete_driver/<?php echo $row1['driver_id'];?>" title="Delete"   onclick="return confirm('Are you sure delete?')" ><i class="fa fa-trash-o "></i>
                                                    </a>
                                                     <?php if($row1['user_status']=='Inactive'){?><a class="assess" title="<?php echo $row1['driver_id'];?>" href="#">
												    <i class="fa fa-check-square-o"></i> </a><?php } ?>
												</td>

<!--                                                

<td><select name="cars" id="cars" class="cars"  data-id="<?php echo $row1['driver_id'];?>">
  <option value="">select</option>
 
  <option value="1">Approved</option>
  <option value="2">Reject</option>
</select> </td>
 -->

												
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


<div class="modal fade Reject_popup" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
<form action="<?php echo site_url('admin/send_notification_approve');?>" method="post">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"></h4>
      </div>
      <div class="modal-body">
<label>Message</label>
   <textarea name="message" required></textarea>
   <input type="hidden" name="driver_id" id="driver_id" value=""/>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
    </div>
     </form>
    <!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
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
        input:"text",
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



function sweetalert_sta(ids,val) {
  var suc_msg = (suc_msg!='') ? suc_msg : '';    

    swal({
        title: "Do you want to change status?",
        type: "warning",
        showCancelButton: true,
           input: 'text',
  inputAttributes: {
    autocapitalize: 'off'
  },
        cancelButtonText: "Cancel",
        confirmButtonColor: "#DD6B55",
        confirmButtonText: "Yes change it",
        closeOnConfirm: false,
    }, function() {
       
       var status= val.value;
        
        if(status =='1'){
          swal("Approve!", "User Profile status has been Approve.", "success");
        }else if(status =='2'){
           swal("Active!", "User Profile status has been Disapprove.", "success");
        }
    // swal(suc_msg, 'Status change success', 'Success');
    var formData = {
            'ids': ids,
            'status': status,

        };
        $.ajax({
            type: 'POST',
            url:'<?= base_url('admin/apprve_disapprove_sta'); ?>',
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


function sweetalert_ins(ids, status, urls, table, field, suc_msg,idField='') {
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

//Use the id of the form instead of #change
$('.cars').change(function(){


   
  //this is just getting the value that is selected
  var title = $(this).val();

if(title=='2')
{
  var driver_id =  $(this).attr("data-id");

  $('#driver_id').val(driver_id);




  $('.modal').modal('show');
}
else
{

    alert("Are Your Sure Approved Profile")
    var driver_id =  $(this).attr("data-id");

    $.ajax({
   url: '<?php echo base_url()?>admin/apprve_disapprove_sta',
   type: 'GET',
   dataType: 'json',
   data: {
   driver_id: driver_id ,
   }, 
   success: function (msg) {
   window.location.href = '<?php echo base_url()?>admin/view_driver_status';
   }
   });
}
});

</script>
<?php  include"includes/admin-footer.php";  ?>
