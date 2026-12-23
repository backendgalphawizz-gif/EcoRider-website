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
            <h3 class="text-themecolor">Rental Booking List</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                <li class="breadcrumb-item ">VBD</li>
                <li class="breadcrumb-item active">Assign Driver</li>
            </ol>
        </div>

    </div>
    <?php

    $today_count = $this->db->query("select count(*) as today_count from bookingdetails   LEFT JOIN userdetails u ON u.id = bookingdetails.user_id where DATE(created_date)=CURDATE() and booking_type='Rental Booking'")->row();

    $tomorrow_count = $this->db->query("select count(id) as tomorrow_count from bookingdetails where accept_reject in (0,1,2) and booking_type='Rental Booking'")->row();
    $pending = $this->db->query("select count(*) as pending from bookingdetails where accept_reject='3' and booking_type='Rental Booking'")->row();
    $cancelled = $this->db->query("select count(*) as cancelled from bookingdetails where accept_reject in (4,5) and booking_type='Rental Booking'")->row();

    $all = $this->db->query("select count(*) as all_book from bookingdetails where booking_type='Rental Booking'")->row();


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
    $whr = "";
    if (isset($_GET['day'])) {
        $day = date('Y-m-d');
        $whr = " and created_date='$day'";
    } else {

        $day = '';
    }
    $accept_reject = isset($_GET['accept_reject']) ? $_GET['accept_reject'] : '';
    if ($accept_reject == 'pending') {

        $whr .= " and accept_reject in(0,1,2)";
    } else if ($accept_reject == 'complete') {

        $whr .= " and accept_reject =3";
    } else if ($accept_reject == 'cancel') {

        $whr .= " and accept_reject in (4,5)";
    }

    // if(isset($_GET['status']) && $_GET['status'] == "0") {
    //    $item_status = $_GET['status'];
    //   ;
    // }

    // $query1 = $this->db->query("SELECT * FROM  bookingdetails WHERE purpose='Point to Point Transfer'  and status='$status' and (item_status='Completed' or item_status='')  ORDER BY id DESC");
    $qry = "SELECT * ,b.id as b_id FROM bookingdetails b
    LEFT JOIN userdetails u ON u.id = b.user_id
