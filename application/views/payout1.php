<?php include "includes/admin_header.php";  ?>
<style>
.view-info{
    font-size: 14px;
}
.dashblock .card {
    margin: 10px 10px 0 0;
}
</style>
<!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Transaction</h3>
                </div>
                <div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
                        <li class="breadcrumb-item active">Transaction</li>
                    </ol>
                </div>
                
            </div>
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid dashblock">
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <!-- Row -->
           

                    <div class="row">
                

                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                               <div class="table-responsive m-t-40">

                                    <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
												<th>Id</th>
												
												<th>Driver Name</th>
												<th>Driver Phone</th>
                                                <th>Account Number</th>
												<th>Bank Name</th>
                                          
                                                <th>IFSC</th>
												<th>Amount</th>
                                           
												<!-- <th>Status</th> -->
											
												
                                            </tr>
                                        </thead>
										<tbody>
												
										<?php  
										
										$amount=0;
										if(!empty($res)){
											
											?>
										<?php $i=1;
                                        foreach($res as $row1)
                                        
                                        {

                                          

                                        
                                        ?>
											<tr class="odd gradeX" >
												<td class="center"> <?php echo $i;?></td>
												 <td class="center"> <?php echo $row1->driver_name;?></td> 
												<td class="center"> <?php echo $row1->driver_phone;?></td>
												 <td class="center"> <?php echo $row1->account_number;?></td>


												 <td class="center"> <?php echo $row1->bank_name;?></td> 
											
												 <td class="center"> <?php echo $row1->ifsc_code;?></td>
                                                 <td class="center"> <?php echo $row1->t_amount;?></td>
                                              
											 	 <!-- <td class="center"> <?php echo $total_pay;?></td>   -->
										
											</tr>
											
										  <?php $i++; } 
										}else{ ?>
										<tr class="odd gradeX"> 
											<td class="center" colspan="6">No data available. </td>
										</tr>		
										<?php  	} ?>
									
										<!-- <tr>
											<td>Final Total</td>	
											<td>-</td>	
											<td>-</td>	
											<td><?php echo $amount ?></td>
											<td>-</td>
											</tr> -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
					</div>
				</div>
			</div>
                    <!-- Column -->
                    <!-- Column -->
                    <!-- <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <h2 class="m-b-0"><i class="mdi mdi-buffer text-warning"></i></h2>
                                     <?php $query = $this->db->query("SELECT DISTINCT country FROM visits");
									 $row = $query->num_rows;	?>
									<h3><?php echo $row;?></h3>
                                    <h6 class="card-subtitle">Unique Visitors</h6></div>
									<div class="col-12">
										<div class="progress">
											<div class="progress-bar bg-warning" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
										</div>
									</div>
                            </div>
							
                        </div>
                    </div> -->
                </div>
				<!-- <div class="row">
					<div class="col-md-12"><h1>Map</h1></div>
					<div class="col-md-12">
					    <div id="myGoogleMap" style="width:100%;height:600px"></div>
					</div>
					<?php /*<iframe  frameborder="0"  style="width:100%;height:300px"  src="https://www.google.com/maps/embed/v1/place?key=AIzaSyCUjrJRYQa8aOS2rq5bF251MVd0V31qub4&q=2160 Westfield Complex, 4th floor, Opp. Suryakiran Complex,  Ghod dod Road, Surat, Gujarat - 395007, IN&region=IN" allowfullscreen></iframe>*/ ?>
				</div> -->
                <!-- End PAge Content
                 <?php 
                    $query = $this->db->query("Select * From `driver_login` where is_online = 1 ");
                    $login_drivers = $query->result_array();
                ?> 
 <script>
function myMap() {
    var myLatLng = [];
    <?php 
    if(count($login_drivers) > 0) {
        foreach($login_drivers as $login_driver) { 
            if($login_driver['latitude'] != null && $login_driver['longitude'] != null) { ?>
                myLatLng.push({lat: parseFloat(<?php echo $login_driver['latitude']; ?>), lng: parseFloat(<?php echo $login_driver['longitude']; ?>)});
            <?php } 
        }
    }?>
    // var myLatLng = [{lat: 21.175199, lng: 72.807591},{lat: 21.176038, lng: 72.807953}];
    //{lat: 21.175199, lng: 72.807591}
    var mapProp= {
      center:new google.maps.LatLng(21.175965,72.807880),
      zoom:8,
    };
    var map = new google.maps.Map(document.getElementById("myGoogleMap"),mapProp);
    if(myLatLng.length > 0) {
        for(var i = 0; i < myLatLng.length; i++) {
            var marker = new google.maps.Marker({
                position: myLatLng[i],
                map: map,
                title: ''
            });
        }
    }
}
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB1DSf-PRIb0k0bX9CAqDxLc0EHtAUCuPk&callback=myMap"></script>-->
<?php  include"includes/admin-footer.php";  ?>
 