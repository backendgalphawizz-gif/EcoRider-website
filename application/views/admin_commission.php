<?php include "includes/admin_header.php";  ?>
<style>
    .view-info {
        font-size: 14px;
    }
</style>
<!-- ============================================================== -->
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Admin commission List</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                
                <li class="breadcrumb-item active">commission List</li>
            </ol>
        </div>

    </div>
    <?php

    // $today_count = $this->db->query("select count(*) as today_count from bookingdetails   LEFT JOIN userdetails u ON u.id = bookingdetails.user_id where DATE(created_date)=CURDATE() and booking_type='Point To Point'")->row();

    // $tomorrow_count = $this->db->query("select count(id) as tomorrow_count from bookingdetails where accept_reject in (0) and booking_type='Point To Point'")->row();
    // $on_going_data = $this->db->query("select count(id) as tomorrow_count from bookingdetails where accept_reject in (1,2) and booking_type='Point To Point'")->row();

    // $pending = $this->db->query("select count(*) as pending from bookingdetails where accept_reject='3' and booking_type='Point To Point'")->row();
    // $cancelled = $this->db->query("select count(*) as cancelled from bookingdetails where accept_reject in (4,5) and booking_type='Point To Point'")->row();

    // $user_cancel = $this->db->query("select count(*) as user_cancel from bookingdetails where accept_reject='4' and booking_type='Point To Point'")->row();

    // $driver_cancel = $this->db->query("select count(*) as driver_cancel from bookingdetails where accept_reject='5' and booking_type='Point To Point'")->row();

    // $all = $this->db->query("select count(*) as all_book from bookingdetails where booking_type='Point To Point'")->row();


    $this->db->select('COUNT(*) as today_count');
    $this->db->from('bookingdetails');
    $this->db->join('userdetails u', 'u.id = bookingdetails.user_id', 'left');
    $this->db->where('DATE(created_date) = CURDATE()', null, false); 
    $today_count = $this->db->get()->row();

    $this->db->select('COUNT(id) as tomorrow_count');
    $this->db->from('bookingdetails');
    $this->db->where_in('accept_reject', [0]);
    $tomorrow_count = $this->db->get()->row();

    $this->db->select('COUNT(id) as tomorrow_count');
    $this->db->from('bookingdetails');
    $this->db->where_in('accept_reject', [1, 2]);
    $on_going_data = $this->db->get()->row();

    $this->db->select('COUNT(*) as pending');
    $this->db->from('bookingdetails');
    $this->db->where('accept_reject', 3);
    $pending = $this->db->get()->row();


    $this->db->select('COUNT(*) as cancelled');
    $this->db->from('bookingdetails');
    $this->db->where_in('accept_reject', [4, 5]);
    $cancelled = $this->db->get()->row();

    $this->db->select('COUNT(*) as user_cancel');
    $this->db->from('bookingdetails');
    $this->db->where('accept_reject', 4);
    $user_cancel = $this->db->get()->row();


    $this->db->select('COUNT(*) as driver_cancel');
    $this->db->from('bookingdetails');
    $this->db->where('accept_reject', 5);
    $driver_cancel = $this->db->get()->row();


    $this->db->select('COUNT(*) as all_book');
    $this->db->from('bookingdetails');
    $all = $this->db->get()->row();

    $this->db->select("
        
        SUM(CASE WHEN status = 'Processing' THEN (admin_commision) ELSE 0 END) as processing_commission,
        SUM(CASE WHEN status = 'complete' THEN (admin_commision) ELSE 0 END) as complete_commission,
        SUM(CASE WHEN status != 'Cancelled' THEN (admin_commision) ELSE 0 END) as total_commission
    ");
    $this->db->from("bookingdetails");
    $all_commission = $this->db->get()->row();

    // prevent non-object errors
    if (!$all_commission) {
        $all_commission = (object)[
            'pending_commission' => 0,
            'processing_commission' => 0,
            'complete_commission' => 0,
            'total_commission' => 0
        ];
    }

    $data['all_commission'] = $all_commission;




    $query = $this->db->query(" SELECT * FROM `settings` order by id DESC ");
    $row = $query->row('settings');

    $str = $row->currency;
    $s = explode(',', $str);
    $paypal = $row->paypal_option;
    $s = "";
    if ($paypal == 'PayPal') {
        $s = "and item_status='Completed'";
    }
    //$status='Booking';    
    /*if(isset($_GET['status'])) {
   $item_status = $_GET['status'];
   
}
else
{

 $item_status='';   
}*/
$where = []; // Use an associative array

// Filter by today's date
if (isset($_GET['day'])) {
    $where['DATE(created_date)'] = date('Y-m-d');
}

// Filter by booking status
$accept_reject = isset($_GET['accept_reject']) ? $_GET['accept_reject'] : '';

switch ($accept_reject) {
    case 'pending':
        $this->db->where_in('accept_reject', [0]);
        break;
    case 'start':
        $this->db->where_in('accept_reject', [1, 2]);
        break;
    case 'complete':
        $where['accept_reject'] = 3;
        break;
    case 'cancel':
        $this->db->where_in('accept_reject', [4, 5]);
        break;
    case 'user_cancel':
        $where['accept_reject'] = 4;
        break;
    case 'driver_cancel':
        $where['accept_reject'] = 5;
        break;
}

// Apply any remaining where conditions from the array
if (!empty($where)) {
    $this->db->where($where);
}


    
    // if(isset($_GET['status']) && $_GET['status'] == "0") {
    //    $item_status = $_GET['status'];
    //   ;
    // }

    // $query1 = $this->db->query("SELECT * FROM  bookingdetails WHERE purpose='Point to Point Transfer'  and status='$status' and (item_status='Completed' or item_status='')  ORDER BY id DESC");
    $this->db->select('b.*, b.id as b_id, u.username,cm.car_model,tt.type as trip_name');
    $this->db->from('bookingdetails b');
    $this->db->join('userdetails u', 'u.id = b.user_id', 'left');
    $this->db->join('car_model cm', 'cm.id = b.vehicle_id', 'left');
    $this->db->join('trip_types tt', 'tt.id = b.trip_id', 'left');
    $this->db->order_by('b.id', 'DESC');
    
    $query = $this->db->get();
    $data = $query->result_array();
    
    

    ?>
    <!-- ============================================================== -->
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <div class="card-group">

   
    <div class="card" style="margin: 3px;">
        <a href="<?php echo site_url('admin/admin_commission?accept_reject=pending'); ?>">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <h2 class="m-b-0"><i class="mdi mdi-cash-multiple text-success"></i></h2>
                        <h3><?php echo number_format((float)($all_commission->processing_commission ?? 0), 2); ?> ₹</h3>
                        <h6 class="card-subtitle">Commission Pending</h6>
                    </div>
                </div>
            </div>
        </a>
    </div>

 
    <div class="card" style="margin: 3px;">
        <a href="<?php echo site_url('admin/admin_commission?accept_reject=complete'); ?>">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <h2 class="m-b-0"><i class="mdi mdi-cash-multiple text-success"></i></h2>
                        <h3><?php echo number_format((float)($all_commission->complete_commission ?? 0), 2); ?> ₹</h3>
                        <h6 class="card-subtitle">Completed Commission</h6>
                    </div>
                </div>
            </div>
        </a>
    </div>

    
    <div class="card" style="margin: 3px;">
        <a href="<?php echo site_url('admin/admin_commission?accept_reject=all'); ?>">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <h2 class="m-b-0"><i class="mdi mdi-cash-multiple text-info"></i></h2>
                        <h3><?php echo number_format((float)($all_commission->total_commission ?? 0), 2); ?> ₹</h3>
                        <h6 class="card-subtitle">Total Commission</h6>
                    </div>
                </div>
            </div>
        </a>
    </div>

</div>



        
        <!-- Row -->
        <div class="row admin_point">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive m-t-40">
                            <table id="point_booking" class="display nowrap table table-hover table-striped table-bordered"   data-sort-order="desc" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <!-- <th>SR.No</th> -->
                                        <th>Trip Id</th>
                                                                              
                                        <!-- <th>Mobile No.</th> -->
                                        <th>Base Fare</th>
                                        <th>Gst Amount</th>
                                        <!-- <th>Platform Fee</th> -->
                                        <th>Night Charge</th>
                                        <th>Total Amount</th> 
                                        <th>Admin commission</th> 
                                        <!-- <th>Paid Amount</th> -->

                                        <!-- <th>Booking Type</th> -->
                                        <th>Status</th>
                                        
                                        
                                        <th>Booking Date/Time</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>



                                    <?php




                                    if (count($data) > 0) {
                                        $i = 1;
                                        foreach ($data as $row1) {


                                                 $admin_commission_amount = $row1['admin_commision'] ?? ($row1['base_fare'] * $row1['admin_percentage']) / 100;
                                                $gst_amount = $row1['gst_amount'] ?? ($admin_commission_amount * $row1['gst_charge']) / 100;


                                    ?>
                                            <tr>
                                                <!-- <td> <?php echo $i; ?></td> -->
                                                <td class="center"> <?php echo $row1['uneaque_id']; ?></td>
                                                <td class="center"><?php echo number_format($row1['base_fare'], 2); ?></td>
                                                <td class="center"><?php echo number_format($row1['gst_amount'], 2); ?></td>
                                                <!-- <td class="center"><?php echo number_format($row1['platfarm_charge'], 2); ?></td> -->
                                                <td class="center"><?php echo number_format($row1['night_charge'], 2); ?></td>
                                                <td class="center"><?php echo number_format($row1['amount'], 2); ?></td>
                                                <td class="center"><?php echo number_format($admin_commission_amount, 2); ?></td>

                                                <!-- <?php if($row1['accept_reject']==4){?>
                                                    <td class="center"> 0</td>
                                                    <?php  } else {?>
                                                        <td class="center"> <?php echo $row1['paid_amount']; ?></td>
                                                        <?php } ?> -->
                                        
                                                <!-- <td class="center"> <?php echo $row1['booking_type']; ?></td> -->
                                               

                                               
                                                <?php if ($row1['accept_reject'] == '3') { ?>
                                                      <td class="center">
                                                                      <span id="book_status">Completed</span>
                                                                  </td>
                                                                 <?php } else if ($row1['accept_reject'] == '0') { ?>
                                                                    <td class="center">
                                                                      <span id="book_status">Pending</span>
                                                                  </td>
                                                                 <?php   } else if ($row1['accept_reject'] == '6') { ?>
                                                                      
                                                                        <td class="center">
                                                                      <span id="book_status">Completed</span>
                                                                  </td>
                                                                        <?php  } else if ($row1['accept_reject'] == '4') { ?>
                                                                      
                                                                        <td class="center">
                                                                      <span id="book_status">User Cancel Ride</span>
                                                                  </td>
                                                                        <?php  } else if ($row1['accept_reject'] == '5') { ?>
                                                                            <td class="center">
                                                                      <span id="book_status">Driver Cancel Ride</span>
                                                                  </td>
                                                                        
                                                                            <?php  } else if ($row1['accept_reject'] == '2' || $row1['accept_reject'] == '1') { ?>
                                                                            <td class="center">
                                                                      <span id="book_status">Ongoing</span>
                                                                  </td>
                                                                        <?php  }else{ ?>
                                                                         <td class="center">
                                                                      <span id="book_status">Complete</span>
                                                                  </td>
                                                                        <?php } ?>


                                               


                                               

                                               
                                               
                                                <td class="center"> <?php echo date("d-m-Y ", strtotime($row1['created_date'])); ?> / <?php echo $row1['booking_time']; ?></td>
                                                
                                       

                                    </tr>
                                        <?php $i++;
                                        }
                                    } else { ?>
                                        <tr class="odd gradeX">
                                            <td class="center" colspan="10">No data available. </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End PAge Content -->
</div>

<!-- This is data table -->
<script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<!-- start - This is for export functionality only -->

<!-- end - This is for export functionality only -->
<script>
    $(function() {
        $(document).on('click', "#example1 .delete", function() {
            var r = confirm("Are you sure want to delete the Booking details ");
            if (r == true) {
                var th = $(this);
                var id = $(this).attr('title');


                $.ajax({
                    url: '<?php echo base_url(); ?>admin/bookingdelete',
                    type: 'post',
                    data: {
                        'id': id
                    },
                    success: function(cancel) {
                        console.log(cancel);
                        if (cancel == 1) {
                            th.hide();
                            location.reload();

                        } else {
                            alert("err");
                        }
                    }
                });
            }
        });

    });
</script>
<style type="text/css">

</style>
<?php include "includes/admin-footer.php";  ?>