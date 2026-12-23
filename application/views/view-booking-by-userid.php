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

                            $driver_datails = $this->db->query("select * from userdetails where id=" . $_GET['iduser'] . "")->row();

                            ?>
                            <div class="col-sm-6">
                                <div class="viewflex">
                                    <h4><i class="fa-solid fa-circle-user"></i> User Name</h4>
                                    <p><?php echo $driver_datails->username; ?></p>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="viewflex">
                                    <h4><i class="fa-solid fa-square-phone"></i> User Phone</h4>
                                    <p><?php echo $driver_datails->mobile; ?></p>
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
    <!--    <div class="driver_name">
    <?php

    $driver_datails = $this->db->query("select * from userdetails where id=" . $_GET['iduser'] . "")->row();

    ?>
    <h1>User Name</h1><p><?php echo $driver_datails->username; ?></p>
    <h1>User Phone</h1><p><?php echo $driver_datails->mobile; ?></p>
    </div> -->
    <?php

    // $today_count = $this->db->query("select count(*) as today_count from bookingdetails   LEFT JOIN userdetails u ON u.id = bookingdetails.user_id where DATE(created_date)=CURDATE() and booking_type='Point To Point'")->row();

    // $tomorrow_count = $this->db->query("select count(id) as tomorrow_count from bookingdetails where accept_reject in (0) and booking_type='Point To Point'")->row();
    // $on_going_data = $this->db->query("select count(id) as tomorrow_count from bookingdetails where accept_reject in (1,2) and booking_type='Point To Point'")->row();

    // $pending = $this->db->query("select count(*) as pending from bookingdetails where accept_reject='3' and booking_type='Point To Point'")->row();
    // $cancelled = $this->db->query("select count(*) as cancelled from bookingdetails where accept_reject in (4,5) and booking_type='Point To Point'")->row();

    // $user_cancel = $this->db->query("select count(*) as user_cancel from bookingdetails where accept_reject='4' and booking_type='Point To Point'")->row();

    // $driver_cancel = $this->db->query("select count(*) as driver_cancel from bookingdetails where accept_reject='5' and booking_type='Point To Point'")->row();

    // $all = $this->db->query("select count(*) as all_book from bookingdetails where booking_type='Point To Point'")->row();

    // Today count
    $this->db->select('COUNT(*) as today_count');
    $this->db->from('bookingdetails');
    $this->db->join('userdetails u', 'u.id = bookingdetails.user_id', 'left');
    $this->db->where('DATE(created_date)', date('Y-m-d'));
    // $this->db->where('booking_type', 'Point To Point');
    $today_count = $this->db->get()->row();

    // Tomorrow count (pending requests)
    $this->db->select('COUNT(id) as tomorrow_count');
    $this->db->from('bookingdetails');
    $this->db->where_in('accept_reject', [0]);
    // $this->db->where('booking_type', 'Point To Point');
    $tomorrow_count = $this->db->get()->row();

    // On-going count
    $this->db->select('COUNT(id) as tomorrow_count');
    $this->db->from('bookingdetails');
    $this->db->where_in('accept_reject', [1, 2]);
    // $this->db->where('booking_type', 'Point To Point');
    $on_going_data = $this->db->get()->row();

    // Pending
    $this->db->select('COUNT(*) as pending');
    $this->db->from('bookingdetails');
    $this->db->where('accept_reject', 3);
    // $this->db->where('booking_type', 'Point To Point');
    $pending = $this->db->get()->row();

    // Cancelled
    $this->db->select('COUNT(*) as cancelled');
    $this->db->from('bookingdetails');
    $this->db->where_in('accept_reject', [4, 5]);
    // $this->db->where('booking_type', 'Point To Point');
    $cancelled = $this->db->get()->row();

    // User cancel
    $this->db->select('COUNT(*) as user_cancel');
    $this->db->from('bookingdetails');
    $this->db->where('accept_reject', 4);
    // $this->db->where('booking_type', 'Point To Point');
    $user_cancel = $this->db->get()->row();

    // Driver cancel
    $this->db->select('COUNT(*) as driver_cancel');
    $this->db->from('bookingdetails');
    $this->db->where('accept_reject', 5);
    // $this->db->where('booking_type', 'Point To Point');
    $driver_cancel = $this->db->get()->row();

    // All bookings
    $this->db->select('COUNT(*) as all_book');
    $this->db->from('bookingdetails');
    // $this->db->where('booking_type', 'Point To Point');
    $all = $this->db->get()->row();


    // $query = $this->db->query(" SELECT * FROM `settings` order by id DESC ");
    // $row = $query->row('settings');

    // $str = $row->currency;
    // $s = explode(',', $str);
    // $paypal = $row->paypal_option;
    // $s = "";
    // if ($paypal == 'PayPal') {
    //     $s = "and item_status='Completed'";
    // }

    // $whr = "";

    // $iduser = $_GET['iduser'];
    // if(isset($iduser)){
    //     $whr = "and user_id='$iduser'";
    // }


    // $qry = "SELECT * ,b.id as b_id FROM bookingdetails b LEFT JOIN userdetails u ON u.id = b.user_id WHERE b.booking_type='Point To Point'  $whr";





    // $qry .= " ORDER BY b.id DESC";
    // $query1 = $this->db->query($qry);


    // $data = $query1->result_array();


    $this->db->order_by('id', 'DESC');
    $setting = $this->db->get('settings')->row();

    $paypal = isset($setting->paypal_option) ? $setting->paypal_option : '';
    $paypal_condition = '';
    if ($paypal == 'PayPal') {
        $paypal_condition = "item_status = 'Completed'";
    }

    $iduser = $this->input->get('iduser', true);
    $this->db->select('b.*, b.id as b_id, u.*, cm.car_model,tt.type as trip_name');
    $this->db->from('bookingdetails b');
    $this->db->join('userdetails u', 'u.id = b.user_id', 'left');
    $this->db->join('car_model cm', 'cm.id = b.vehicle_id', 'left');
    $this->db->join('trip_types tt', 'tt.id = b.trip_id', 'left');

    if (!empty($iduser)) {
        $this->db->where('b.user_id', $iduser);
    }

    if (!empty($paypal_condition)) {
        $this->db->where($paypal_condition);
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
                                        <th>Trip Id</th>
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
                                                <td class="center"> <span class="tableDataClass"><?php echo $row1['reason']; ?></span></td>
                                                <td class="center"> <?php echo date("d-m-Y ", strtotime($row1['created_date'])); ?> / <?php echo $row1['booking_time']; ?></td>
                                                <td><a title="view details" href="<?php echo base_url('admin/invoice') . "?id=" . $row1['b_id']; ?>" target="_blank" class='' title="<?php echo $row1['id']; ?>">
                                                        <i class="fa fa-file"></i>
                                                    </a>






                                            </tr>
                                        <?php $i++;
                                        }
                                    } else { ?>
                                        <tr class="odd gradeX">
                                            <td class="text-center" colspan="17">No data available. </td>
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