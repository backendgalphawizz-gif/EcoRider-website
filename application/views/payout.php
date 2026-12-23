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
      <div class="card" >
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
      </div>

            
      <div class="card" >
         <div class="card-body">
            <div class="row">
               <div class="col-12">
                  <h2 class="m-b-0"><i class="mdi mdi-account text-purple"></i></h2>
                  <?php $date=date("Y-m-d");
                     $query = $this->db->query("Select sum(admin_commision) as count From `bookingdetails` where created_date= '$date' and accept_reject=3");
                     $row = $query->row('userdetails');
                      
                     
                     $final_earing2=0;
                     foreach($driver_list as $row1)
                     
                     {

                  $current_dayname = date("l");
    
                  $first_date = date("Y-m-d",strtotime('sunday last week'));
                  $last_date= date("Y-m-d",strtotime("saturday this week")); 
            
                  $sql="Select count(id) as total_count,sum(amount) as total_balance from  bookingdetails   where transaction='Cash' and  accept_reject='3' and assigned_for=".$row1->driver_id."";    

                  $query = $this->db->query($sql);
                     $data= $query->row();     

                           
                           $sql2="Select   sum(admin_commision) as total_balance from  bookingdetails   where   transaction='Cash' and   accept_reject='3' and assigned_for=".$row1->driver_id."";    
                  
                           $query2 = $this->db->query($sql2);
                              $data2= $query2->row();  



               
               
               
                              $sql3="Select sum(admin_commision) as total_balance from  bookingdetails   where  transaction !='Cash' and   accept_reject='3' and assigned_for=".$row1->driver_id."";    
                  
                              $query3 = $this->db->query($sql3);
                                 $data3= $query3->row();  
                        

                                 $sql1="Select  count(id) as total_count,  sum(paid_amount) as total_balance from  bookingdetails   where transaction !='Cash' and  accept_reject='3' and assigned_for=".$row1->driver_id."";    
               
                                 $query1 = $this->db->query($sql1);
                                    $data1= $query1->row();
                                    

                                    
               
               
                              $sql_incentive="Select count(wallet_id) as total_count, sum(balance) as total_balance from  wallet_transaction   where incentive_status=1 and driver_id=".$row1->driver_id."";    
               
                           $query2_incentive = $this->db->query($sql_incentive);
                              $data_incentive= $query2_incentive->row();   
                           
                        
                        
                              
               
                           $sql_refferal="Select count(wallet_id) as total_count, sum(balance) as total_balance from  wallet_transaction   where  refferal_status=1 and driver_id=".$row1->driver_id."";    
               
                           $query_refferal = $this->db->query($sql_refferal);
                              $data_refferal= $query_refferal->row();     
               
               
               
                              $sql_joining_bonus="Select count(wallet_id) as total_count, sum(balance) as total_balance from  wallet_transaction   where    incentive_bounus_status=1 and driver_id=".$row1->driver_id."";    
               
                              $query2_incentive_bou = $this->db->query($sql_joining_bonus);
                                 $joining_bonus= $query2_incentive_bou->row(); 
                                 
                                 

                                 $sql4="Select sum(promo_discount) as total_balance from  bookingdetails   where  accept_reject='3' and assigned_for=".$row1->driver_id."";    
                  
                              $query3 = $this->db->query($sql4);
                                 $data9= $query3->row();  


                                 $sql4="Select sum(promo_discount) as total_balance from  bookingdetails   where bookingdetails.transaction='CASH' and  accept_reject='3' and assigned_for=".$row1->driver_id."";    
                  
                                 $query3 = $this->db->query($sql4);
                                    $data10= $query3->row();  

                              
                               
                                
                              $cash=$data->total_balance+$data_refferal->total_balance;
                              $total_pay1=  $data2->total_balance;
                              
                              
                              $total_comission= $data2->total_balance+$data3->total_balance;
                              
                              $total_pay=0;
                              if($data1->total_balance<=0){
                              $total_pay= "driver Pay out Admin $data2->total_balance";
                                 
                              
                              }
                     
                     
                     $final_earing1=$data->total_balance+$total_comission;
                     

                  $query_wallet_book = $this->db->query("SELECT sum(balance) as total_balance FROM wallet_transaction WHERE driver_id= $row1->driver_id and admin_pay=1 order by wallet_id  "); 

                        $wallet_book_total=     $query_wallet_book->row_array();
                        $total_balance_book=0;
                     if(!empty($wallet_book_total)){
                                             $total_balance_book= $wallet_book_total['total_balance'];

                     }



                     $promo_code_amount = $this->db->query("Select   sum(promo_discount) as total_promo_code_amount from  bookingdetails    where   accept_reject='3' and assigned_for=$row1->driver_id ");
                     $promo_code_amount = $promo_code_amount->row_array();

                     $promo_amount=0;
                     if(!empty($promo_code_amount)){

                     $promo_amount=$promo_code_amount['total_promo_code_amount'];
                     }
                                                   
                     
                     $total_balance= $data_refferal->total_balance+$data1->total_balance+$joining_bonus->total_balance+$data_incentive->total_balance+$promo_amount;
                     
                     $final_earing=$total_balance -$total_balance_book;
                     $final_earing2+=$total_balance -$total_balance_book;

                     
                     $data_array=array('driver_balance'=>$final_earing);
                     $this->db->where('id', $row1->driver_id);
                     $this->db->update('driver_details', $data_array);
                     
                     
                   
                     
                     // $total_cash=$data->total_balance-$data2->total_balance+$data2->total_balance;

                    $total_cash=$data->total_balance-$data2->total_balance+$data2->total_balance;


                   

                   
                     
                     ?>
                      <?php
                     
                     $total_amount=@$data1->total_balance;
                     $admin_amount=@$data3->total_balance;

                     $final_amount=$total_amount;
                     ?>

               
           
          
                  <?php } 
                                     
                                     ?>
                <h3><?php  echo  number_format($final_earing2, 2, '.', ','); ?></h3>
                  <h3 class="card-subtitle">All Amount Payable</h3>
               </div>
               <div class="col-12">
                  <div class="progress">
                     <div class="progress-bar bg-primary" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <!-- Column -->
      <!-- Column -->
      <div class="card" >
         <div class="card-body">
            <div class="row">
               <div class="col-12">
                  <h2 class="m-b-0"><i class="mdi mdi-account text-purple"></i></h2>
                  <?php 

                                 
               $first_date = date("Y-m-d",strtotime('sunday last week'));

                                             

               $last_date= date("Y-m-d",strtotime("saturday this week")); 


               $query_amo = $this->db->query("Select sum(admin_commision) as admin_commision From `bookingdetails`  where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and accept_reject=3");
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
      </div>

      
      <div class="card" >
         <div class="card-body">
            <div class="row">
               <div class="col-12">
                  <h2 class="m-b-0"><i class="mdi mdi-account text-purple"></i></h2>
                  <?php $date=date("Y-m-d");
                     $query = $this->db->query("Select sum(admin_commision) as count From `bookingdetails` where created_date= '$date' and accept_reject=3");
                     $row = $query->row('userdetails');
                      
                     
                     $final_earing2=0;
                     foreach($driver_list as $row1)
                     
                     {

                  $current_dayname = date("l");
    
                  $first_date = date("Y-m-d",strtotime('sunday last week'));
                  $last_date= date("Y-m-d",strtotime("saturday this week")); 
            
                  $sql="Select count(id) as total_count,sum(amount) as total_balance from  bookingdetails   where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  transaction='Cash' and  accept_reject='3' and assigned_for=".$row1->driver_id."";    

                  $query = $this->db->query($sql);
                     $data= $query->row();     

                           
                           $sql2="Select   sum(admin_commision) as total_balance from  bookingdetails   where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  transaction='Cash' and   accept_reject='3' and assigned_for=".$row1->driver_id."";    
                  
                           $query2 = $this->db->query($sql2);
                              $data2= $query2->row();  



               
               
               
                              $sql3="Select sum(admin_commision) as total_balance from  bookingdetails   where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  transaction !='Cash' and   accept_reject='3' and assigned_for=".$row1->driver_id."";    
                  
                              $query3 = $this->db->query($sql3);
                                 $data3= $query3->row();  
                        

                                 $sql1="Select  count(id) as total_count,  sum(paid_amount) as total_balance from  bookingdetails   where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  transaction !='Cash' and  accept_reject='3' and assigned_for=".$row1->driver_id."";    
               
                                 $query1 = $this->db->query($sql1);
                                    $data1= $query1->row();
                                    

                                    
               
               
                              $sql_incentive="Select count(wallet_id) as total_count, sum(balance) as total_balance from  wallet_transaction   where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and   incentive_status=1 and driver_id=".$row1->driver_id."";    
               
                           $query2_incentive = $this->db->query($sql_incentive);
                              $data_incentive= $query2_incentive->row();   
                           
                        
                        
                              
               
                           $sql_refferal="Select count(wallet_id) as total_count, sum(balance) as total_balance from  wallet_transaction   where  date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  refferal_status=1 and driver_id=".$row1->driver_id."";    
               
                           $query_refferal = $this->db->query($sql_refferal);
                              $data_refferal= $query_refferal->row();     
               
            
               
               
                              $sql_joining_bonus="Select count(wallet_id) as total_count, sum(balance) as total_balance from  wallet_transaction   where  date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and   incentive_bounus_status=1 and driver_id=".$row1->driver_id."";    
               
                              $query2_incentive_bou = $this->db->query($sql_joining_bonus);
                                 $joining_bonus= $query2_incentive_bou->row(); 
                                 
                                 

                                 $sql4="Select sum(promo_discount) as total_balance from  bookingdetails   where  date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  accept_reject='3' and assigned_for=".$row1->driver_id."";    
                  
                              $query3 = $this->db->query($sql4);
                                 $data9= $query3->row();  


                                 $sql4="Select sum(promo_discount) as total_balance from  bookingdetails   where bookingdetails.transaction='CASH' and date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  accept_reject='3' and assigned_for=".$row1->driver_id."";    
                  
                                 $query3 = $this->db->query($sql4);
                                    $data10= $query3->row();  

                              
                               
                                
                     $cash=$data->total_balance+$data_refferal->total_balance;
                     $total_pay1=  $data2->total_balance;
                     
                     
                     $total_comission= $data2->total_balance+$data3->total_balance;
                     
                     $total_pay=0;
                     if($data1->total_balance<=0){
                     $total_pay= "driver Pay out Admin $data2->total_balance";
                        
                     
                     }
                     
                     
                     $final_earing1=$data->total_balance+$total_comission;
                     

                  $query_wallet_book = $this->db->query("SELECT sum(balance) as total_balance FROM wallet_transaction WHERE date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  driver_id= $row1->driver_id and admin_pay=1 order by wallet_id  "); 

                        $wallet_book_total=     $query_wallet_book->row_array();
                        $total_balance_book=0;
                     if(!empty($wallet_book_total)){
                                             $total_balance_book= $wallet_book_total['total_balance'];

                     }



                     $promo_code_amount = $this->db->query("Select   sum(promo_discount) as total_promo_code_amount from  bookingdetails    where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  accept_reject='3' and assigned_for=$row1->driver_id ");
                     $promo_code_amount = $promo_code_amount->row_array();

                     $promo_amount=0;
                     if(!empty($promo_code_amount)){

                     $promo_amount=$promo_code_amount['total_promo_code_amount'];
                     }
                                                   
                     
                     $total_balance= $data_refferal->total_balance+$data1->total_balance+$joining_bonus->total_balance+$data_incentive->total_balance+$promo_amount;
                     
                     $final_earing=$total_balance -$total_balance_book;
                     $final_earing2+=$total_balance -$total_balance_book;

                     
                     $data_array=array('driver_balance'=>$final_earing);
                     $this->db->where('id', $row1->driver_id);
                     $this->db->update('driver_details', $data_array);
                     
                     
                   
                     
                     // $total_cash=$data->total_balance-$data2->total_balance+$data2->total_balance;

                    $total_cash=$data->total_balance-$data2->total_balance+$data2->total_balance;


                   

                   
                     
                     ?>
                      <?php
                     
                     $total_amount=@$data1->total_balance;
                     $admin_amount=@$data3->total_balance;

                     $final_amount=$total_amount;
                     ?>

               
           
          
                  <?php } 
                                     
                                     ?>
                <h3><?php  echo  number_format($final_earing2, 2, '.', ','); ?></h3>
                  <h3 class="card-subtitle">Total Payable</h3>
               </div>
               <div class="col-12">
                  <div class="progress">
                     <div class="progress-bar bg-primary" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                  </div>
               </div>
            </div>
         </div>
      </div>


      <div class="card" >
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
      </div>

  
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
                  <form action="<?php echo site_url('admin/weekly_pay_out');?>" method="post" name="member_signup">
                  <?php 
                  $current_day=date('l');


                  $day = date('w');


                  $firstday = date('l', strtotime("this week"));

                  $res = date('l', strtotime("sunday 0 week"));

                  $firstday= $res;



                  if($current_day==$firstday)
                  { ?>

                     <table class="display  table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                  <?php }else{

                  ?>
                  <table id="example231" class="display  table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                  <?php } ?>      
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
                              <!-- <th>Total Pay</th>  -->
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
             
                             $final_earing1=0;
                              foreach($driver_list as $row1)
                              
                              {

                                  $current_dayname = date("l");

             
                                  $first_date = date("Y-m-d",strtotime('sunday last week'));
                           
                                   $last_date= date("Y-m-d",strtotime("saturday this week")); 
                                 

                          
                            

                                    $sql="Select count(id) as total_count,sum(amount) as total_balance from  bookingdetails   where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  transaction='Cash' and  accept_reject='3' and assigned_for=".$row1->driver_id."";    

                                    $query = $this->db->query($sql);
                                    $data= $query->row();     

                                    $sql2="Select   sum(admin_commision) as total_balance from  bookingdetails   where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  transaction='Cash' and   accept_reject='3' and assigned_for=".$row1->driver_id."";                   
                                    $query2 = $this->db->query($sql2);
                                    $data2= $query2->row();  

                                    $sql3="Select sum(admin_commision) as total_balance from  bookingdetails   where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  transaction !='Cash' and   accept_reject='3' and assigned_for=".$row1->driver_id."";    
                                    $query3 = $this->db->query($sql3);
                                    $data3= $query3->row();  
                                       

                                    $sql1="Select  count(id) as total_count,  sum(paid_amount) as total_balance from  bookingdetails   where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  transaction !='Cash' and  accept_reject='3' and assigned_for=".$row1->driver_id."";    
                                    $query1 = $this->db->query($sql1);
                                    $data1= $query1->row();
                                                  
                                    $sql_incentive="Select count(wallet_id) as total_count, sum(balance) as total_balance from  wallet_transaction   where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and   incentive_status=1 and driver_id=".$row1->driver_id."";    
                                    $query2_incentive = $this->db->query($sql_incentive);
                                    $data_incentive= $query2_incentive->row();   
                                         
                                    
                                    $sql_refferal="Select count(wallet_id) as total_count, sum(balance) as total_balance from  wallet_transaction   where  date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  refferal_status=1 and driver_id=".$row1->driver_id."";    
                                    $query_refferal = $this->db->query($sql_refferal);
                                    $data_refferal= $query_refferal->row();     
                              
                                    $sql_joining_bonus="Select count(wallet_id) as total_count, sum(balance) as total_balance from  wallet_transaction   where  date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and   incentive_bounus_status=1 and driver_id=".$row1->driver_id."";    
                                    $query2_incentive_bou = $this->db->query($sql_joining_bonus);
                                    $joining_bonus= $query2_incentive_bou->row(); 

                                    $sql4="Select sum(promo_discount) as total_balance from  bookingdetails   where  date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  accept_reject='3' and assigned_for=".$row1->driver_id."";    
                                    $query3 = $this->db->query($sql4);
                                    $data9= $query3->row();  

                                    $sql4="Select sum(promo_discount) as total_balance from  bookingdetails   where bookingdetails.transaction='CASH' and date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  accept_reject='3' and assigned_for=".$row1->driver_id."";    
                                    $query3 = $this->db->query($sql4);
                                    $data10= $query3->row();  
   
                                    $cash=$data->total_balance+$data_refferal->total_balance;
                                    $total_pay1=  $data2->total_balance;
                              
                                    $total_comission= $data2->total_balance+$data3->total_balance;
                              
                                    $total_pay=0;
                                    if($data1->total_balance<=0){
                                    $total_pay= "driver Pay out Admin $data2->total_balance";
                                       
                                    
                                    }
                                    
                              
                                    $final_earing1=$data->total_balance+$total_comission;
                              

                                    $query_wallet_book = $this->db->query("SELECT sum(balance) as total_balance FROM wallet_transaction WHERE date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  driver_id= $row1->driver_id and admin_pay=1 order by wallet_id  "); 

                                    $wallet_book_total=     $query_wallet_book->row_array();
                                    $total_balance_book=0;
                                    if(!empty($wallet_book_total)){
                                    $total_balance_book= $wallet_book_total['total_balance'];

                                       }



                              $promo_code_amount = $this->db->query("Select   sum(promo_discount) as total_promo_code_amount from  bookingdetails    where date_added BETWEEN '" . $first_date . "' AND '" . $last_date . "' and  accept_reject='3' and assigned_for=$row1->driver_id ");
                              $promo_code_amount = $promo_code_amount->row_array();

                              $promo_amount=0;
                              if(!empty($promo_code_amount)){

                              $promo_amount=$promo_code_amount['total_promo_code_amount'];
                              }
                                                            
                              
                              $total_balance= $data_refferal->total_balance+$data1->total_balance+$joining_bonus->total_balance+$data_incentive->total_balance+$promo_amount;
                              
                              $final_earing=$total_balance -$total_balance_book;
                              $final_earing1+=$total_balance -$total_balance_book;
                              $data_array=array('driver_balance'=>$final_earing);
                              $this->db->where('id', $row1->driver_id);
                              $this->db->update('driver_details', $data_array);
                              $total_cash=$data->total_balance-$data2->total_balance+$data2->total_balance;
                              ?>
                              <?php
                              $total_amount=@$data1->total_balance;
                              $admin_amount=@$data3->total_balance;
                              $final_amount=$total_amount;
                              ?>

                           <tr class="odd gradeX" >
                           <input type="hidden" name="driver_id[]" value="<?php echo $row1->driver_id;?>"/>
                          <input type="hidden" name="total_cash[]" value="<?php echo $total_cash;?>"/>
                          <input type="hidden" name="total_online[]" value="<?php echo $final_amount;?>"/>
                          <input type="hidden" name="refferal_amount[]" value="<?php echo $data_refferal->total_balance;?>"/>                              
                          <input type="hidden" name="joining_bonus[]" value="<?php echo $joining_bonus->total_balance;?>"/>
                          <input type="hidden" name="incentive_bonus[]" value="<?php echo $data_incentive->total_balance;?>"/>
                          <input type="hidden" name="admin_cash_commision[]" value="<?php echo $data2->total_balance;?>"/>
                          <input type="hidden" name="admin_online_commission[]" value="<?php echo $data3->total_balance;?>"/>
                          <input type="hidden" name="total_commission[]" value="<?php echo $total_comission;?>"/>
                          <input type="hidden" name="total_promo_bonus[]" value="<?php echo $data9->total_balance;?>"/>
                          <input type="hidden" name="admin_paid_driver[]" value="<?php echo $total_balance_book;?>"/>
                          <input type="hidden" name="total_due_driver[]" value="<?php echo $final_earing;?>"/>
                          <input type="hidden" name="first_date[]" value="<?php echo $first_date;?>"/>
                          <input type="hidden" name="last_date[]" value="<?php echo $last_date;?>"/>
                              <td class="center d-none"> <?php echo $i;?></td>
                              <!-- <td class="center"> <?php echo $row1->booking_id;?></td> -->
                              <td class="center"> <?php echo $row1->user_name;?>- <?php echo $row1->phone;?></td>
                             
                              <td class="center"> <?php echo number_format($total_cash, 2, '.', ' ');?></td>


                              <td class="center"> <?php echo $final_amount;?></td>
                              <td class="center"> <?php echo $data_refferal->total_balance;?></td>
                             
                              <td class="center"> <?php echo $joining_bonus->total_balance;?></td>
                              
                              <td class="center"> <?php echo $data_incentive->total_balance;?></td>
                             
                              <td class="center"> <?php echo  number_format($data2->total_balance, 2, '.', ' ');?></td>
                              <td class="center"> <?php echo number_format($data3->total_balance, 2, '.', ' ');?></td>
                              <td class="center"> <?php echo $total_comission;?></td>
                              <td class="center"> <?php echo $data9->total_balance;?></td>
                              <td class="center"> <?php echo  $total_balance_book;?></td>
                              <td class="center"> <?php echo $final_earing;?></td>

                              
                              <!-- <td class="center"> <?php echo $total_pay;?></td>   -->
                              <td class="center">
                                 <a class="btn btn-primary" href="<?php echo base_url();?>admin/Payment/<?php echo $row1->driver_id;?>/?amount=<?php echo $final_earing;?>">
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

                     <!-- <input type="submit" name="sumbit" > -->
                     
   </form>    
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


<?php 

$current_day=date('l');

$day = date('w');


$firstday = date('l', strtotime("this week"));

$res = date('l', strtotime("sunday 0 week"));
$firstday1= $res;


if($current_day==$res)
{

?>

<script>
   var status = true;
   window.onload = function(){
      $.ajax({
         type: "GET",
         url: "<?= base_url('admin/check_last_transaction') ?>",
         dataType: "json",
         success: function (response) {
            if(!response.status && status) {
               document.forms['member_signup'].submit();
            }
            status = false;
         }
      });
   }

   $(document).on('submit', 'form[name=member_signup]', function(e) {
      e.preventDefault()
   })

</script> 

<?php  } ?>