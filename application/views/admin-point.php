<?php include "includes/admin_header.php";  ?>
<style>
    .view-info {
        font-size: 14px;
    }
</style>


<style>
    .message-bubble {
        padding: 10px 15px;
        border-radius: 18px;
        margin-bottom: 5px;
    }

    .user-bubble {
        background-color: #e3f2fd;
        border-bottom-left-radius: 5px;
    }

    .driver-bubble {
        background-color: #e8f5e8;
        border-bottom-right-radius: 5px;
    }

    .conversation-container {
        background-color: #f8f9fa;
    }

    .message-item:last-child {
        margin-bottom: 0 !important;
    }

    /* Scrollbar styling */
    .conversation-container::-webkit-scrollbar {
        width: 6px;
    }

    .conversation-container::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .conversation-container::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }

    .conversation-container::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    table th, table td{
        padding: 10px;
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
    // $this->db->select('b.*, b.id as b_id, u.username,cm.car_model,tt.type as trip_name,d.user_name as driver_name');
    // $this->db->from('bookingdetails b');
    // $this->db->join('userdetails u', 'u.id = b.user_id', 'left');
    // $this->db->join('driver_details d', 'd.id = b.driver_id', 'left');
    // $this->db->join('car_model cm', 'cm.id = b.vehicle_id', 'left');
    // $this->db->join('trip_types tt', 'tt.id = b.trip_id', 'left');
    // $this->db->order_by('b.id', 'DESC');

    // $query = $this->db->get();
    // $data = $query->result_array();

    $data = isset($bookings) ? $bookings : [];



    ?>
    <!-- ============================================================== -->
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <div class="card-group customCardBooking">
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
                <a href="<?php echo site_url('admin/pointview?accett_reject=all'); ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <!-- <h2 class="m-b-0"><i class="mdi mdi-briefcase-check text-info"></i></h2> -->
                                <h3><?php echo $all->all_book; ?></h3>
                                <h6 class="card-subtitle">All Booking</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="card" style="margin: 3px;">
                <a href="<?php echo site_url('admin/pointview?day=today'); ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <!-- <h2 class="m-b-0"><i class="mdi mdi-briefcase-check text-info"></i></h2> -->
                                <h3> <?php echo $today_count->today_count; ?></h3>
                                <h6 class="card-subtitle">Today's Booking</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="card" style="margin: 3px;">
                <a href="<?php echo site_url('admin/pointview?accept_reject=pending'); ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <!-- <h2 class="m-b-0"><i class="mdi mdi-briefcase-check text-info"></i></h2> -->
                                <h3><?php echo $tomorrow_count->tomorrow_count; ?></h3>
                                <h6 class="card-subtitle">Pending Booking</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="card" style="margin: 3px;">
                <a href="<?php echo site_url('admin/pointview?accept_reject=start'); ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <!-- <h2 class="m-b-0"><i class="mdi mdi-briefcase-check text-info"></i></h2> -->

                                <h3><?php echo $on_going_data->tomorrow_count; ?></h3>
                                <h6 class="card-subtitle">On Going Booking</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="card" style="margin: 3px;">
                <a href="<?php echo site_url('admin/pointview?accept_reject=complete'); ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <!-- <h2 class="m-b-0"><i class="mdi mdi-briefcase-check text-info"></i></h2> -->
                                <h3><?php echo $pending->pending; ?></h3>
                                <h6 class="card-subtitle">Completed Booking</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php /*?>   <div class="card" style="margin: 3px;">
                <a href="<?php echo site_url('admin/pointview?accept_reject=user_cancel'); ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                // <h2 class="m-b-0"><i class="mdi mdi-briefcase-check text-info"></i></h2>
                                <h3><?php echo $user_cancel->user_cancel; ?></h3>
                                <h6 class="card-subtitle">User Cancelled</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="card" style="margin: 3px;">
                <a href="<?php echo site_url('admin/pointview?accept_reject=driver_cancel'); ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                // <h2 class="m-b-0"><i class="mdi mdi-briefcase-check text-info"></i></h2>
                                <h3><?php echo $driver_cancel->driver_cancel; ?></h3>
                                <h6 class="card-subtitle">Driver Cancelled</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="card" style="margin: 3px;">
                <a href="<?php echo site_url('admin/pointview?accept_reject=cancel'); ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                // <h2 class="m-b-0"><i class="mdi mdi-briefcase-check text-info"></i></h2>
                                <h3><?php echo $cancelled->cancelled; ?></h3>
                                <h6 class="card-subtitle">Cancelled</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
<?php */ ?>


        </div>

        <div id="datatableLoader"
            style="display:none; position:absolute; top:0; left:0; width:100%; height:100%;
     background:rgba(255,255,255,0.85); z-index:1000; text-align:center;">
            <div class="spinner-border text-primary"
                role="status"
                style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); width:3rem; height:3rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>


        <!-- Row -->
        <div class="row admin_point">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive m-t-40">
                            <table id="point_booking" class="nowrap table-striped tablePadding table-bordered" data-sort-order="desc" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <!-- <th>SR.No</th> -->
                                        <th>Trip Id</th>
                                        <th>Customer</th>
                                        <!-- <th>Mobile No.</th> -->
                                        <th>Pickup Address.</th>
                                        <th>Drop Address.</th>
                                        <th>Base Fare</th>
                                        <th>Gst Amount</th>
                                        <th>Admin Commission</th>
                                        <!-- <th>Platform Fee</th> -->
                                        <th>Night Charge</th>
                                        <th>Distance (KM)</th>
                                        <th>Distance Amount</th>
                                        <th>Total Amount</th>
                                        <!-- <th>Paid Amount</th> -->

                                        <!-- <th>Booking Type</th> -->
                                        <th>Status</th>
                                        <th>Otp</th>
                                        <th>Vehicle</th>
                                        <th>Vehicle Type</th>
                                        <th>Trip Type</th>
                                        <th>Reason</th>
                                        <th>Ride Images</th>
                                        <th>Booking Date/Time</th>
                                        <th class="no-export">Chat</th>
                                        <th class="no-export">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (count($data) > 0) {
                                        $i = 1;
                                        foreach ($data as $row1) {

                                            $admin_commission_amount = ($row1['base_fare'] * $row1['admin_percentage']) / 100;
                                            $gst_amount = ($admin_commission_amount * $row1['gst_charge']) / 100;




                                    ?>
                                            <tr>
                                                <!-- <td> <?php echo $i; ?></td> -->
                                                <td class="center"> <?php echo $row1['uneaque_id']; ?></td>
                                                <td class="center"> <?php echo $row1['username']; ?></td>
                                                <!-- <td class="center"> <?php echo $row1['mobile'] ?? ''; ?></td> -->
                                                <td style=""> <span style="width: 22px; word-break:break-all"><?php echo $row1['pickup_address']; ?></span></td>
                                                <td><span style="word-wrap: break-word;"><?php echo $row1['drop_address']; ?></span></td>
                                                <td class="center"><?php echo number_format($row1['base_fare'], 2); ?></td>

                                                <td class="center"><?php echo number_format($gst_amount, 2); ?></td>
                                                <td class="center"><?php echo number_format($admin_commission_amount, 2); ?></td>

                                                <!-- <td class="center"><?php echo number_format($row1['platfarm_charge'], 2); ?></td> -->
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

                                                <!-- <?php if ($row1['accept_reject'] == 4) { ?>
                                                    <td class="center"> 0</td>
                                                    <?php  } else { ?>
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
                                                <?php  } else { ?>
                                                    <td class="center">
                                                        <span id="book_status">Complete</span>
                                                    </td>
                                                <?php } ?>





                                                <td class="center"> <?php echo $row1['start_otp'] ?? '-'; ?></td>
                                                <td class="center"> <?php echo $row1['car_model'] ?? '-'; ?></td>
                                                <td class="center"> <?php echo $row1['manual_type']; ?></td>
                                                <td class="center"> <?php echo $row1['trip_name'] ?? '-'; ?></td>


                                                <?php ?><td class="center"> <span class="tableDataClass"><?php echo $row1['reason'] ?? '-'; ?></span></td><?php ?>
                                                <td class="center">
                                                    <?php
                                                    if (!empty($row1['ride_images'])) {
                                                        $images = explode(',', $row1['ride_images']);
                                                        foreach ($images as $index => $image) {
                                                            if (!empty($image)) {
                                                                echo '<a href="' . base_url($image) . '" target="_blank" class="btn btn-sm btn-info mb-1" title="View Image ' . ($index + 1) . '">';
                                                                echo '<i class="fa fa-image"></i> Image ' . ($index + 1);
                                                                echo '</a><br>';
                                                            }
                                                        }
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                                <td class="center"> <?php echo date("d-m-Y ", strtotime($row1['created_date'])); ?> / <?php echo $row1['booking_time']; ?></td>



                                                <td class="center">
                                                    <?php
                                                    if ($row1['accept_reject'] != '3' && $row1['accept_reject'] != '4' && $row1['accept_reject'] != '5' && $row1['accept_reject'] != '6') {
                                                    ?>
                                                        <button type="button" class="btn btn-info btn-sm view-conversation"
                                                            data-booking-id="<?php echo $row1['b_id']; ?>"
                                                            data-booking-code="<?php echo $row1['uneaque_id']; ?>"
                                                            data-user-name="<?php echo $row1['username']; ?>"
                                                            data-driver-name="<?php echo $row1['driver_name']; ?>">
                                                            <i class="fa-solid fa-comments"></i> View Chat
                                                        </button>
                                                    <?php } else { ?>
                                                        <span class="text-muted">Chat Not Available</span>
                                                    <?php } ?>
                                                </td>

                                                <th>
                                                    <?php

                                                    if ($row1['accept_reject'] == '4' || $row1['accept_reject'] == '5') {
                                                    ?>

                                                        <a title="view details" href="#" target="_blank" class='' title="<?php echo $row1['id']; ?>">
                                                            <i class="fa-solid fa-users-viewfinder fa-lg"></i>
                                                        </a>
                                                    <?php } else { ?>
                                                        <a title="view details" href="<?php echo base_url('admin/invoice') . "?id=" . $row1['b_id']; ?>" target="_blank" class='' title="<?php echo $row1['id']; ?>">
                                                            <i class="fa-solid fa-users-viewfinder fa-lg"></i>
                                                        </a>
                                                    <?php } ?>



                                                </th>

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

        <div class="modal fade" id="conversationModal" tabindex="-1" role="dialog" aria-labelledby="conversationModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="conversationModalLabel">
                            <i class="fa-solid fa-comments me-2"></i>
                            Conversation - Booking: <span class="bookingCode"></span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="conversation-info mb-3">
                            <div class="row">
                                <div class="col-md-3 d-flex justify-content-center">
                                    <strong><i class="fa-solid fa-user me-1"></i> User:</strong>
                                    <br>
                                    <span id="userName" class="fw-bold text-primary"></span>
                                </div>
                                <div class="col-md-3 d-flex justify-content-center justify-content-center">
                                    <strong><i class="fa-solid fa-id-card me-1"></i> Driver:</strong>
                                    <br>
                                    <span id="driverName" class="fw-bold text-success">Loading...</span>
                                </div>
                                <div class="col-md-2 d-flex justify-content-center">
                                    <strong><i class="fa-solid fa-hashtag me-1"></i> Trip ID:</strong>
                                    <br>
                                    <span class="fw-bold text-info bookingCode"></span>
                                </div>
                                <div class="col-md-4 d-flex justify-content-center">
                                    <strong><i class="fa-solid fa-calendar me-1"></i> Booking Date:</strong>
                                    <br>
                                    <span id="bookingDate"><?php echo date('d-m-Y'); ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="conversation-container" style="max-height: 400px; overflow-y: auto; border: 1px solid #e9ecef; border-radius: 5px; padding: 15px;">
                            <div id="conversationMessages">
                                <div class="text-center text-muted py-4">
                                    <i class="fa-solid fa-comments fa-2x mb-2"></i>
                                    <p>Loading conversation...</p>
                                </div>
                            </div>
                        </div>

                        <div id="noMessages" class="text-center text-muted py-4" style="display: none;">
                            <i class="fa-solid fa-comment-slash fa-2x mb-2"></i>
                            <p>No conversation found for this booking</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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

<script>
    $(document).ready(function() {
        $('.view-conversation').on('click', function() {
            var bookingId = $(this).data('booking-id');
            var bookingCode = $(this).data('booking-code');
            var userName = $(this).data('user-name');
            var driverName = $(this).data('driver-name');

            $('#bookingCode').text(bookingCode);
            $('#userName').text(userName);
            $('#driverName').text(driverName);
            $('#bookingId').text(bookingId);
            $('.bookingCode').text(bookingId);

            $('#conversationMessages').html(`
            <div class="text-center text-muted py-4">
                <i class="fa-solid fa-spinner fa-spin fa-2x mb-2"></i>
                <p>Loading conversation...</p>
            </div>
        `);
            $('#noMessages').hide();
            $('#conversationMessages').show();

            $('#conversationModal').modal('show');

            fetchConversation(bookingId);
        });

        function fetchConversation(bookingId) {
            $.ajax({
                url: '<?php echo base_url("admin/get_booking_conversation"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    booking_id: bookingId
                },
                success: function(response) {
                    if (response.status) {
                        if (response.data.messages && response.data.messages.length > 0) {
                            displayMessages(response.data.messages);
                        } else {
                            showNoMessages();
                        }
                    } else {
                        showError('Failed to load conversation: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    showError('Error loading conversation: ' + error);
                }
            });
        }

        function displayMessages(messages) {
            var messagesHtml = '';

            messages.forEach(function(message) {
                var messageClass = message.sender_type === 'user' ? 'user-message' : 'driver-message';
                var senderBadge = message.sender_type === 'user' ? 'bg-primary' : 'bg-success';
                var senderLabel = message.sender_type === 'user' ? 'Customer' : 'Driver';

                messagesHtml += `
                <div class="message-item mb-3 ${messageClass}">
                    <div class="d-flex justify-content-${message.sender_type === 'user' ? 'start' : 'end'}">
                        <div class="message-bubble ${message.sender_type === 'user' ? 'user-bubble' : 'driver-bubble'}" style="max-width: 70%;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge text-white mr-2 ${senderBadge}" style="backgrounColor:#f33f22 !important">${senderLabel}</span>
                                <small class="text-muted">${formatTime(message.timestamp)}</small>
                            </div>
                            <p class="mb-0">${escapeHtml(message.message)}</p>
                            ${message.sender_name ? `<small class="text-muted" style="backgrounColor:#f33f22">by ${escapeHtml(message.sender_name)}</small>` : ''}
                        </div>
                    </div>
                </div>
            `;
            });

            $('#conversationMessages').html(messagesHtml);
            $('#conversationMessages').show();
            $('#noMessages').hide();

            var container = $('.conversation-container');
            container.scrollTop(container[0].scrollHeight);
        }

        function showNoMessages() {
            $('#conversationMessages').hide();
            $('#noMessages').show();
        }

        function showError(message) {
            $('#conversationMessages').html(`
            <div class="alert alert-danger text-center">
                <i class="fa-solid fa-exclamation-triangle me-2"></i>
                ${escapeHtml(message)}
            </div>
        `);
        }

        function formatTime(timestamp) {
            var date = new Date(timestamp);
            return date.toLocaleString();
        }

        function escapeHtml(unsafe) {
            return unsafe
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }
    });
</script>
<style type="text/css">

</style>
<?php include "includes/admin-footer.php";  ?>