WHERE b.booking_type='Rental Booking'  $whr";
    $qry .= " ORDER BY b.id DESC";
    $query1 = $this->db->query($qry);


    $data = $query1->result_array();


    ?>
    <!-- ============================================================== -->
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <div class="card-group">
            <!-- <div class="card" style="margin: 3px;">
                        <a href="<?php echo site_url('admin/addpoint'); ?>" >
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <h2 class="m-b-0"><i class="mdi mdi-plus text-info"></i></h2>
                                        <h6 class="card-subtitle">Create New</h6></div>
                                </div>
                            </div>
                        </a>
                    </div>  -->
            <div class="card" style="margin: 3px;">
                <a href="<?php echo site_url('admin/rental_booking?day=today'); ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <h2 class="m-b-0"><i class="mdi mdi-briefcase-check text-info"></i></h2>
                                <h3> <?php echo $today_count->today_count; ?></h3>
                                <h6 class="card-subtitle">Today</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="card" style="margin: 3px;">
                <a href="<?php echo site_url('admin/rental_booking?accept_reject=pending'); ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <h2 class="m-b-0"><i class="mdi mdi-briefcase-check text-info"></i></h2>
                                <h3><?php echo $tomorrow_count->tomorrow_count; ?></h3>
                                <h6 class="card-subtitle">Pending</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="card" style="margin: 3px;">
                <a href="<?php echo site_url('admin/rental_booking?accept_reject=complete'); ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <h2 class="m-b-0"><i class="mdi mdi-briefcase-check text-info"></i></h2>
                                <h3><?php echo $pending->pending; ?></h3>
                                <h6 class="card-subtitle">Complete</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="card" style="margin: 3px;">
                <a href="<?php echo site_url('admin/rental_booking?accept_reject=cancel'); ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <h2 class="m-b-0"><i class="mdi mdi-briefcase-check text-info"></i></h2>
                                <h3><?php echo $cancelled->cancelled; ?></h3>
                                <h6 class="card-subtitle">Cancelled</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="card" style="margin: 3px;">
                <a href="<?php echo site_url('admin/rental_booking?accett_reject=all'); ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <h2 class="m-b-0"><i class="mdi mdi-briefcase-check text-info"></i></h2>
                                <h3><?php echo $all->all_book; ?></h3>
                                <h6 class="card-subtitle">All</h6>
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
                            <table id="point_booking" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <!-- <th>SR.No</th> -->
                                        <th>Trip Id</th>
                                        <th>Customer</th>
                                        <!-- <th>Mobile No.</th> -->
                                        <th>Pickup Address.</th>
                                        <!-- <th>Drop Address.</th> -->
                                        <!-- <th>Total Amount</th> -->
                                        <th>Surge Amount</th>
                                        <th>Paid Amount</th>

                                        <th>Booking Type</th>
                                        <th>Status</th>
                                        <th>Cab Type</th>
                                        <th>Reason</th>
                                        <th>Booking Date/Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (count($query1->result_array()) > 0) {
                                        $i = 1;
                                        foreach ($query1->result_array() as $row1) {

                                            // print_r($row1);die;


                                    ?>
                                            <tr>
                                                <!-- <td> <?php echo $i; ?></td> -->
                                                <td class="center"> <?php echo $row1['uneaque_id']; ?></td>
                                                <td class="center"> <?php echo $row1['username']; ?></td>
                                                <!-- <td class="center"> <?php echo $row1['mobile'] ?? ''; ?></td> -->
                                                <td style=""> <span style="width: 22px; word-break:break-all"><?php echo $row1['pickup_address']; ?></span></td>
                                                <!-- <td><span style="word-wrap: break-word;"><?php echo $row1['drop_address']; ?></span></td> -->
                                                <!-- <td> <?php echo $row1['amount']; ?></td> -->
                                                <td class="center"> <?php echo $row1['surge_amount']; ?></td>
                                                <?php if($row1['accept_reject']=='4'){?>

                                                    <?php } else{?>
                                                        <td class="center"> <?php echo $row1['paid_amount']; ?></td>
                                                        <?php } ?>
                                                <!-- <td class="center"> <?php echo $row1['paid_amount']; ?></td> -->
                                                <td class="center"> <?php echo $row1['booking_type']; ?></td>
                                                <td class="center"> <?php if ($row1['accept_reject'] == 3) {
                                                                        $com = "Completed";
                                                                    } else if ($row1['accept_reject'] == 0) {
                                                                        $com = "Pending";
                                                                    } else if ($row1['accept_reject'] == 6) {
                                                                        $com = "Completed";
                                                                    } else if ($row1['accept_reject'] == 4) {
                                                                        $com = "User Cancel Ride";
                                                                    } else if ($row1['accept_reject'] == 5) {
                                                                        $com = "Driver Cancel Ride";
                                                                    } ?>


                                                    <span id="book_status"><?= @$com ?></span>
                                                </td>


                                                <td class="center"> <?php echo $row1['taxi_type']; ?></td>
                                                <td class="center"> <?php echo $row1['reason']; ?></td>
                                                <td class="center"> <?php echo date("d-m-Y ", strtotime($row1['created_date'])); ?> <?php echo $row1['booking_time']; ?></td>
                                                <td>
                                            <?php    
                                                if ($row1['accept_reject'] == '4' || $row1['accept_reject'] == '5')
                                            {
                                            ?>

                                                <a title="view details" href="#" target="_blank" class='' title="<?php echo $row1['id']; ?>">
                                                        <i class="fa fa-file"></i>
                                                    </a>
                                                <?php } else{?>
                                                    <a title="view details" href="<?php echo base_url('admin/invoice') . "?id=" . $row1['b_id']; ?>" target="_blank" class='' title="<?php echo $row1['id']; ?>">
                                                        <i class="fa fa-file"></i>
                                                    </a>
                                                    <?php } ?>





                                            </tr>
                                        <?php $i++;
                                        }
                                    } else { ?>
                                        <tr class="odd gradeX">
                                            <td class="center" colspan="6">No data available. </td>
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
<?php include "includes/admin-footer.php";  ?>