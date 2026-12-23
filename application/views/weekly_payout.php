<?php include "includes/admin_header.php";  ?>
<style>
   .view-info{
   font-size: 14px;
   }
   .dashblock .card {
   margin: 10px 10px 0 0;
   }
   table tbody td:last-child{
    min-width: 130px;
   }
   .dataTables_filter {
    position: absolute;
    top: 0;
    right: 20px;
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
      <h3 class="text-themecolor">Payout</h3>
   </div>
   <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="<?php echo base_url();?>admin/dashboard">Home</a></li>
         <li class="breadcrumb-item active">Payout</li>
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
   <div class="card-group">
      <div class="card" style="display:none;">
         <div class="card-body">
            <div class="row">
               <div class="col-12">
                  <h2 class="m-b-0"><i class="mdi mdi-briefcase-check text-info"></i></h2>
                  <?php 
                     $query = $this->db->query("Select count(booking_type) as count From `bookingdetails` where booking_type='Point To Point'  and accept_reject='3'  ");
                     
                     $row = $query->row('bookingdetails');
                                    ?>
                  <h3><?php echo $row->count;?></h3>
                  <h3 class="card-subtitle"><a href="<?php echo site_url('admin/get_earning_list/Point To Point');?>">Point To Point</a></h3>
                  
               </div>
               <div class="col-12">
                  <div class="progress">
                     <div class="progress-bar bg-info" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php if ($this->session->flashdata('message_name1')) { ?>
        <div class="alert alert-danger col-md-12" id="selector"><center> <?= $this->session->flashdata('message_name1') ?> </center></div> 
    <?php } ?>
      <!-- Column -->
      <!-- Column -->
      <!-- <div class="card" >
         <div class="card-body">
            <div class="row">
               <div class="col-12">
                  <h2 class="m-b-0"><i class="mdi mdi-alert-circle text-success"></i></h2>
                  <?php 
               $query_amo = $this->db->query("Select sum(paid_amount) as total From `bookingdetails` where accept_reject=3");
               $row_amo = $query_amo->row('bookingdetails');
                  ?>
                  <h3><?php echo number_format($row_amo->total, 2, ',', ','); ?></h3>
                  <h3 class="card-subtitle">All Amount</h3>
                  
               </div>
               <div class="col-12">
                  <div class="progress">
                     <div class="progress-bar bg-success" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                  </div>
               </div>
            </div>
         </div>
      </div> -->
      <!-- Column -->
      <!-- Column -->
      <!-- <div class="card" >
         <div class="card-body">
            <div class="row">
               <div class="col-12">
                  <h2 class="m-b-0"><i class="mdi mdi-account text-purple"></i></h2>
                  <?php 
               $query_amo = $this->db->query("Select sum(admin_commision) as admin_commision From `bookingdetails` where accept_reject=3");
               $row_amo = $query_amo->row('bookingdetails');
          
                  ?>
                  <h3><?php  echo  number_format($row_amo->admin_commision, 2, '.', ','); ?></h3>
                  <h3 class="card-subtitle">Admin Total Earning</h3>
               </div>
               <div class="col-12">
                  <div class="progress">
                     <div class="progress-bar bg-primary" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                  </div>
               </div>
            </div>
         </div>
      </div> -->
      <!-- <div class="card" >
         <div class="card-body">
            <div class="row">
               <div class="col-12">
                  <h2 class="m-b-0"><i class="mdi mdi-account text-purple"></i></h2>
                  <?php $date=date("Y-m-d");
                     $query = $this->db->query("Select sum(admin_commision) as count From `bookingdetails` where created_date= '$date' and accept_reject=3");
                     $row = $query->row('userdetails');
                                     ?>
                <h3><?php  echo  number_format($row->count, 2, '.', ','); ?></h3>
                  <h3 class="card-subtitle">Today Admin Earning</h3>
               </div>
               <div class="col-12">
                  <div class="progress">
                     <div class="progress-bar bg-primary" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                  </div>
               </div>
            </div>
         </div>
      </div> -->
      </div>
         <!-- <div class="card-group">
            <div class="card">
               <div class="card-body"> 
                <form method="POST" action="<?php echo base_url('admin/payout');?>">
                <div class="row">
                  <div class="col-md-6">
                   
                        <div class="form-group">
                           <label class="label-control"></label>
                           <select name="search" class="form-control" id="search">
                              <option value="">-Please select-</option>
                              <option value="0" <?php if ($search == '0') {
                                                                    echo "selected";
                                                                } ?>>All</option>
                              <option value="1"
                                 <?php  if($search=='1'){
                                    echo "selected";
                                    
                                    }?>
                                 >Today</option>
                              <option value="2"
                                 <?php  if($search=='2'){
                                    echo "selected";
                                    
                                    }?>
                                 >Current Week</option>
                              <option value="3"
                                 <?php  if($search=='3'){
                                    echo "selected";
                                    
                                    }?>
                                 >Current Month</option>
                              <option value="4"
                                 <?php  if($search=='4'){
                                    echo "selected";
                                    
                                    }?>
                                 > By date range</option>
                           </select>
                           <span class="material-input"></span>
                        </div>
                            <?php if($search=='4') {
                     $dshow='style="display:block;"';
                     }else{
                     $dshow='style="display:none;"';
                     }
                     
                     
                     
                     ?>
                        <div class="divShow row" <?php echo $dshow?> >
                      <div class="col-md-6">
                      <?php echo form_error('from'); ?>
                      <h4 class="card-title">Date From</h4>
                      <div class="form-group">
                      <label class="label-control"></label>
                      <input type='date' id='txtDate' name="from" class="form-control datetimepicker"  value="<?php echo !empty($from)? $from :'';?>" >
                      <span class="material-input"></span>
                      </div>
                      </div>
                      <div class="col-md-6">
                      <?php echo form_error('from'); ?>
                      <h4 class="card-title">Date To</h4>
                      <div class="form-group">
                      <label class="label-control"></label>
                      <input type='date' id='txtDate1' name="to" class="form-control datetimepicker"  value="<?php echo !empty($to)? $to :'';?>">
                      <span class="material-input"></span>
                      </div>
                      </div>
                  </div>
                  </div>
              
                 
                  <div class="col-md-6">
                    <label class="label-control"></label>
                      <?php $result = $this->db->query('SELECT * FROM `driver_details` order by id desc')->result_array(); 
                         ?>
                      <select name="driver_id" class="form-control" >
                      <option value="">
                      Select Driver
                      </option>
                      <?php foreach ($result as $key => $value) { ?>    
                      <option value="<?php echo $value['id'] ?>">
                      <?php echo $value['user_name'] ?>-<?php echo $value['phone'] ?>
                      </option>
                      <?php } ?>
                      </select>
                  </div>
                

                  <div class="col-md-3">
                      <div class="form-group">
                      <label class="label-control"></label>
                      <input type='submit'  name="submit" class="btn btn-primary mt-4" value="Submit">
                      <span class="material-input"></span>
                      </div>
                  </div>
            </div>
                  </form>
               </div>
            </div>
         </div> -->
          <div class="card-group">
            <div class="card">
               <div class="card-body">
                <div class="col-12 bottom_pagination page1">
                  <div class="table-responsive m-t-40">
                  <form action="<?php echo site_url('admin/weekly_pay_out');?>" method="post">
                     
                  <table id="example239" class="display  table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                           <tr>
                              <th class="d-none">Id</th>
                              <th>Driver Name</th>
                              <th>Cash Payment</th>
                              
                              <th>Online Paymnet</th>
                             
                              <th>Refferal Amount</th>
                              
                              <th>Joining Bonus</th>
                            
                              <th>Incentive Bonus</th>
                            
                              <th>Admin Commision By Cash</th>
                              <th>Admin Commision By Online</th>
                              <th>Total Commision</th>
                              <th>Total Promo  Bonus</th>
                              <th>Admin Paid Driver</th>
                              <th>Total Earning Due</th>
                              <th>Status</th> 
                              <th>Start Date</th> 
                              <th>End Date</th> 
                              <th>Transfer Date</th> 
                              
                              <th>Action</th>
                              <!-- <th>Status</th> -->
                           </tr>
                        </thead>
                        
                        <tbody>
                           <?php  
                              $amount=0;
                              if(!empty($driver_list)){
                                
                                ?>
                           <?php $i=1;
                              foreach($driver_list as $row1)
                              
                              {
                             
                                  ?>

                        
                    
                              <tr class="odd gradeX" >
               
                              <td class="center d-none"> <?php echo $i;?></td>
                              <!-- <td class="center"> <?php echo $row1->booking_id;?></td> -->
                              <td class="center"> <?php echo $row1->user_name;?>- <?php echo $row1->phone;?></td>
                             
                              <td class="center"> <?php echo number_format($row1->cash_payment, 2, '.', ' ');?></td>


                              <td class="center"> <?php echo $row1->online_payment; ?></td>
                              <td class="center"> <?php echo $row1->refferal_amount; ?></td>
                              <td class="center"> <?php echo $row1->joining_bonus; ?></td>
                              <td class="center"> <?php echo $row1->incentive_bonus; ?></td>
                              <td class="center"> <?php echo number_format($row1->admin_commision_by_cash,2,'.',' '); ?></td>
                              <td class="center"> <?php echo $row1->admin_commission_by_online; ?></td>
             
                              <td class="center"> <?php echo $row1->total_commision; ?></td>
                              <td class="center"> <?php echo $row1->total_promo_bonus; ?></td>
             

                              <td class="center"> <?php echo $row1->admin_paid_driver; ?></td>
             
                              <td class="center"> <?php echo number_format($row1->total_due_driver,2,'.',' '); ?></td>
                            
             
                              <td class="center"> 
                              <?php 
                              if($row1->payment_status=='1')
                              {
                              ?>
                              Success
                             <?php } else{?>
                              Pending
                              <?php } ?>
                              </td>  

                              <td class="center"> <?php echo $row1->first_date; ?></td>
             
                              <td class="center"> <?php echo $row1->last_date; ?></td>
             
                              
                              <td class="center"> <?php echo$row1->lst_t;?></td>  
                              <td class="center">
                                 <a class="btn btn-primary" href="<?php echo base_url();?>admin/Payment_pending//<?php echo $row1->driver_id;?>/<?php echo $row1->t_id;?>/?amount=<?php echo $row1->total_due_driver;?>">
                                 PAY</a>
                          
                                 <a class="btn btn-primary" href="<?php echo base_url();?>admin/view_payment_details/<?php echo $row1->driver_id;?>">
                                 <i class="fa fa-eye"></i> </a>
                           </td>       
                           
                        </tr>
                           <?php $i++; } 
                              }else{ ?>
                           <tr class="odd gradeX">
                              <td class="center" colspan="6">No data available. </td>
                           </tr>
                           <?php    } ?>
                         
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
   <!-- Column -->
   <!-- Column -->
   <!-- <div class="card">
      <div class="card-body">
          <div class="row">
              <div class="col-12">
                  <h2 class="m-b-0"><i class="mdi mdi-buffer text-warning"></i></h2>
                   <?php $query = $this->db->query("SELECT DISTINCT country FROM visits");
         $row = $query->num_rows;   ?>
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