<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor"> User Refferal Details Eligible</h3>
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
                	<?php if ($this->session->flashdata('error_false')) { ?>
        <div class="alert alert-success col-md-12"><center> <?= $this->session->flashdata('error_false') ?> </center></div>
    <?php } ?>
    <?php if ($this->session->flashdata('error_true')) { ?>
    <div class="alert alert-danger col-md-12"><center> <?= $this->session->flashdata('error_true') ?> </center></div>
<?php } ?>
                    <div class="col-12 bottom_pagination">
       
                        <div class="card">

                            <div class="card-body">
                            	             	
                               <div class="table-responsive m-t-40">
                                    <table id="example239" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
												<th>Id</th>
                                                <th>Referral Name</th>
                                               <th>Refer Name</th>
                                                <th>Referral Amount Credit</th>
                                                <th>Date</th>
                                                <th>Status</th>
												
                                            </tr>
                                        </thead>
                                        <?php 
										$query1 = $this->db->query("SELECT reffer_details.username as reffer_name,reffer_details.mobile as reffer_mobile,wallet_transaction.*,userdetails.* FROM  wallet_transaction join userdetails on userdetails.id=wallet_transaction.user_id  join userdetails as reffer_details on reffer_details.id=wallet_transaction.reffera_id where wallet_transaction.refferal_status='2'  group by reffer_details.username order by wallet_transaction.wallet_id desc");
										$places  = $query1->result_array('places');

//                                        print_r($this->db->last_query());die;

										?>
										<tbody>
										<?php    if(isset($places) && $places!=null){ ?>
											<?php 
                                            $k=0;

                                            $uniqueNumbers = array('Akhil');
                                            foreach($places  as $key  => $row1){

                                            
                                        //     $referral_code=$row1['referral_code'];

                                        // $query = $this->db->query("SELECT * FROM `userdetails` where friends_code=$referral_code"); 

                                        // $use_reffer= $query->result_array();


                                   


                                        // $use_reffer1=[];
                                        // $phone=[];
                                        // for ($i=0; $i <count($use_reffer) ; $i++) { 

                                        //     $use_reffer1[]=$use_reffer[$i]['username'];
                                        //     $phone[]=$use_reffer[$i]['mobile'];
                                           
                                        //     # code...
                                        // }
                                 
                                            
                                        // $use_reffer_name=[];
                                        //     if(!empty($use_reffer)){

                                        // $use_reffer_name=@$use_reffer1[1]."-".@$phone[1];

        
                                        //     }
                                            
                                     


											?>
											<tr class="odd gradeX" >
                                            <td class="center"> <?php echo $row1['id'];?></td>      
												<td class="center"> <?php echo $row1['username']."-".$row1['mobile'];?></td> 
												<td class="center"> <?php echo $row1['reffer_name'].$row1['reffer_mobile'];?></td>     
                                                <td class="center"> <?php echo $row1['balance'];?></td>      
                                                <td class="center"> <?php echo date("d-m-Y ", strtotime($row1['date_added']));?></td>      
                                                <td class="center"> Complete</td>


                                                                                            
												
											</tr>
										  <?php
                                              $k++;
                                        } 
                                      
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