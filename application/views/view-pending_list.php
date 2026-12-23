<?php include "includes/admin_header.php";  ?>
<div class="page-wrapper">
			<div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Pending</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item">Pending</li>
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
                    <div class="col-12 bottom_pagination">
                        <div class="card">
                            <div class="card-body">
                               <div class="table-responsive m-t-40">
                                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
												<th>Id</th>
                                                <th>Driver Name</th>
                                               
                                                <th>Complete Ride</th>
                                                <th>Total Ride</th>
                                                <th>Transfer  Amount</th>
                                                <th>Status</th>
												
                                            </tr>
                                        </thead>
                                        <?php $userdetails =array();
										$query1 = $this->db->query("SELECT count(id) as total,driver_id,id  FROM  rides_complete where  complete_status='0' Group By driver_id ");
										$places  = $query1->result_array('places');

                                     

                                    //print_r($this->db->last_query());die;
										?>
										<tbody>
                                          <?php  if(isset($places) && $places!=null){ ?>
                                              <?php foreach($places  as $row1){
                                          
                                                    $date=date("Y-m-d");
                                                $driver_id=$row1['driver_id'];					
                                                $sql_user="Select * from incentive_add where 
                                                FIND_IN_SET('$driver_id',driver_id)
                                                and '$date' between start_date and end_date and type='0'";    
                                                $query_user = $this->db->query($sql_user);

                                                            //$setting_data= $query_user->row();
                                                $places2  = $query_user->result_array('places');
                                           
                                        
                                                $no_trips=0;

                                                $amount=0;
                                                    if(!empty($places2)){
                                                  $no_trips=$places2[0]['trips'];

                                                  $amount=$places2[0]['amount'];
                                                                                    
                                                    }
                                          
                                            	$query1 = $this->db->query("SELECT *  FROM  driver_details where id=".$row1['driver_id']." ");
                                                $places1  = $query1->row('places');

                                              //  print_r($row1['total']);die;

                                               if($no_trips>$row1['total']){

                                            ?>
											<tr class="odd gradeX" >
                                              
												<td class="center"> <?php echo $row1['id'];?></td>      
                                                <td class="center"> <?php echo @$places1->user_name;?>, <?php echo @$places1->phone;?></td>      
                                              <td class="center"> <?php echo $row1['total'];?></td>   
                                          <td class="center"> <?php echo $no_trips;?></td> 
                                              <td class="center"> <?php echo $amount;?></td> 
                                              <td class="center">Pending</td> 
                                                                                      
												
											</tr>
										  <?php } }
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
			var r = confirm("Are you sure want to delete the Places ");
			if (r == true) {
				var th=$(this);			
				var id = $(this).attr('title');				
				$.ajax({
					url:'<?php echo base_url();?>admin/delete_places',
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
