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
            <h3 class="text-themecolor">Current Booking List</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                <li class="breadcrumb-item ">VBD</li>
                <li class="breadcrumb-item active">Assign Driver</li>
            </ol>
        </div>

    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row ">
                            <?php

                            $driver_datails = $this->db->query("select * from driver_details where id=" . $_GET['iddriver'] . "")->row();

                            ?>
                            <div class="col-sm-6">
                                <div class="viewflex">
                                    <h4><i class="fa-solid fa-circle-user"></i> Driver Name</h4>
                                    <p><?php echo $driver_datails->user_name; ?></p>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="viewflex">
                                    <h4><i class="fa-solid fa-square-phone"></i> Driver Phone</h4>
                                    <p><?php echo $driver_datails->phone; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style type="text/css">
        .viewflex p {
            margin-left: 10px;
            color: #000;
            font-weight: 500;
        }

        .viewflex {
            display: flex;
        }
    </style>
    <?php

    // $today_count = $this->db->query("select count(*) as today_count from bookingdetails   LEFT JOIN userdetails u ON u.id = bookingdetails.user_id where DATE(created_date)=CURDATE() and booking_type='Point To Point'")->row();

    // $tomorrow_count = $this->db->query("select count(id) as tomorrow_count from bookingdetails where accept_reject in (0) and booking_type='Point To Point'")->row();
    // $on_going_data = $this->db->query("select count(id) as tomorrow_count from bookingdetails where accept_reject in (1,2) and booking_type='Point To Point'")->row();

    // $pending = $this->db->query("select count(*) as pending from bookingdetails where accept_reject='3' and booking_type='Point To Point'")->row();
    // $cancelled = $this->db->query("select count(*) as cancelled from bookingdetails where accept_reject in (4,5) and booking_type='Point To Point'")->row();

    // $user_cancel = $this->db->query("select count(*) as user_cancel from bookingdetails where accept_reject='4' and booking_type='Point To Point'")->row();

    // $driver_cancel = $this->db->query("select count(*) as driver_cancel from bookingdetails where accept_reject='5' and booking_type='Point To Point'")->row();

    // $all = $this->db->query("select count(*) as all_book from bookingdetails where booking_type='Point To Point'")->row();


    // $query = $this->db->query(" SELECT * FROM `settings` order by id DESC ");
    // $row = $query->row('settings');

    $this->db->select('COUNT(*) as today_count');
    $this->db->from('bookingdetails');
    $this->db->join('userdetails u', 'u.id = bookingdetails.user_id', 'left');
    $this->db->where('DATE(created_date)', date('Y-m-d'));
    // $this->db->where('booking_type', 'Point To Point');
    $today_count = $this->db->get()->row();

    $tomorrow_count = $this->db
        ->select('COUNT(id) as tomorrow_count')
        ->where('accept_reject', 0)
        // ->where('booking_type', 'Point To Point')
        ->get('bookingdetails')
        ->row();

    $on_going_data = $this->db
        ->select('COUNT(id) as tomorrow_count')
        ->where_in('accept_reject', [1, 2])
        // ->where('booking_type', 'Point To Point')
        ->get('bookingdetails')
        ->row();

    $pending = $this->db
        ->select('COUNT(*) as pending')
        ->where('accept_reject', 3)
        // ->where('booking_type', 'Point To Point')
        ->get('bookingdetails')
        ->row();

    $cancelled = $this->db
        ->select('COUNT(*) as cancelled')
        ->where_in('accept_reject', [4, 5])
        // ->where('booking_type', 'Point To Point')
        ->get('bookingdetails')
        ->row();

    $user_cancel = $this->db
        ->select('COUNT(*) as user_cancel')
        ->where('accept_reject', 4)
        // ->where('booking_type', 'Point To Point')
        ->get('bookingdetails')
        ->row();

    $driver_cancel = $this->db
        ->select('COUNT(*) as driver_cancel')
        ->where('accept_reject', 5)
        // ->where('booking_type', 'Point To Point')
        ->get('bookingdetails')
        ->row();

    $all = $this->db
        ->select('COUNT(*) as all_book')
        // ->where('booking_type', 'Point To Point')
        ->get('bookingdetails')
        ->row();

    $row = $this->db
        ->order_by('id', 'DESC')
        ->get('settings')
        ->row();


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

    $iddriver = $_GET['iddriver'];
    if (isset($iddriver)) {
        // $whr = "and assigned_for='$iddriver'";
        $whr = "and driver_id='$iddriver'";
    }


    $iddriver = $_GET['iddriver'];

    $this->db->select('b.*, b.id as b_id, cm.car_model,u.username,tt.type as trip_name');
    $this->db->from('bookingdetails b');
    $this->db->join('userdetails u', 'u.id = b.user_id', 'left');
    $this->db->join('car_model cm', 'cm.id = b.vehicle_id', 'left');
    $this->db->join('trip_types tt', 'tt.id = b.trip_id', 'left');

    if (!empty($iddriver)) {
        $this->db->where('b.driver_id', $iddriver);
    }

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


        </div>


        <!-- Row -->
        <div class="row admin_point">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive m-t-40">
                            <table id="example231" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>SR.No</th>
                                        <th>Booking Id</th>
                                        <th>Customer</th>
                                        <!-- <th>Mobile No.</th> -->
                                        <th>Pickup Address.</th>
                                        <th>Drop Address.</th>
                                        <th>Base Fare</th>
                                        <th>Gst Amount</th>
                                        <th>Platform Fee</th>
                                        <th>Night Charge</th>
                                        <th>Distance (KM)</th>
                                        <th>Distance Amount</th>
                                        <th>Total Amount</th>
                                        <!-- <th>Paid Amount</th>     -->
                                        <!-- <th>Booking Type</th> -->
                                        <th>Status</th>
                                        <th>Vehicle</th>
                                        <th>Vehicle Type</th>
                                        <th>Trip Type</th>
                                        <th>Reason</th>
                                        <th>Booking Date/Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (count($data) > 0) {
                                        $i = 1;
                                        foreach ($data as $row1) {





                                    ?>
                                            <tr>
                                                <td> <?php echo $i; ?></td>
                                                <td class="center"> <?php echo $row1['uneaque_id']; ?></td>
                                                <td class="center"> <?php echo $row1['username']; ?></td>
                                                <!-- <td class="center"> <?php echo $row1['mobile'] ?? ''; ?></td> -->
                                                <td> <span class="tableDataClass"><?php echo $row1['pickup_address']; ?></span></td>
                                                <td><span class="tableDataClass"><?php echo $row1['drop_address']; ?></span></td>
                                                <td class="center"><?php echo number_format($row1['base_fare'], 2); ?></td>
                                                <td class="center"><?php echo number_format($row1['gst_amount'], 2); ?></td>
                                                <td class="center"><?php echo number_format($row1['platfarm_charge'], 2); ?></td>
                                                <td class="center"><?php echo number_format($row1['night_charge'], 2); ?></td>
                                                <?php if (!empty($row1['is_outstation']) && $row1['is_outstation'] == 1): ?>
                                                    <!-- <td class="center"><?php echo number_format($row1['per_km_charge'], 2); ?></td> -->
                                                    <td class="center"><?php echo number_format($row1['distance_km'], 2); ?></td>
                                                    <td class="center"><?php echo number_format($row1['distance_amount'], 2); ?></td>
                                                <?php else: ?>
                                                    <!-- <td class="center">-</td> -->
                                                    <td class="center">-</td>
                                                    <td class="center">-</td>
                                                <?php endif; ?>
                                                <td class="center"><?php echo number_format($row1['amount'], 2); ?></td>
                                                <!-- <td class="center"> <?php echo $row1['surge_amount']; ?></td> -->
                                                <!-- <td class="center"> <?php echo $row1['paid_amount']; ?></td> -->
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
                                                <?php  } else { ?>
                                                    <td class="center">
                                                        <span id="book_status">Complete</span>
                                                    </td>
                                                <?php } ?>





                                                <td class="center"> <?php echo $row1['car_model'] ?? '-'; ?></td>
                                                <td class="center"> <?php echo $row1['manual_type'] ?? '-'; ?></td>
                                                <td class="center"> <?php echo $row1['trip_name'] ?? '-'; ?></td>

                                                <td class="center"><span class="tableDataClass"> <?php echo $row1['reason'] ?? '-'; ?></span></td>
                                                <td class="center"> <?php echo date("d-m-Y ", strtotime($row1['created_date'])); ?> / <?php echo $row1['booking_time']; ?></td>
                                                <td><a title="view details" href="<?php echo base_url('admin/invoice') . "?id=" . $row1['b_id']; ?>" target="_blank" class='' title="<?php echo $row1['id']; ?>">
                                                        <i class="fa fa-file"></i>
                                                    </a>






                                            </tr>
                                        <?php $i++;
                                        }
                                    } else { ?>
                                        <tr class="odd gradeX">
                                            <td class="center" colspan="13">No data available. </td>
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